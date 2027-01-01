<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AkunDanTimelineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_form_daftar_membuat_akun_dan_membuka_timeline(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('action="'.route('register.store').'" method="post"', false)
            ->assertSee('name="email"', false)
            ->assertDontSee('name="name"', false);

        $this->post(route('register.store'), [
            'username' => 'rani',
            'email' => 'rani@example.test',
            'password' => 'password-baru',
        ])->assertRedirectToRoute('timeline.index');

        $user = User::where('username', 'rani')->sole();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('rani', $user->name);
        $this->assertTrue(Hash::check('password-baru', $user->password));
    }

    public function test_form_login_memvalidasi_kredensial_dan_membuka_timeline(): void
    {
        $user = User::factory()->create(['username' => 'rani']);
        $login = route('login');

        $this->get($login)
            ->assertOk()
            ->assertSee('action="'.$login.'" method="post"', false)
            ->assertSee('name="_token"', false);

        $this->from($login)->post($login, ['username' => 'rani', 'password' => 'salah'])
            ->assertRedirect($login)
            ->assertSessionHasErrors('username');
        $this->assertGuest();
        $this->get($login)->assertSee('Username atau password salah.');

        $this->post($login, ['username' => 'rani', 'password' => 'password'])
            ->assertRedirectToRoute('timeline.index');
        $this->assertAuthenticatedAs($user);
    }

    public function test_profil_dan_timeline_memerlukan_login(): void
    {
        $this->get(route('profil.edit'))->assertRedirectToRoute('login');
        $this->put(route('profil.update'))->assertRedirectToRoute('login');
        $this->get(route('timeline.index'))->assertRedirectToRoute('login');
    }

    public function test_form_profil_menyimpan_data_akun_yang_masuk(): void
    {
        $user = User::factory()->create(['name' => 'Rani Lama', 'username' => 'rani']);

        $this->actingAs($user)->get(route('profil.edit'))
            ->assertOk()
            ->assertSee('Rani Lama')
            ->assertSee('name="_method" value="PUT"', false);

        $this->put(route('profil.update'), [
            'name' => 'Rani Baru',
            'username' => 'rani',
            'email' => $user->email,
            'password' => '',
        ])->assertRedirectToRoute('profil.edit');

        $this->assertSame('Rani Baru', $user->fresh()->name);
        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_timeline_menampilkan_postingan_dan_item_dari_database(): void
    {
        $user = User::factory()->create(['name' => 'Rani Pembeli', 'username' => 'rani']);
        $this->actingAs($user)->get(route('timeline.index'))
            ->assertOk()->assertSee('Belum ada postingan jastip.');

        $jastip = $user->postinganJastip()->create([
            'judul' => 'Jastip Kantin Teknik',
            'deskripsi' => 'Buka sampai sore.',
            'deadline' => now()->addHours(2),
        ]);
        $jastip->itemJastip()->create(['nama_item' => 'Nasi ayam', 'harga' => 15000, 'stok' => 3]);
        $jastip->lokasiPostinganJastip()->create(['nama_lokasi' => 'Kantin utama']);

        $this->get(route('timeline.index'))
            ->assertOk()
            ->assertSee('Jastip Kantin Teknik')
            ->assertSee('Rani Pembeli')
            ->assertSee('Nasi ayam')
            ->assertSee('Rp. 15.000')
            ->assertSee('Kantin utama')
            ->assertSee(route('jastip.show', $jastip->id))
            ->assertDontSee('Ayam Bakar Bu Karti');
    }

    public function test_pencarian_dan_filter_timeline_bekerja(): void
    {
        $user = User::factory()->create(['username' => 'rani']);
        $buka = $user->postinganJastip()->create([
            'judul' => 'Jastip Kopi Susu',
            'deskripsi' => 'Kopi segar.',
            'deadline' => now()->addHours(3),
            'status_jastip' => 'buka',
            'tag' => 'minuman',
        ]);
        $tutup = $user->postinganJastip()->create([
            'judul' => 'Jastip Nasi Padang',
            'deskripsi' => 'Sudah habis.',
            'deadline' => now()->subDay(),
            'status_jastip' => 'tutup',
            'tag' => 'makanan',
        ]);

        $this->actingAs($user)->get(route('timeline.index', ['q' => 'Kopi']))
            ->assertOk()
            ->assertSee($buka->judul)
            ->assertDontSee($tutup->judul);

        $this->get(route('timeline.index', ['tag' => 'makanan']))
            ->assertOk()
            ->assertSee($tutup->judul)
            ->assertDontSee($buka->judul);

        $this->get(route('timeline.index', ['status' => 'buka']))
            ->assertOk()
            ->assertSee($buka->judul)
            ->assertDontSee($tutup->judul);

        $this->get(route('timeline.index', ['status' => 'tutup']))
            ->assertOk()
            ->assertSee($tutup->judul)
            ->assertDontSee($buka->judul);
    }

    public function test_logout_mengakhiri_sesi_dan_kembali_ke_halaman_daftar(): void
    {
        $user = User::factory()->create(['username' => 'rani']);

        $this->actingAs($user)->post(route('logout'))
            ->assertRedirectToRoute('register');

        $this->assertGuest();
    }

    public function test_hapus_akun_menghapus_user_dan_kembali_ke_halaman_daftar(): void
    {
        $user = User::factory()->create(['username' => 'rani']);
        $alamat = $user->alamatPengantaran()->create([
            'label' => 'Asrama',
            'penerima' => 'Rani',
            'detail_alamat' => 'Blok A',
        ]);
        $jastip = $user->postinganJastip()->create([
            'judul' => 'Jastip Test',
            'deskripsi' => 'Desc',
            'deadline' => now()->addDay(),
            'status_jastip' => 'buka',
        ]);
        $metode = $jastip->metodePembayaran()->create([
            'nama_penerima' => 'Rani',
            'jenis' => 'transfer',
            'nomor_rekening' => '123',
        ]);
        $pesanan = $user->pesanan()->create([
            'postingan_jastip_id' => $jastip->id,
            'alamat_pengantaran_id' => $alamat->id,
            'status' => 'menunggu',
            'total_bayar' => 10000,
            'tgl_pesan' => now(),
        ]);
        $pesanan->pembayaran()->create([
            'metode_pembayaran_id' => $metode->id,
            'nominal' => 10000,
            'status_verifikasi' => 'menunggu',
            'tgl_bayar' => now(),
        ]);

        $this->actingAs($user)->delete(route('profil.destroy'))
            ->assertRedirectToRoute('register');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_ubah_username_mempertahankan_foto_profil_dan_bisa_unggah_foto_baru(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['name' => 'Rina Maharani', 'username' => 'rina']);

        // Ubah nama & username tanpa unggah foto baru -> foto bawaan tetap tersimpan.
        $this->actingAs($user)->put(route('profil.update'), [
            'name' => 'Rina Maharana',
            'username' => 'rinaa',
            'email' => $user->email,
        ])->assertRedirectToRoute('profil.edit');

        $this->assertSame('images/avatars/rina.png', $user->fresh()->foto_profil);
        $this->assertStringEndsWith('images/avatars/rina.png', (string) $user->fresh()->avatarUrl());

        // Unggah foto profil baru (PNG 1x1 valid tanpa butuh ekstensi GD).
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');
        $file = UploadedFile::fake()->createWithContent('baru.png', $png);

        $this->actingAs($user->fresh())->put(route('profil.update'), [
            'name' => 'Rina Maharana',
            'username' => 'rinaa',
            'email' => $user->email,
            'foto_profil' => $file,
        ])->assertRedirectToRoute('profil.edit');

        $fotoBaru = $user->fresh()->foto_profil;
        $this->assertStringStartsWith('avatars/', (string) $fotoBaru);
        Storage::disk('public')->assertExists($fotoBaru);
    }
}
