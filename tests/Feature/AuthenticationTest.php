<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_inventory_pages_require_login(): void
    {
        $this->get(route('login'))->assertOk();

        foreach (['barang', 'kategori', 'ruangan', 'penanggung-jawab'] as $resource) {
            $this->get(route($resource.'.index'))->assertRedirect(route('login'));
            $this->post(route($resource.'.store'))->assertRedirect(route('login'));
        }
    }

    public function test_officer_can_log_in_and_log_out(): void
    {
        $officer = User::factory()->create(['username' => 'petugas-uji']);

        $this->post(route('login.store'), [
            'username' => 'PETUGAS-UJI',
            'password' => 'password',
        ])->assertRedirect(route('barang.index'));

        $this->assertAuthenticatedAs($officer);
        $this->get(route('barang.index'))->assertOk();

        $this->post(route('logout'))->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get(route('barang.index'))->assertRedirect(route('login'));
    }

    public function test_incorrect_password_keeps_the_user_logged_out(): void
    {
        $officer = User::factory()->create();

        $this->from(route('login'))->post(route('login.store'), [
            'username' => $officer->username,
            'password' => 'wrong-password',
        ])->assertRedirect(route('login'))->assertSessionHasErrors('username');

        $this->assertGuest();
    }

    public function test_login_returns_officer_to_requested_private_page(): void
    {
        $officer = User::factory()->create();

        $this->get(route('kategori.create'))->assertRedirect(route('login'));
        $this->post(route('login.store'), [
            'username' => $officer->username,
            'password' => 'password',
        ])->assertRedirect(route('kategori.create'));

        $this->get(route('kategori.create'))->assertOk();
    }

    public function test_login_form_renders_after_rejecting_a_non_text_username(): void
    {
        $this->followingRedirects()->from(route('login'))->post(route('login.store'), [
            'username' => ['invalid'],
            'password' => 'password',
        ])->assertOk()->assertSee('Masuk ke Inventaris Lab');

        $this->assertGuest();
    }

    public function test_account_creation_command_stores_a_hashed_password(): void
    {
        $password = 'contoh-sandi-uji';

        $this->artisan('inventaris:buat-petugas')
            ->expectsQuestion('Nama petugas', 'Petugas Uji')
            ->expectsQuestion('Username petugas', 'PETUGAS_UJI')
            ->expectsQuestion('Kata sandi (minimal 8 karakter)', $password)
            ->expectsQuestion('Ulangi kata sandi', $password)
            ->assertSuccessful();

        $officer = User::sole();
        $this->assertSame('Petugas Uji', $officer->name);
        $this->assertSame('petugas_uji', $officer->username);
        $this->assertNull($officer->email);
        $this->assertNotSame($password, $officer->password);
        $this->assertTrue(Hash::check($password, $officer->password));
    }

    public function test_account_creation_rejects_a_duplicate_username(): void
    {
        User::factory()->create(['username' => 'petugas']);

        $this->artisan('inventaris:buat-petugas')
            ->expectsQuestion('Nama petugas', 'Petugas Baru')
            ->expectsQuestion('Username petugas', 'PETUGAS')
            ->expectsQuestion('Kata sandi (minimal 8 karakter)', 'contoh-sandi-uji')
            ->assertExitCode(1);

        $this->assertDatabaseCount('users', 1);
    }
}
