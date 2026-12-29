<?php

namespace Tests\Feature;

use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\PostinganJastip;
use App\Models\User;
use Database\Seeders\NitipRekSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AlurPesananTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(NitipRekSeeder::class);
    }

    private function pembeli(): User
    {
        return User::where('username', 'budi')->sole();
    }

    public function test_halaman_uc05_uc07_memerlukan_login(): void
    {
        $this->get(route('jastip.show', 1))->assertRedirect();
        $this->get(route('pesanan.kustomisasi', 1))->assertRedirect();
        $this->get(route('pembayaran.show', 1))->assertRedirect();
    }

    public function test_detail_jastip_menampilkan_data_dari_database(): void
    {
        $jastip = PostinganJastip::with(['user', 'itemJastip'])->findOrFail(1);

        $respon = $this->actingAs($this->pembeli())->get(route('jastip.show', $jastip->id))->assertOk();

        $respon->assertSee($jastip->judul)
            ->assertSee($jastip->user->name)
            ->assertSee($jastip->itemJastip->first()->nama_item)
            ->assertSee(route('pesanan.kustomisasi', $jastip->id), false);
    }

    public function test_form_titip_sekarang_mengirim_ke_pesanan_store(): void
    {
        $jastip = PostinganJastip::with('itemJastip')->findOrFail(1);

        $this->actingAs($this->pembeli())
            ->get(route('pesanan.kustomisasi', $jastip->id))
            ->assertOk()
            ->assertSee('action="'.route('pesanan.store').'" method="post"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('name="postingan_jastip_id" value="'.$jastip->id.'"', false)
            ->assertSee('name="items[0][item_jastip_id]" value="'.$jastip->itemJastip->first()->id.'"', false);
    }

    public function test_alur_pesan_lalu_bayar_menyimpan_data(): void
    {
        Storage::fake('public');

        $pembeli = $this->pembeli();
        $jastip = PostinganJastip::with('itemJastip')->findOrFail(1);
        $item = $jastip->itemJastip->first();
        $sebelum = Pesanan::count();

        // UC-06: kirim pesanan.
        $this->actingAs($pembeli)->post(route('pesanan.store'), [
            'postingan_jastip_id' => $jastip->id,
            'items' => [['item_jastip_id' => $item->id, 'jumlah' => 2, 'catatan' => 'pedas']],
        ])->assertRedirect();

        $this->assertSame($sebelum + 1, Pesanan::count());
        $pesanan = Pesanan::latest('id')->first();
        $this->assertSame($pembeli->id, $pesanan->user_id);
        $this->assertSame('menunggu', $pesanan->status);
        $this->assertEquals((float) $jastip->biaya_jasa + 2 * (float) $item->harga, (float) $pesanan->total_bayar);

        // UC-07: halaman bayar menampilkan metode pembayaran dan total, lalu bukti diunggah.
        $this->actingAs($pembeli)->get(route('pembayaran.show', $pesanan->id))
            ->assertOk()
            ->assertSee('BANK DUMMY')
            ->assertSee(number_format((float) $pesanan->total_bayar, 0, ',', '.'))
            ->assertSee(route('pembayaran.bukti', $pesanan->id), false);

        $this->actingAs($pembeli)->get(route('pembayaran.bukti', $pesanan->id))
            ->assertOk()
            ->assertSee('action="'.route('pembayaran.store', $pesanan->id).'"', false)
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="bukti_bayar"', false);

        $this->actingAs($pembeli)->post(route('pembayaran.store', $pesanan->id), [
            'bukti_bayar' => UploadedFile::fake()->image('bukti.png'),
        ])->assertRedirectToRoute('pesen-jastip.tunggu');

        $pembayaran = Pembayaran::where('pesanan_id', $pesanan->id)->sole();
        $this->assertSame('menunggu', $pembayaran->status_verifikasi);
        Storage::disk('public')->assertExists($pembayaran->bukti_bayar);
    }

    public function test_halaman_bayar_dan_popup_upload_menampilkan_nomor_rekening(): void
    {
        // Revisi tampilan pembayaran (Anggi): nomor rekening tujuan transfer tampil di halaman bayar & popup bukti.
        $pembeli = $this->pembeli();
        $pesanan = Pesanan::where('user_id', $pembeli->id)->firstOrFail();

        // Rekening dari metode pembayaran transfer milik jastip.
        foreach (['pembayaran.show', 'pembayaran.bukti'] as $rute) {
            $this->actingAs($pembeli)->get(route($rute, $pesanan->id))
                ->assertOk()
                ->assertSee('BANK DUMMY')
                ->assertSee('1234567890');
        }

        // Jastip yang hanya punya QRIS tetap menampilkan contoh rekening dari Figma.
        $jastip = PostinganJastip::create([
            'user_id' => User::where('username', 'rina')->sole()->id,
            'judul' => 'Jastip QRIS Saja',
            'deskripsi' => 'Uji rekening',
            'deadline' => now()->addHours(3),
            'biaya_jasa' => 2000,
            'status_jastip' => 'buka',
        ]);
        $jastip->metodePembayaran()->create([
            'nama_penerima' => 'Rina Maharani',
            'jenis' => 'qris',
        ]);
        $pesananQris = Pesanan::create([
            'user_id' => $pembeli->id,
            'postingan_jastip_id' => $jastip->id,
            'alamat_pengantaran_id' => $pesanan->alamat_pengantaran_id,
            'status' => 'menunggu',
            'total_bayar' => 12000,
            'tgl_pesan' => now(),
        ]);

        foreach (['pembayaran.show', 'pembayaran.bukti'] as $rute) {
            $this->actingAs($pembeli)->get(route($rute, $pesananQris->id))
                ->assertOk()
                ->assertSee('BNI')
                ->assertSee('5052626888')
                ->assertSee('ShopeePay')
                ->assertSee('95955585855')
                ->assertSee('Gopay')
                ->assertSee('0859441252658');
        }
    }

    public function test_pesanan_milik_orang_lain_tidak_bisa_dibuka(): void
    {
        $pesananBudi = Pesanan::where('user_id', $this->pembeli()->id)->firstOrFail();
        $citra = User::where('username', 'citra')->sole();

        $this->actingAs($citra)->get(route('pembayaran.show', $pesananBudi->id))->assertNotFound();
    }
}
