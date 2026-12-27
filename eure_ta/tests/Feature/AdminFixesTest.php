<?php

namespace Tests\Feature;

use App\Models\Pelanggan;
use App\Models\Pengguna;
use App\Models\Platform;
use App\Models\Produk;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminFixesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_manual_transaction_saves_phone_to_required_recipient_column(): void
    {
        $this->actingAs(Pengguna::where('role', 'admin')->firstOrFail(), 'admin');
        $platform = Platform::where('nama_platform', 'Shopee')->firstOrFail();
        $product = Produk::firstOrFail();

        $this->post('/admin/catat-transaksi', [
            'id_platform' => $platform->id_platform,
            'nama_penerima' => 'Alya Wardhani',
            'no_hp' => '08123456789',
            'alamat_pengiriman' => 'Jl. Mawar',
            'metode_pembayaran' => 'Transfer BCA',
            'items' => [[
                'id_produk' => $product->id_produk,
                'jumlah' => 1,
                'harga' => $product->harga,
            ]],
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('pesanan', [
            'nama_penerima' => 'Alya Wardhani',
            'no_hp_penerima' => '+62 8123456789',
            'tanggal' => now()->toDateString(),
        ]);
        $this->assertDatabaseHas('pembayaran', [
            'metode_pembayaran' => 'Transfer BCA',
            'status_pembayaran' => 'paid',
        ]);
    }

    public function test_customer_status_toggle_uses_patch_status_route(): void
    {
        $this->actingAs(Pengguna::where('role', 'admin')->firstOrFail(), 'admin');
        $customer = Pelanggan::firstOrFail();

        $this->patch("/admin/pelanggan/{$customer->id_pelanggan}/status")
            ->assertSessionHas('success');

        $this->assertDatabaseHas('pelanggan', [
            'id_pelanggan' => $customer->id_pelanggan,
            'status' => 'nonaktif',
        ]);
    }

    public function test_inactive_customer_badge_uses_a_soft_tint_and_active_stays_green(): void
    {
        $this->actingAs(Pengguna::where('role', 'admin')->firstOrFail(), 'admin');

        $this->get('/admin/pelanggan')
            ->assertOk()
            ->assertSee('background: color-mix(in srgb, var(--eure-channel-shopee) 10%, var(--eure-surface));', false)
            ->assertSee('color: var(--eure-channel-wa);', false);
    }

    public function test_instagram_platform_renders_a_resolved_icon(): void
    {
        $this->actingAs(Pengguna::where('role', 'admin')->firstOrFail(), 'admin');
        Platform::create(['nama_platform' => 'Instagram']);

        $this->get('/admin/platform')
            ->assertOk()
            ->assertSee('Instagram')
            ->assertSee('r="4"', false);
    }

    public function test_product_photo_url_supports_storage_and_public_paths_with_fallback(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('produk/paris-black.jpg', 'image');

        $storedPhoto = new Produk(['foto' => 'produk/paris-black.jpg']);
        $publicPhoto = new Produk(['foto' => 'images/products/eure-charcoal.jpg']);
        $missingPhoto = new Produk(['foto' => 'produk/missing.jpg']);

        $this->assertSame(asset('storage/produk/paris-black.jpg'), $storedPhoto->foto_url);
        $this->assertSame(asset('images/products/eure-charcoal.jpg'), $publicPhoto->foto_url);
        $this->assertSame(asset('images/products/eure-brown.jpg'), $missingPhoto->foto_url);
    }

    public function test_logging_out_of_one_guard_preserves_the_other_guard(): void
    {
        $admin = Pengguna::where('role', 'admin')->firstOrFail();
        $customer = Pelanggan::firstOrFail();
        Auth::guard('admin')->login($admin);
        Auth::guard('web')->login($customer);

        $this->post('/admin/keluar')->assertRedirect('/admin/masuk');

        $this->assertGuest('admin');
        $this->assertAuthenticatedAs($customer, 'web');
    }
}
