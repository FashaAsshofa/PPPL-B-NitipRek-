<?php

namespace Tests\Feature;

use App\Models\Pesanan;
use App\Models\PostinganJastip;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AlurJastipWiddaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');
    }

    private function gambar(string $nama): UploadedFile
    {
        // PNG 1x1 asli, supaya tidak membutuhkan ekstensi GD.
        return UploadedFile::fake()->createWithContent($nama, base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        ));
    }

    /** UC-15: jastiper membuat postingan beserta metode pembayaran. */
    private function posting(User $jastiper): PostinganJastip
    {
        $this->actingAs($jastiper);
        $this->get(route('jastip.create'))->assertOk();
        $this->post(route('jastip.validasi'), [
            'judul' => 'Keliling Keputih',
            'deskripsi' => 'Sambil beli makan',
            'lokasi' => ['Warung Keputih'],
            'ongkir' => 2000,
            'batas_waktu' => now()->addHours(3)->format('Y-m-d\TH:i'),
            'menu' => [['nama_produk' => 'Mie Ayam', 'harga' => 15000]],
        ])->assertOk()->assertViewIs('tambah-jastip.tambah-titip-2');
        $this->post(route('jastip.store'), ['metode' => [['nama_bank' => 'BNI', 'no_rekening' => '123']]])
            ->assertOk()->assertViewIs('tambah-jastip.tambah-titip-3');

        return PostinganJastip::sole();
    }

    /** UC-06: pembeli baru (belum punya alamat) memesan. */
    private function pesan(User $pembeli, PostinganJastip $jastip): Pesanan
    {
        $this->actingAs($pembeli)->post(route('pesanan.store'), [
            'postingan_jastip_id' => $jastip->id,
            'items' => [['item_jastip_id' => $jastip->itemJastip->first()->id, 'jumlah' => 2]],
            'alamat' => 'Asrama Gedung Z 203',
        ])->assertRedirect();

        return Pesanan::sole();
    }

    public function test_uc14_template_tersimpan_dan_bisa_diterapkan(): void
    {
        $user = User::factory()->create(['username' => 'jastiper']);

        $this->actingAs($user)->post(route('template.store'), [
            'judul' => 'Template Pagi',
            'lokasi' => ['Kantin'],
            'ongkir' => 3000,
            'menu' => [['nama_produk' => 'Nasi Kuning', 'harga' => 10000]],
        ])->assertOk()->assertViewIs('dashboard-jastip.template-setting')->assertSee('Template Pagi');

        $template = $user->templateJastip()->sole();
        $this->get(route('template.show', $template->id))->assertSee('Nasi Kuning');
        $this->get(route('jastip.template', $template->id))->assertSee('Template Pagi')->assertSee('Nasi Kuning');

        $lain = User::factory()->create(['username' => 'lain']);
        $this->actingAs($lain)->get(route('template.show', $template->id))->assertNotFound();
    }

    public function test_uc15_sampai_uc13_alur_pesanan_tersambung(): void
    {
        $jastiper = User::factory()->create(['username' => 'jastiper']);
        $pembeli = User::factory()->create(['username' => 'pembeli']);

        $jastip = $this->posting($jastiper);
        $pesanan = $this->pesan($pembeli, $jastip);
        $this->assertEquals(32000, (float) $pesanan->total_bayar);

        // UC-07
        $this->post(route('pembayaran.store', $pesanan->id), ['bukti_bayar' => $this->gambar('bukti.png')])
            ->assertRedirectToRoute('pesen-jastip.tunggu');

        // UC-16
        $this->actingAs($jastiper)->get(route('pembayaran.buka', $pesanan->id))->assertOk()->assertSee('Mie Ayam');
        $this->post(route('pembayaran.verifikasi', $pesanan->pembayaran()->latest('id')->value('id')))
            ->assertOk()->assertViewIs('dashboard-jastip.detail-jastip-pembeli')->assertSee($pembeli->name)->assertSee('Mulai antar');
        $this->assertSame('diproses', $pesanan->fresh()->status);
        $this->assertSame(2, $pesanan->fresh()->tahap_progres);
        $this->assertSame('terverifikasi', $pesanan->pembayaran()->sole()->status_verifikasi);
        $this->assertDatabaseHas('notifikasi', ['user_id' => $pembeli->id, 'pesanan_id' => $pesanan->id]);

        // Jastiper mulai mengantar, lalu menandai selesai; pembeli melihat progres dan bisa menilai.
        $this->actingAs($jastiper)->patch(route('pesanan.tandai-diantar', $pesanan->id))->assertRedirect();
        $this->assertSame('diantar', $pesanan->fresh()->status);
        $this->assertSame(3, $pesanan->fresh()->tahap_progres);
        $this->get(route('dashboard.pembeli', $jastip->id))->assertSee('Tandai Selesai')->assertDontSee('Mulai antar');
        $this->actingAs($pembeli)->get(route('pesanan.progres', $pesanan->id))
            ->assertOk()->assertSee('progres-3.png')->assertDontSee('?tahap=');

        $this->actingAs($jastiper)->post(route('dashboard.selesai', $pesanan->id));
        $this->assertSame('selesai', $pesanan->fresh()->status);
        $this->assertSame(4, $pesanan->fresh()->tahap_progres);

        // UC-13
        $this->actingAs($pembeli)->get(route('pesanan.status', 'selesai'))->assertSee('Keliling Keputih');
        $this->get(route('pesanan.status', 'belum'))->assertDontSee('Keliling Keputih');
    }

    public function test_transisi_diantar_dan_selesai_hanya_untuk_pemilik_dan_urutan_yang_benar(): void
    {
        [$jastiper, $pembeli, , $pesanan] = $this->siapVerifikasi();
        $this->actingAs($jastiper)->post(route('pembayaran.verifikasi', $pesanan->pembayaran()->latest('id')->value('id')))->assertOk();

        // Pembeli bukan pemilik postingan.
        $this->actingAs($pembeli)->patch(route('pesanan.tandai-diantar', $pesanan->id))->assertNotFound();
        $this->post(route('dashboard.selesai', $pesanan->id))->assertNotFound();

        // Belum diantar, jadi tidak boleh langsung selesai.
        $this->actingAs($jastiper)->post(route('dashboard.selesai', $pesanan->id))->assertForbidden();
        $this->assertSame('diproses', $pesanan->fresh()->status);

        $this->patch(route('pesanan.tandai-diantar', $pesanan->id))->assertRedirect();
        $this->assertSame('diantar', $pesanan->fresh()->status);
        $this->patch(route('pesanan.tandai-diantar', $pesanan->id))->assertForbidden();

        $this->post(route('dashboard.selesai', $pesanan->id))->assertRedirect();
        $this->assertSame('selesai', $pesanan->fresh()->status);
        $this->post(route('dashboard.selesai', $pesanan->id))->assertForbidden();
    }

    public function test_penilaian_hanya_bisa_diberikan_satu_kali_dan_tidak_bisa_diubah(): void
    {
        [$jastiper, $pembeli, , $pesanan] = $this->siapVerifikasi();
        $this->actingAs($jastiper)->post(route('pembayaran.verifikasi', $pesanan->pembayaran()->latest('id')->value('id')))->assertOk();
        $this->patch(route('pesanan.tandai-diantar', $pesanan->id));
        $this->post(route('dashboard.selesai', $pesanan->id));

        $this->actingAs($pembeli)->get(route('pesanan.progres', $pesanan->id))
            ->assertOk()->assertSee('Beri Penilaian')->assertDontSee('Penilaianmu:');

        $this->post(route('rating.store', $pesanan->id), ['rating' => 4])->assertRedirectToRoute('pesanan.progres', $pesanan->id);

        $this->get(route('pesanan.progres', $pesanan->id))
            ->assertOk()->assertSee('Penilaianmu: ★★★★')->assertDontSee('Ubah Penilaian')->assertDontSee('Beri Penilaian');

        $this->post(route('rating.store', $pesanan->id), ['rating' => 1])->assertForbidden();
        $this->assertSame(4, $pesanan->reviewJastiper()->sole()->rating);
    }

    public function test_uc16_menolak_verifikasi_tidak_sah(): void
    {
        [$jastiper, $pembeli, , $pesanan] = $this->siapVerifikasi();
        $lama = $pesanan->pembayaran()->sole();

        // Bukan jastiper pemilik postingan, atau pembayaran tidak ada.
        $this->actingAs($pembeli)->post(route('pembayaran.verifikasi', $lama->id))->assertNotFound();
        $this->actingAs($jastiper)->post(route('pembayaran.verifikasi', 999))->assertNotFound();

        // Bukti yang sudah digantikan bukti lebih baru tidak boleh diverifikasi.
        $lama->replicate()->save();
        $this->post(route('pembayaran.verifikasi', $lama->id))->assertSessionHasErrors('verifikasi');

        // Pesanan batal juga ditolak.
        $pesanan->update(['status' => 'batal']);
        $this->post(route('pembayaran.verifikasi', $pesanan->pembayaran()->latest('id')->value('id')))->assertSessionHasErrors('verifikasi');
        $this->assertSame('batal', $pesanan->fresh()->status);
    }

    private function isianTemplate(array $ubah = []): array
    {
        return $ubah + [
            'judul' => 'Template Pagi',
            'lokasi' => ['Kantin'],
            'ongkir' => 3000,
            'menu' => [['nama_produk' => 'Nasi Kuning', 'harga' => 10000]],
        ];
    }

    private function siapVerifikasi(): array
    {
        $jastiper = User::factory()->create(['username' => 'jastiper']);
        $pembeli = User::factory()->create(['username' => 'pembeli']);
        $jastip = $this->posting($jastiper);
        $pesanan = $this->pesan($pembeli, $jastip);
        $this->post(route('pembayaran.store', $pesanan->id), ['bukti_bayar' => $this->gambar('bukti.png')]);

        return [$jastiper, $pembeli, $jastip, $pesanan];
    }

    /** Isi draf UC-15 sampai tepat sebelum klik Lanjut di halaman metode pembayaran. */
    private function isiDraf(User $jastiper): void
    {
        $this->actingAs($jastiper)->post(route('jastip.validasi'), [
            'menu' => [['nama_produk' => 'Mie Ayam', 'harga' => 15000]],
            'judul' => 'Keliling', 'deskripsi' => 'Buka', 'lokasi' => ['Keputih'], 'ongkir' => 2000,
            'batas_waktu' => now()->addHours(3)->format('Y-m-d\TH:i'),
        ])->assertOk();
    }

    public function test_halaman_uc13_sampai_uc16_memerlukan_login(): void
    {
        foreach (['pesanan.index', 'template.index', 'template.create', 'jastip.create'] as $rute) {
            $this->get(route($rute))->assertRedirectToRoute('login');
        }
        $this->post(route('pembayaran.verifikasi', 1))->assertRedirectToRoute('login');
    }

    public function test_uc13_hanya_menampilkan_pesanan_sendiri_dan_sesuai_tab(): void
    {
        [$jastiper, $pembeli, , $pesanan] = $this->siapVerifikasi();

        $this->actingAs($pembeli)->get(route('pesanan.index'))
            ->assertOk()->assertViewHas('list_pesanan', fn ($list) => $list->pluck('id')->all() === [$pesanan->id]);
        $this->get(route('pesanan.status', 'belum'))->assertViewHas('list_pesanan', fn ($list) => $list->count() === 1);
        foreach (['selesai', 'batal', 'tidak-ada'] as $tab) {
            $this->get(route('pesanan.status', $tab))->assertOk()->assertViewHas('list_pesanan', fn ($list) => $list->isEmpty());
        }

        // Tab "Dalam proses" mencakup baik diproses maupun diantar.
        $this->actingAs($jastiper)->post(route('pembayaran.verifikasi', $pesanan->pembayaran()->latest('id')->value('id')))->assertOk();
        foreach (['diproses', 'diantar'] as $statusProses) {
            $pesanan->update(['status' => $statusProses]);
            $this->actingAs($pembeli)->get(route('pesanan.status', 'proses'))->assertOk()
                ->assertViewHas('list_pesanan', fn ($list) => $list->pluck('id')->all() === [$pesanan->id])
                ->assertSee('Dalam proses');
        }

        $this->actingAs(User::factory()->create(['username' => 'lain']))->get(route('pesanan.index'))
            ->assertViewHas('list_pesanan', fn ($list) => $list->isEmpty());
    }

    public function test_uc14_input_tidak_valid_tidak_menyimpan_apa_pun(): void
    {
        $this->actingAs(User::factory()->create(['username' => 'jastiper']))
            ->from(route('template.create'))
            ->post(route('template.store'), $this->isianTemplate(['menu' => []]))
            ->assertOk()->assertViewIs('dashboard-jastip.template-setting-tambah')->assertViewHas('errors', fn ($errors) => $errors->has('menu'));

        $this->assertDatabaseCount('template_jastip', 0);
    }

    public function test_uc14_rollback_bila_menu_gagal_disimpan(): void
    {
        \App\Models\ItemTemplateJastip::creating(fn () => throw new \RuntimeException('gagal buatan'));

        $this->actingAs(User::factory()->create(['username' => 'jastiper']))
            ->post(route('template.store'), $this->isianTemplate())->assertStatus(500);

        $this->assertDatabaseCount('template_jastip', 0);
        $this->assertDatabaseCount('lokasi_template_jastip', 0);
        $this->assertDatabaseCount('item_template_jastip', 0);
    }

    public function test_uc14_kirim_ulang_form_yang_sama_tidak_menggandakan_template(): void
    {
        $this->actingAs(User::factory()->create(['username' => 'jastiper']));
        $isian = $this->isianTemplate(['form_token' => 'abc']);

        $this->post(route('template.store'), $isian)->assertOk();
        $this->post(route('template.store'), $isian)->assertOk();

        $this->assertDatabaseCount('template_jastip', 1);
    }

    public function test_uc14_edit_dan_hapus_template(): void
    {
        $user = User::factory()->create(['username' => 'jastiper']);
        $this->actingAs($user)->post(route('template.store'), $this->isianTemplate());
        $template = $user->templateJastip()->sole();

        $this->put(route('template.update', $template->id), $this->isianTemplate([
            'judul' => 'Template Sore',
            'menu' => [['nama_produk' => 'Soto', 'harga' => 12000]],
        ]))->assertRedirectToRoute('template.index');
        $this->assertSame('Template Sore', $template->fresh()->judul);
        $this->assertSame(['Soto'], $template->itemTemplateJastip()->pluck('nama_item')->all());
        $this->assertSame(['Kantin'], $template->lokasiTemplateJastip()->pluck('nama_lokasi')->all());

        $this->delete(route('template.destroy', $template->id))->assertRedirectToRoute('template.index');
        $this->assertDatabaseCount('template_jastip', 0);
        $this->assertDatabaseCount('item_template_jastip', 0);
    }

    public function test_uc15_menyimpan_semua_data_postingan(): void
    {
        $jastip = $this->posting(User::factory()->create(['username' => 'jastiper']));

        $this->assertSame('buka', $jastip->status_jastip);
        $this->assertSame(['Mie Ayam'], $jastip->itemJastip()->pluck('nama_item')->all());
        $this->assertSame(['Warung Keputih'], $jastip->lokasiPostinganJastip()->pluck('nama_lokasi')->all());
        $this->assertSame(['BNI - 123'], $jastip->metodePembayaran()->pluck('nomor_rekening')->all());
    }

    public function test_uc15_unggah_qris_dan_template_milik_orang_lain(): void
    {
        $jastiper = User::factory()->create(['username' => 'jastiper']);
        $this->isiDraf($jastiper);
        $this->post(route('jastip.qris'), ['file_qris' => $this->gambar('qris.png'), 'metode' => [['nama_bank' => 'BNI', 'no_rekening' => '123']]])
            ->assertOk()->assertViewIs('tambah-jastip.tambah-titip-2-qris')->assertSee('BNI');

        $this->post(route('template.store'), $this->isianTemplate());
        $template = $jastiper->templateJastip()->sole();
        $this->actingAs(User::factory()->create(['username' => 'lain']))
            ->get(route('jastip.template', $template->id))->assertNotFound();
        $this->get(route('jastip.template', 999))->assertNotFound();
    }

    public function test_uc15_input_gagal_menampilkan_kembali_halamannya(): void
    {
        $jastiper = User::factory()->create(['username' => 'jastiper']);
        $this->actingAs($jastiper);

        $this->post(route('jastip.validasi'), ['judul' => 'Judul Tersisa'])
            ->assertOk()->assertViewIs('tambah-jastip.tambah-titip')->assertSee('Judul Tersisa')
            ->assertViewHas('errors', fn ($errors) => $errors->has('menu'));
        $this->post(route('jastip.qris'), [])->assertRedirectToRoute('jastip.create');
        $this->post(route('jastip.store'))->assertRedirectToRoute('jastip.create');

        $this->isiDraf($jastiper);
        $this->post(route('jastip.qris'), [])
            ->assertViewIs('tambah-jastip.tambah-titip-2')->assertViewHas('errors', fn ($errors) => $errors->has('file_qris'));

        $this->assertDatabaseCount('postingan_jastip', 0);
    }

    public function test_uc15_tanpa_metode_pembayaran_tidak_tersimpan(): void
    {
        $this->isiDraf(User::factory()->create(['username' => 'jastiper']));

        $this->post(route('jastip.store'))
            ->assertViewIs('tambah-jastip.tambah-titip-2')->assertViewHas('errors', fn ($errors) => $errors->has('metode'));
        $this->assertDatabaseCount('postingan_jastip', 0);
    }

    public function test_uc15_rollback_bila_metode_pembayaran_gagal_disimpan(): void
    {
        $this->isiDraf(User::factory()->create(['username' => 'jastiper']));
        \App\Models\MetodePembayaran::creating(fn () => throw new \RuntimeException('gagal buatan'));

        $this->post(route('jastip.store'), ['metode' => [['nama_bank' => 'BNI', 'no_rekening' => '123']]])->assertStatus(500);

        foreach (['postingan_jastip', 'lokasi_postingan_jastip', 'item_jastip', 'metode_pembayaran'] as $tabel) {
            $this->assertDatabaseCount($tabel, 0);
        }
    }

    public function test_uc16_rollback_bila_notifikasi_gagal(): void
    {
        [$jastiper, , , $pesanan] = $this->siapVerifikasi();
        \App\Models\Notifikasi::creating(fn () => throw new \RuntimeException('gagal buatan'));

        $this->actingAs($jastiper)->post(route('pembayaran.verifikasi', $pesanan->pembayaran()->latest('id')->value('id')))->assertStatus(500);

        $this->assertSame('menunggu', $pesanan->fresh()->status);
        $this->assertSame('menunggu', $pesanan->pembayaran()->sole()->status_verifikasi);
        $this->assertDatabaseCount('notifikasi', 0);
    }

    public function test_uc16_verifikasi_dua_kali_hanya_diproses_sekali(): void
    {
        [$jastiper, , , $pesanan] = $this->siapVerifikasi();
        $this->actingAs($jastiper)->post(route('pembayaran.verifikasi', $pesanan->pembayaran()->latest('id')->value('id')))->assertOk();

        $this->post(route('pembayaran.verifikasi', $pesanan->pembayaran()->latest('id')->value('id')))->assertSessionHasErrors('verifikasi');

        $this->assertDatabaseCount('notifikasi', 1);
        $this->post(route('pembayaran.verifikasi', 999))->assertNotFound();
    }

    public function test_uc16_popup_bukti_dan_hubungi_pembeli(): void
    {
        [$jastiper, $pembeli, , $pesanan] = $this->siapVerifikasi();

        $this->actingAs($jastiper)->get(route('pembayaran.buka', $pesanan->id))
            ->assertOk()->assertViewHas('data_bukti_pembayaran', fn ($b) => $b->pesanan_id === $pesanan->id);
        $this->get(route('pembayaran.hubungi', $pembeli->id))->assertOk()->assertSee($pembeli->name);
        $this->get(route('pembayaran.hubungi', $jastiper->id))->assertNotFound();
        $this->actingAs($pembeli)->get(route('pembayaran.buka', $pesanan->id))->assertNotFound();
    }

    public function test_create_eloquent_biasa_tetap_berlaku_pada_model_yang_ditambah_signature(): void
    {
        $user = User::factory()->create(['username' => 'jastiper']);

        $postingan = PostinganJastip::create(['user_id' => $user->id, 'judul' => 'A', 'deskripsi' => 'B', 'deadline' => now()]);
        $template = \App\Models\TemplateJastip::create(['user_id' => $user->id, 'judul' => 'T']);
        $notifikasi = \App\Models\Notifikasi::create(['user_id' => $user->id, 'judul' => 'J', 'pesan' => 'P', 'tipe' => 'x']);

        $this->assertInstanceOf(PostinganJastip::class, $postingan);
        $this->assertInstanceOf(\App\Models\TemplateJastip::class, $template);
        $this->assertInstanceOf(\App\Models\Notifikasi::class, $notifikasi);
    }
}
