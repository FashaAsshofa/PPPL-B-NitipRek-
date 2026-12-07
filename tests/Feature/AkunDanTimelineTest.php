<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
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
}
