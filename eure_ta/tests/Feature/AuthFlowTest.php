<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use App\Models\Pengguna;
use Database\Seeders\PelangganSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_register_and_login(): void
    {
        $email = 'customer_'.uniqid().'@example.com';

        $this->post('/daftar', [
            'nama' => 'Aisyah Putri',
            'email' => $email,
            'no_hp' => '+628123456789',
            'alamat' => 'Jl. Mawar No. 10',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs(Pelanggan::where('email', $email)->first(), 'web');

        $this->get('/masuk')->assertRedirect('/');
        $this->get('/daftar')->assertRedirect('/');

        $this->post('/keluar')->assertRedirect('/');
        $this->assertGuest('web');

        $this->post('/masuk', [
            'email' => $email,
            'password' => 'Password123',
        ])->assertRedirect('/');

        $this->assertAuthenticated('web');
    }

    public function test_demo_customer_can_login(): void
    {
        $this->seed(PelangganSeeder::class);

        $this->post('/masuk', [
            'email' => 'demo.pelanggan@eure.test',
            'password' => 'pelanggan123',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs(
            Pelanggan::where('email', 'demo.pelanggan@eure.test')->first(),
            'web'
        );
    }

    public function test_admin_can_login_and_see_dashboard(): void
    {
        Pengguna::create([
            'nama' => 'Admin EURE',
            'email' => 'admin@eure.id',
            'username' => 'admin',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        $this->post('/admin/masuk', [
            'email' => 'admin@eure.id',
            'password' => 'admin123',
        ])->assertRedirect('/admin/dashboard');

        $this->get('/admin/masuk')->assertRedirect('/admin/dashboard');
        $this->get('/pemilik/masuk')
            ->assertOk()
            ->assertViewIs('owner.login');
        $this->get('/pemilik/dashboard')->assertRedirect('/pemilik/masuk');

        $this->assertAuthenticatedAs(Pengguna::where('email', 'admin@eure.id')->first(), 'admin');
    }

    public function test_guests_are_redirected_to_the_matching_admin_login_page(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/masuk');
        $this->get('/pemilik/dashboard')->assertRedirect('/pemilik/masuk');
    }

    public function test_admin_credentials_cannot_log_in_through_the_owner_portal(): void
    {
        Pengguna::create([
            'nama' => 'Admin EURE',
            'email' => 'admin@eure.id',
            'username' => 'admin',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        $this->from('/pemilik/masuk')
            ->post('/pemilik/masuk', [
                'email' => 'admin',
                'password' => 'admin123',
            ])
            ->assertRedirect('/pemilik/masuk')
            ->assertSessionHasErrors('email');

        $this->assertGuest('admin');
    }

    public function test_owner_can_switch_from_an_active_admin_session(): void
    {
        Pengguna::create([
            'nama' => 'Admin EURE',
            'email' => 'admin@eure.id',
            'username' => 'admin',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);
        Pengguna::create([
            'nama' => 'Pemilik EURE',
            'email' => 'pemilik@eure.id',
            'username' => 'pemilik',
            'password' => bcrypt('pemilik123'),
            'role' => 'pemilik',
        ]);

        $this->post('/admin/masuk', [
            'email' => 'admin',
            'password' => 'admin123',
        ])->assertRedirect('/admin/dashboard');

        $this->post('/pemilik/masuk', [
            'email' => 'pemilik',
            'password' => 'pemilik123',
        ])->assertRedirect('/pemilik/dashboard');

        $this->assertAuthenticatedAs(Pengguna::where('username', 'pemilik')->first(), 'admin');
        $this->get('/pemilik/dashboard')->assertOk();
    }
}
