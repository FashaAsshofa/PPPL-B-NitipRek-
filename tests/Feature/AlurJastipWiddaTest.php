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
        $this->post(route('jastip.menu'), ['nama_produk' => 'Mie Ayam', 'harga' => 15000])
            ->assertRedirectToRoute('jastip.create');
        $this->post(route('jastip.validasi'), [
            'judul' => 'Keliling Keputih',
            'deskripsi' => 'Sambil beli makan',
            'lokasi' => ['Warung Keputih'],
            'ongkir' => 2000,
            'batas_waktu' => now()->addHours(3)->format('Y-m-d\TH:i'),
        ])->assertRedirectToRoute('jastip.metode');
        $this->post(route('jastip.bank'), ['nama_bank' => 'BNI', 'no_rekening' => '123'])
            ->assertRedirectToRoute('jastip.metode');
        $this->post(route('jastip.store'))->assertRedirectToRoute('tambah-titip-3');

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
        ])->assertRedirectToRoute('template.index');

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
        $this->post(route('pembayaran.verifikasi', $pesanan->id))->assertRedirectToRoute('dashboard.pembeli', $jastip->id);
        $this->assertSame('diproses', $pesanan->fresh()->status);
        $this->assertSame('terverifikasi', $pesanan->pembayaran()->sole()->status_verifikasi);
        $this->assertDatabaseHas('notifikasi', ['user_id' => $pembeli->id, 'pesanan_id' => $pesanan->id]);

        // Jastiper menandai selesai, pembeli menerima notifikasi dan bisa menilai.
        $this->actingAs($jastiper)->post(route('dashboard.selesai', $pesanan->id));
        $this->assertSame('selesai', $pesanan->fresh()->status);

        // UC-13
        $this->actingAs($pembeli)->get(route('pesanan.status', 'selesai'))->assertSee('Keliling Keputih');
        $this->get(route('pesanan.status', 'belum'))->assertDontSee('Keliling Keputih');
    }

    public function test_uc16_menolak_verifikasi_tanpa_bukti_atau_oleh_orang_lain(): void
    {
        $jastiper = User::factory()->create(['username' => 'jastiper']);
        $pembeli = User::factory()->create(['username' => 'pembeli']);
        $pesanan = $this->pesan($pembeli, $this->posting($jastiper));

        $this->actingAs($pembeli)->post(route('pembayaran.verifikasi', $pesanan->id))->assertNotFound();
        $this->actingAs($jastiper)->post(route('pembayaran.verifikasi', $pesanan->id))->assertSessionHasErrors('verifikasi');
        $this->assertSame('menunggu', $pesanan->fresh()->status);
    }
}
