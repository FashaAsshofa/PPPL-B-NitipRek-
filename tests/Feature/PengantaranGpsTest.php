<?php

namespace Tests\Feature;

use App\Models\AlamatPengantaran;
use App\Models\ItemJastip;
use App\Models\Pesanan;
use App\Models\PostinganJastip;
use App\Models\User;
use App\Services\ProgresPengantaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PengantaranGpsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private const TUJUAN_LAT = -7.2825;
    private const TUJUAN_LNG = 112.7892;

    private function siapPesanan(string $status = 'diproses', ?float $lat = self::TUJUAN_LAT, ?float $lng = self::TUJUAN_LNG): array
    {
        $jastiper = User::factory()->create(['username' => 'jastiper']);
        $pembeli = User::factory()->create(['username' => 'pembeli']);
        $jastip = PostinganJastip::create([
            'user_id' => $jastiper->id,
            'judul' => 'Jastip GPS',
            'deskripsi' => 'Uji pengantaran otomatis',
            'deadline' => now()->addHours(3),
            'biaya_jasa' => 2000,
            'status_jastip' => 'buka',
        ]);
        $alamat = AlamatPengantaran::create([
            'user_id' => $pembeli->id,
            'label' => 'Asrama',
            'penerima' => $pembeli->name,
            'detail_alamat' => 'Asrama Gedung Z 203',
            'latitude' => $lat,
            'longitude' => $lng,
        ]);
        $pesanan = Pesanan::create([
            'user_id' => $pembeli->id,
            'postingan_jastip_id' => $jastip->id,
            'alamat_pengantaran_id' => $alamat->id,
            'status' => $status,
            'total_bayar' => 17000,
            'tgl_pesan' => now(),
        ]);

        return [$jastiper, $pembeli, $jastip, $pesanan];
    }

    private function kirimLokasi(Pesanan $pesanan, float $lat, float $lng, float $accuracy = 20)
    {
        return $this->postJson(route('pesanan.lokasi', $pesanan->id), [
            'lat' => $lat,
            'lng' => $lng,
            'accuracy' => $accuracy,
        ]);
    }

    public function test_haversine_menghitung_jarak_meter(): void
    {
        $service = new ProgresPengantaran;

        $this->assertEqualsWithDelta(0, $service->jarak(-7.2825, 112.7892, -7.2825, 112.7892), 0.01);
        // Satu derajat lintang kira-kira 111,2 km.
        $this->assertEqualsWithDelta(111195, $service->jarak(0, 0, 1, 0), 20);
        // 0,00045 derajat lintang kira-kira 50 m.
        $this->assertEqualsWithDelta(50, $service->jarak(self::TUJUAN_LAT, self::TUJUAN_LNG, self::TUJUAN_LAT + 0.00045, self::TUJUAN_LNG), 1);
    }

    public function test_diproses_maju_ke_diantar_hanya_saat_dekat_tujuan(): void
    {
        [$jastiper, , , $pesanan] = $this->siapPesanan();
        $this->actingAs($jastiper);

        // Lebih dari 1 km dari tujuan: tetap diproses.
        $this->kirimLokasi($pesanan, -7.3000, 112.7892)->assertOk()->assertJson(['status' => 'diproses']);
        $this->assertSame('diproses', $pesanan->fresh()->status);
        $this->assertSame(1, $pesanan->fresh()->tahap_progres);

        // Sekitar 500 m dari tujuan: otomatis diantar.
        $this->kirimLokasi($pesanan, -7.2870, 112.7892)->assertOk()->assertJson(['status' => 'diantar']);
        $this->assertSame('diantar', $pesanan->fresh()->status);
        $this->assertSame(3, $pesanan->fresh()->tahap_progres);
        $this->assertDatabaseCount('notifikasi', 0);
    }

    public function test_diproses_mulai_dari_tahap_menuju_lokasi_lalu_berada_di_lokasi(): void
    {
        config(['pengantaran.geokode.aktif' => true]);
        Http::fake([
            'nominatim.openstreetmap.org/*' => Http::response([
                ['lat' => '-7.3000', 'lon' => '112.7892'],
            ]),
        ]);

        [$jastiper, $pembeli, $jastip, $pesanan] = $this->siapPesanan();
        $jastip->lokasiPostinganJastip()->create(['nama_lokasi' => 'Kantin Uji']);

        // Di awal proses (diproses) pembeli melihat tahap 1: "Jastiper menuju lokasi".
        $this->actingAs($pembeli)->get(route('pesanan.progres', $pesanan->id))
            ->assertOk()
            ->assertSee('progres-1.png')
            ->assertSee('Jastiper menuju lokasi');

        // Jastiper masih jauh dari lokasi jastip: tetap tahap 1.
        $this->actingAs($jastiper)->kirimLokasi($pesanan, -7.3200, 112.7892)
            ->assertOk()->assertJson(['status' => 'diproses']);
        $this->assertSame(1, $pesanan->fresh()->tahap_progres);

        // Tiba di lokasi jastip (radius 150 m), masih > 1 km dari tujuan: tahap 2.
        $this->actingAs($jastiper)->kirimLokasi($pesanan, -7.3000, 112.7892)
            ->assertOk()->assertJson(['status' => 'diproses']);
        $this->assertSame('diproses', $pesanan->fresh()->status);
        $this->assertSame(2, $pesanan->fresh()->tahap_progres);
        $this->actingAs($pembeli)->get(route('pesanan.progres', $pesanan->id))
            ->assertOk()
            ->assertSee('progres-2.png')
            ->assertSee('Jastiper berada di lokasi');

        // Mendekati alamat pembeli (<= 1 km): tahap 3, peta live muncul.
        $this->actingAs($jastiper)->kirimLokasi($pesanan, -7.2870, 112.7892)
            ->assertOk()->assertJson(['status' => 'diantar']);
        $this->assertSame(3, $pesanan->fresh()->tahap_progres);
        $this->actingAs($pembeli)->get(route('pesanan.progres', $pesanan->id))
            ->assertOk()
            ->assertSee('progres-3.png')
            ->assertSee('data-peta-pengantaran', false);
    }

    public function test_selesai_membutuhkan_tiga_sample_berturut_turut_di_dalam_radius(): void
    {
        [$jastiper, $pembeli, , $pesanan] = $this->siapPesanan('diantar');
        $this->actingAs($jastiper);

        $diTujuan = [self::TUJUAN_LAT, self::TUJUAN_LNG];
        $this->kirimLokasi($pesanan, ...$diTujuan)->assertOk()->assertJson(['status' => 'diantar']);
        $this->assertSame('diantar', $pesanan->fresh()->status);
        $this->assertDatabaseCount('notifikasi', 0);

        $this->kirimLokasi($pesanan, ...$diTujuan)->assertOk()->assertJson(['status' => 'diantar']);
        $this->assertSame('diantar', $pesanan->fresh()->status);

        $this->kirimLokasi($pesanan, ...$diTujuan)->assertOk()->assertJson(['status' => 'selesai']);
        $this->assertSame('selesai', $pesanan->fresh()->status);
        $this->assertSame(4, $pesanan->fresh()->tahap_progres);
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $pembeli->id,
            'pesanan_id' => $pesanan->id,
            'tipe' => 'status_pesanan',
        ]);
    }

    public function test_sample_di_luar_radius_mengulang_debounce(): void
    {
        [$jastiper, , , $pesanan] = $this->siapPesanan('diantar');
        $this->actingAs($jastiper);
        $diTujuan = [self::TUJUAN_LAT, self::TUJUAN_LNG];

        $this->kirimLokasi($pesanan, ...$diTujuan);
        $this->kirimLokasi($pesanan, ...$diTujuan);
        $this->kirimLokasi($pesanan, -7.2835, 112.7892); // ~111 m: keluar radius selesai
        $this->assertSame('diantar', $pesanan->fresh()->status);

        $this->kirimLokasi($pesanan, ...$diTujuan)->assertOk()->assertJson(['status' => 'diantar']);
        $this->kirimLokasi($pesanan, ...$diTujuan)->assertOk()->assertJson(['status' => 'diantar']);
        $this->kirimLokasi($pesanan, ...$diTujuan)->assertOk()->assertJson(['status' => 'selesai']);
        $this->assertSame('selesai', $pesanan->fresh()->status);
    }

    public function test_status_tidak_bisa_mundur_dan_batal_tidak_tersentuh(): void
    {
        [$jastiper, , , $pesanan] = $this->siapPesanan('selesai');
        $this->actingAs($jastiper);

        $this->kirimLokasi($pesanan, self::TUJUAN_LAT, self::TUJUAN_LNG)
            ->assertOk()->assertJson(['status' => 'selesai']);
        $this->assertSame('selesai', $pesanan->fresh()->status);
        $this->assertDatabaseCount('notifikasi', 0);

        $pesanan->update(['status' => 'batal']);
        $this->kirimLokasi($pesanan, self::TUJUAN_LAT, self::TUJUAN_LNG)
            ->assertOk()->assertJson(['status' => 'batal']);
        $this->assertSame('batal', $pesanan->fresh()->status);
    }

    public function test_alamat_tanpa_koordinat_tidak_mengubah_status(): void
    {
        [$jastiper, , , $pesanan] = $this->siapPesanan('diproses', null, null);
        $this->actingAs($jastiper);

        $this->kirimLokasi($pesanan, self::TUJUAN_LAT, self::TUJUAN_LNG)
            ->assertOk()->assertJson(['status' => 'diproses']);
        $this->assertSame('diproses', $pesanan->fresh()->status);

        // Koordinat (0, 0) dianggap belum di-geocode, bukan titik di Samudra Atlantik.
        $pesanan->alamatPengantaran->update(['latitude' => 0, 'longitude' => 0]);
        $this->kirimLokasi($pesanan, self::TUJUAN_LAT, self::TUJUAN_LNG)
            ->assertOk()->assertJson(['status' => 'diproses']);
        $this->assertSame('diproses', $pesanan->fresh()->status);
    }

    public function test_bukan_pemilik_postingan_dan_tamu_ditolak(): void
    {
        [$jastiper, $pembeli, , $pesanan] = $this->siapPesanan();

        $this->kirimLokasi($pesanan, self::TUJUAN_LAT, self::TUJUAN_LNG)->assertUnauthorized();

        $this->actingAs($pembeli)
            ->kirimLokasi($pesanan, self::TUJUAN_LAT, self::TUJUAN_LNG)->assertNotFound();
        $this->assertSame('diproses', $pesanan->fresh()->status);

        $this->actingAs($jastiper)
            ->kirimLokasi($pesanan, self::TUJUAN_LAT, self::TUJUAN_LNG)->assertOk();
    }

    public function test_validasi_accuracy_dan_koordinat(): void
    {
        [$jastiper, , , $pesanan] = $this->siapPesanan();
        $this->actingAs($jastiper);

        $this->kirimLokasi($pesanan, self::TUJUAN_LAT, self::TUJUAN_LNG, 101)
            ->assertUnprocessable()->assertJsonValidationErrors('accuracy');
        $this->kirimLokasi($pesanan, 91, self::TUJUAN_LNG, 20)
            ->assertUnprocessable()->assertJsonValidationErrors('lat');
        $this->kirimLokasi($pesanan, self::TUJUAN_LAT, 181, 20)
            ->assertUnprocessable()->assertJsonValidationErrors('lng');
        $this->assertSame('diproses', $pesanan->fresh()->status);
    }

    public function test_endpoint_dibatasi_throttle(): void
    {
        [$jastiper, , , $pesanan] = $this->siapPesanan('selesai');
        $this->actingAs($jastiper);

        for ($i = 0; $i < 60; $i++) {
            $this->kirimLokasi($pesanan, 0, 0, 10)->assertOk();
        }
        $this->kirimLokasi($pesanan, 0, 0, 10)->assertStatus(429);
    }

    public function test_geocode_mengisi_koordinat_saat_pembeli_menyimpan_alamat(): void
    {
        config(['pengantaran.geokode.aktif' => true]);
        Http::fake([
            'nominatim.openstreetmap.org/*' => Http::response([
                ['lat' => (string) self::TUJUAN_LAT, 'lon' => (string) self::TUJUAN_LNG],
            ]),
        ]);

        $jastiper = User::factory()->create(['username' => 'jastiper']);
        $pembeli = User::factory()->create(['username' => 'pembeli']);
        $jastip = PostinganJastip::create([
            'user_id' => $jastiper->id,
            'judul' => 'Jastip GPS',
            'deskripsi' => 'Geocode',
            'deadline' => now()->addHours(3),
            'biaya_jasa' => 2000,
            'status_jastip' => 'buka',
        ]);
        $item = ItemJastip::create([
            'postingan_jastip_id' => $jastip->id,
            'nama_item' => 'Mie Ayam',
            'harga' => 15000,
            'stok' => 10,
        ]);

        $this->actingAs($pembeli)->post(route('pesanan.store'), [
            'postingan_jastip_id' => $jastip->id,
            'items' => [['item_jastip_id' => $item->id, 'jumlah' => 1]],
            'alamat' => 'Asrama Gedung Z 203',
        ])->assertRedirect();

        $alamat = AlamatPengantaran::sole();
        $this->assertEqualsWithDelta(self::TUJUAN_LAT, $alamat->latitude, 0.0001);
        $this->assertEqualsWithDelta(self::TUJUAN_LNG, $alamat->longitude, 0.0001);
    }

    public function test_pembeli_membaca_posisi_terakhir_jastiper_untuk_peta(): void
    {
        [$jastiper, $pembeli, , $pesanan] = $this->siapPesanan('diantar');
        $pembeliLain = User::factory()->create(['username' => 'pembeli-lain']);

        $this->actingAs($pembeli)
            ->getJson(route('pesanan.lokasi.baca', $pesanan->id))
            ->assertOk()
            ->assertJson(['ada' => false, 'lat' => null, 'lng' => null]);

        $this->actingAs($jastiper)->kirimLokasi($pesanan, -7.2850, 112.7892)->assertOk();

        $this->actingAs($pembeli)
            ->getJson(route('pesanan.lokasi.baca', $pesanan->id))
            ->assertOk()
            ->assertJson([
                'ada' => true,
                'lat' => -7.2850,
                'lng' => 112.7892,
            ]);

        // Jastiper atau pembeli lain tidak boleh membaca posisi pesanan ini.
        $this->actingAs($jastiper)
            ->getJson(route('pesanan.lokasi.baca', $pesanan->id))
            ->assertNotFound();
        $this->actingAs($pembeliLain)
            ->getJson(route('pesanan.lokasi.baca', $pesanan->id))
            ->assertNotFound();

        auth()->logout();
        $this->getJson(route('pesanan.lokasi.baca', $pesanan->id))->assertUnauthorized();
    }

    public function test_halaman_progres_menampilkan_peta_live_saat_jastiper_diantar(): void
    {
        [$jastiper, $pembeli, , $pesanan] = $this->siapPesanan('diantar');

        $this->actingAs($pembeli)
            ->get(route('pesanan.progres', $pesanan->id))
            ->assertOk()
            ->assertSee('data-peta-pengantaran', false)
            ->assertSee('data-tujuan-lat="'.self::TUJUAN_LAT.'"', false)
            ->assertSee('data-lokasi-url="'.route('pesanan.lokasi.baca', $pesanan->id).'"', false)
            ->assertSee('maskot-acc.png', false)
            ->assertDontSee('images/peta-pengantaran.png', false);

        // Setelah jastiper mengirim posisi, koordinat awal peta ikut terisi.
        $this->actingAs($jastiper)
            ->kirimLokasi($pesanan, -7.2870, 112.7892, 20)
            ->assertOk()
            ->assertJson(['status' => 'diantar']);

        $this->actingAs($pembeli)
            ->get(route('pesanan.progres', $pesanan->id))
            ->assertOk()
            ->assertSee('data-jastiper-lat="-7.287"', false)
            ->assertSee('data-jastiper-lng="112.7892"', false);

        // Tahap sebelumnya (diproses) tidak menampilkan peta.
        $pesanan->update(['status' => 'diproses']);
        $this->actingAs($pembeli)
            ->get(route('pesanan.progres', $pesanan->id))
            ->assertOk()
            ->assertDontSee('data-peta-pengantaran', false);
    }

    public function test_halaman_pembeli_tidak_memiliki_tombol_ubah_status(): void
    {
        [$jastiper, , , $pesanan] = $this->siapPesanan();
        $this->actingAs($jastiper)
            ->get(route('dashboard.pembeli', $pesanan->postingan_jastip_id))
            ->assertOk()
            ->assertDontSee('Mulai antar')
            ->assertDontSee('Tandai Selesai')
            ->assertSee('data-gps-template');
    }
}
