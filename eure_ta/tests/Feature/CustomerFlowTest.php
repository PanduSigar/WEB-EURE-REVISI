<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\Platform;
use App\Models\Produk;
use App\Models\Pengguna;
use App\Models\StokPlatform;
use App\Services\MidtransService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'midtrans.server_key' => 'SB-Mid-server-test-key',
            'midtrans.client_key' => 'SB-Mid-client-test-key',
            'midtrans.is_production' => false,
            'qris.demo' => false,
        ]);
        $this->seed(DatabaseSeeder::class);
    }

    public function test_customer_can_browse_store_and_checkout(): void
    {
        $product = Produk::firstOrFail();

        $this->get('/')->assertOk();
        $this->get('/katalog')->assertOk();
        $this->get('/produk/'.$product->id_produk)->assertOk();

        $email = 'customer_'.uniqid().'@example.com';

        $this->post('/daftar', [
            'nama' => 'Customer Test',
            'email' => $email,
            'no_hp' => '+628123456789',
            'alamat' => 'Jl. Contoh No. 3',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs(Pelanggan::where('email', $email)->first(), 'web');

        $this->post('/keranjang/'.$product->id_produk)->assertRedirect('/keranjang');
        $this->get('/keranjang')
            ->assertOk()
            ->assertSeeText($product->nama_produk)
            ->assertSee('data-quantity-step', false)
            ->assertSee('Jumlah tersimpan otomatis')
            ->assertDontSee('>Update<', false);

        $this->get('/checkout')
            ->assertOk()
            ->assertSee('Customer Test')
            ->assertSee('+628123456789');

        $this->mock(MidtransService::class, function ($mock) {
            $mock->shouldReceive('isConfigured')
                ->twice()
                ->andReturn(true);
            $mock->shouldReceive('createSnapToken')
                ->once()
                ->withArgs(function ($order, $customer, $total, $method) {
                    return $order instanceof Pesanan
                        && $customer instanceof Pelanggan
                        && is_numeric($total)
                        && $total > 0
                        && $method === 'QRIS Instant';
                })
                ->andReturn('test-snap-token');
            $mock->shouldReceive('syncPaidStatus')
                ->once()
                ->withArgs(fn ($order) => $order instanceof Pesanan)
                ->andReturnUsing(function (Pesanan $order) {
                    $order->pembayaran()->update([
                        'status_pembayaran' => 'paid',
                        'waktu_pembayaran' => now(),
                    ]);
                    $order->update(['status_pesanan' => 'diproses']);

                    return true;
                });
        });
        config([
            'midtrans.client_key' => 'test-client-key',
            'midtrans.is_production' => false,
        ]);
        $response = $this->post('/checkout', [
            'nama_penerima' => 'Customer Test',
            'no_hp_penerima' => '+628123456789',
            'alamat_pengiriman' => 'Jl. Contoh No. 3',
            'kurir' => 'J&T Express',
            'metode_pembayaran' => 'QRIS Instant',
        ]);

        $response->assertRedirect();
        $paymentUrl = $response->headers->get('Location');
        $this->assertStringContainsString('/pembayaran/', $paymentUrl);

        $this->assertDatabaseHas('pesanan', [
            'id_pelanggan' => auth('web')->id(),
            'id_platform' => Platform::where('nama_platform', 'Website')->value('id_platform'),
        ]);

        $paymentPath = parse_url($paymentUrl, PHP_URL_PATH);
        $paymentPage = $this->get($paymentPath);
        $paymentPage
            ->assertOk()
            ->assertSeeText('Selesaikan pembayaran')
            ->assertSeeText('Bayar dengan Midtrans')
            ->assertSeeText('Ringkasan pesanan')
            ->assertSeeText('QRIS Instant')
            ->assertSeeText('Total pembayaran');

        $this->assertStringContainsString('https://app.sandbox.midtrans.com/snap/snap.js', $paymentPage->getContent());

        $orderCode = Pesanan::where('id_pelanggan', auth('web')->id())->value('kode_pesanan');
        $this->get('/pesanan-saya/'.rawurlencode($orderCode))->assertOk();
        $this->get('/pembayaran/'.rawurlencode($orderCode).'/sukses')
            ->assertOk()
            ->assertSeeText('Pembayaran Berhasil');
    }

    public function test_catalog_can_filter_by_category_name(): void
    {
        $category = Kategori::where('nama_kategori', 'Hijab Paris')->firstOrFail();
        $parisProduct = Produk::where('id_kategori', $category->id_kategori)->firstOrFail();
        $otherProduct = Produk::whereHas('kategori', function ($query) {
            $query->where('nama_kategori', 'Pashmina Viscose');
        })->firstOrFail();

        $this->get('/katalog?kategori_nama='.rawurlencode('Hijab Paris'))
            ->assertOk()
            ->assertSeeText($parisProduct->nama_produk)
            ->assertDontSeeText($otherProduct->nama_produk)
            ->assertSee('<h1 class="catalog-title mt-2">Hijab Paris</h1>', false)
            ->assertDontSeeText('Collection EURE')
            ->assertDontSee('name="q"', false)
            ->assertSee('product-card__details', false)
            ->assertSee('product-card__cart-button', false);
    }

    public function test_demo_qris_payment_marks_order_as_processing_for_admin(): void
    {
        config([
            'qris.demo' => true,
            'midtrans.server_key' => '',
            'midtrans.client_key' => '',
        ]);

        $customer = Pelanggan::firstOrFail();
        $product = Produk::firstOrFail();

        $this->actingAs($customer, 'web');
        $this->post('/keranjang/'.$product->id_produk)->assertRedirect('/keranjang');

        $response = $this->post('/checkout', [
            'nama_penerima' => $customer->nama,
            'no_hp_penerima' => $customer->no_hp,
            'alamat_pengiriman' => $customer->alamat,
            'kurir' => 'J&T Express',
            'metode_pembayaran' => 'QRIS Instant',
        ])->assertRedirect();

        $order = Pesanan::latest('id_pesanan')->firstOrFail();
        $this->get(parse_url($response->headers->get('Location'), PHP_URL_PATH))
            ->assertOk()
            ->assertSeeText('QRIS DEMO')
            ->assertSee('images/qris-eure-demo.png');

        $this->post('/pembayaran/'.rawurlencode($order->kode_pesanan).'/konfirmasi-demo')
            ->assertRedirect('/pembayaran/'.rawurlencode($order->kode_pesanan));

        $this->assertDatabaseHas('pembayaran', [
            'id_pesanan' => $order->id_pesanan,
            'status_pembayaran' => 'paid',
        ]);
        $this->assertDatabaseHas('pesanan', [
            'id_pesanan' => $order->id_pesanan,
            'status_pesanan' => 'diproses',
        ]);

        $this->actingAs(Pengguna::where('role', 'admin')->firstOrFail(), 'admin')
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSeeText($order->kode_pesanan);
    }

    public function test_uploaded_photo_variants_are_seeded_for_all_hijab_categories(): void
    {
        $categoryPrefixes = [
            'Hijab Paris' => 'Paris',
            'Pashmina Viscose' => 'Viscose',
            'Pashmina Instan' => 'Instant',
            'Pashmina Kaos' => 'Kaos',
        ];

        foreach ($categoryPrefixes as $categoryName => $prefix) {
            $category = Kategori::where('nama_kategori', $categoryName)->firstOrFail();
            $variants = Produk::where('id_kategori', $category->id_kategori)
                ->where('nama_produk', 'like', $prefix.' %')
                ->get();
            $charcoal = $variants->firstWhere('nama_produk', $prefix.' Charcoal');

            $this->assertCount(6, $variants);
            $this->assertNotNull($charcoal);
            $this->assertEquals(69000, $charcoal->harga);
            $this->assertSame('images/products/eure-charcoal.jpg', $charcoal->foto);
        }

        $this->assertFileExists(public_path('images/products/eure-charcoal.jpg'));
        $this->assertFileExists(public_path('images/products/eure-burgundy.jpg'));
        $this->assertFileExists(public_path('images/products/eure-brown.jpg'));
        $this->assertFileExists(public_path('images/products/eure-dusty-rose.jpg'));
        $this->assertFileExists(public_path('images/products/eure-camel.jpg'));
        $this->assertFileExists(public_path('images/products/eure-black.jpg'));
    }

    public function test_checkout_shows_insufficient_stock_without_creating_an_order(): void
    {
        $customer = Pelanggan::where('email', 'demo.pelanggan@eure.test')->firstOrFail();
        $product = Produk::firstOrFail();
        $websitePlatformId = Platform::where('nama_platform', 'Website')->value('id_platform');

        StokPlatform::where('id_produk', $product->id_produk)
            ->where('id_platform', $websitePlatformId)
            ->update(['jumlah_stok' => 0]);

        $this->actingAs($customer, 'web')
            ->post('/keranjang/'.$product->id_produk)
            ->assertRedirect('/keranjang');

        $this->from('/checkout')
            ->post('/checkout', [
                'nama_penerima' => 'Pelanggan Demo',
                'no_hp_penerima' => '+628123456789',
                'alamat_pengiriman' => 'Jl. Demo No. 1',
                'kurir' => 'J&T Express',
                'metode_pembayaran' => 'QRIS Instant',
            ])
            ->assertRedirect('/checkout')
            ->assertSessionHasErrors('stock');

        $this->assertDatabaseMissing('pesanan', [
            'id_pelanggan' => $customer->id_pelanggan,
        ]);
    }

    public function test_checkout_stops_before_creating_an_unpayable_order_without_midtrans_keys(): void
    {
        config([
            'midtrans.server_key' => 'SB-Mid-server-XXXXXXXXXXXX',
            'midtrans.client_key' => 'SB-Mid-client-XXXXXXXXXXXX',
        ]);

        $customer = Pelanggan::where('email', 'demo.pelanggan@eure.test')->firstOrFail();
        $product = Produk::firstOrFail();
        $websitePlatformId = Platform::where('nama_platform', 'Website')->value('id_platform');

        $this->actingAs($customer, 'web')
            ->post('/keranjang/'.$product->id_produk)
            ->assertRedirect('/keranjang');

        $this->from('/checkout')
            ->post('/checkout', [
                'nama_penerima' => 'Pelanggan Demo',
                'no_hp_penerima' => '+628123456789',
                'alamat_pengiriman' => 'Jl. Demo No. 1',
                'kurir' => 'J&T Express',
                'metode_pembayaran' => 'QRIS Instant',
            ])
            ->assertRedirect('/checkout')
            ->assertSessionHasErrors('payment');

        $this->assertDatabaseMissing('pesanan', [
            'id_pelanggan' => $customer->id_pelanggan,
        ]);
        $this->assertDatabaseHas('keranjang', [
            'id_pelanggan' => $customer->id_pelanggan,
            'id_produk' => $product->id_produk,
        ]);
        $this->assertSame(
            25,
            (int) StokPlatform::where('id_produk', $product->id_produk)
                ->where('id_platform', $websitePlatformId)
                ->value('jumlah_stok')
        );
    }

    public function test_existing_mock_payment_is_recreated_after_sandbox_keys_are_configured(): void
    {
        $customer = Pelanggan::where('email', 'demo.pelanggan@eure.test')->firstOrFail();
        $websitePlatformId = Platform::where('nama_platform', 'Website')->value('id_platform');
        $order = Pesanan::create([
            'kode_pesanan' => '#EURE-RECOVER',
            'id_pelanggan' => $customer->id_pelanggan,
            'nama_penerima' => $customer->nama,
            'no_hp_penerima' => $customer->no_hp,
            'alamat_pengiriman' => $customer->alamat,
            'id_platform' => $websitePlatformId,
            'tanggal' => now()->toDateString(),
            'total_harga' => 78000,
            'ongkos_kirim' => 10000,
            'kurir' => 'Kurir Lokal Lombok',
            'status_pesanan' => 'menunggu_pembayaran',
        ]);
        Pembayaran::create([
            'id_pesanan' => $order->id_pesanan,
            'metode_pembayaran' => 'QRIS Instant',
            'status_pembayaran' => 'pending',
            'snap_token' => 'mock-snap-token-test',
        ]);

        $this->mock(MidtransService::class, function ($mock) {
            $mock->shouldReceive('isConfigured')->once()->andReturn(true);
            $mock->shouldReceive('createSnapToken')
                ->once()
                ->andReturn('real-test-snap-token');
        });

        $this->actingAs($customer, 'web')
            ->get('/pembayaran/'.rawurlencode($order->kode_pesanan))
            ->assertOk()
            ->assertSeeText('Bayar dengan Midtrans');

        $this->assertDatabaseHas('pembayaran', [
            'id_pesanan' => $order->id_pesanan,
            'snap_token' => 'real-test-snap-token',
        ]);
    }

    public function test_mock_payment_page_explains_that_midtrans_keys_are_required(): void
    {
        config([
            'midtrans.server_key' => 'SB-Mid-server-XXXXXXXXXXXX',
            'midtrans.client_key' => 'SB-Mid-client-XXXXXXXXXXXX',
        ]);

        $customer = Pelanggan::where('email', 'demo.pelanggan@eure.test')->firstOrFail();
        $order = Pesanan::create([
            'kode_pesanan' => '#EURE-NOKEY',
            'id_pelanggan' => $customer->id_pelanggan,
            'nama_penerima' => $customer->nama,
            'no_hp_penerima' => $customer->no_hp,
            'alamat_pengiriman' => $customer->alamat,
            'id_platform' => Platform::where('nama_platform', 'Website')->value('id_platform'),
            'tanggal' => now()->toDateString(),
            'total_harga' => 78000,
            'ongkos_kirim' => 10000,
            'kurir' => 'Kurir Lokal Lombok',
            'status_pesanan' => 'menunggu_pembayaran',
        ]);
        Pembayaran::create([
            'id_pesanan' => $order->id_pesanan,
            'metode_pembayaran' => 'QRIS Instant',
            'status_pembayaran' => 'pending',
            'snap_token' => 'mock-snap-token-test',
        ]);

        $this->actingAs($customer, 'web')
            ->get('/pembayaran/'.rawurlencode($order->kode_pesanan))
            ->assertOk()
            ->assertSeeText('Pembayaran online belum dikonfigurasi.')
            ->assertDontSeeText('Bayar dengan Midtrans');
    }

    public function test_homepage_shows_wishlist_in_the_header_and_orders_collections(): void
    {
        $content = $this->get('/')
            ->assertOk()
            ->getContent();

        $wishlistLink = strpos($content, 'href="/wishlist"');
        $mainContent = strpos($content, '<main');
        $newArrivals = strpos($content, 'id="new-arrivals"');
        $allProducts = strpos($content, 'id="all-products"');
        $bestSellers = strpos($content, 'id="best-sellers"');
        $shopCategories = strpos($content, 'id="shop-categories"');

        $this->assertNotFalse($wishlistLink);
        $this->assertNotFalse($mainContent);
        $this->assertNotFalse($newArrivals);
        $this->assertNotFalse($allProducts);
        $this->assertNotFalse($bestSellers);
        $this->assertTrue($wishlistLink < $mainContent);
        $this->assertTrue($newArrivals < $allProducts);
        $this->assertTrue($newArrivals < $shopCategories);
        $this->assertTrue($shopCategories < $bestSellers);
        $this->assertTrue($bestSellers < $allProducts);
        $this->assertStringContainsString('ALL PRODUCTS', $content);
        $this->assertStringNotContainsString('id="hijab-paris"', $content);
        $this->assertStringNotContainsString('Keanggunan sederhana untuk esensi harianmu.', $content);
        $this->assertStringNotContainsString('Pilihan EURE', $content);
        $this->assertStringNotContainsString('featured-title', $content);
        $this->assertStringContainsString('SHOP BY CATEGORIES', $content);
        $this->assertStringContainsString('BEST SELLERS', $content);
        $this->assertStringContainsString('best-sellers__track', $content);
        $this->assertStringContainsString('product-card__details--editorial', $content);
        $this->assertStringContainsString('product-card__editorial-cart', $content);
        $this->assertStringContainsString('product-card__wishlist-button', $content);
    }

    public function test_customer_can_receive_a_shipped_order(): void
    {
        $customer = Pelanggan::where('email', 'demo.pelanggan@eure.test')->firstOrFail();
        $order = Pesanan::create([
            'kode_pesanan' => '#EURE-RECEIVE',
            'id_pelanggan' => $customer->id_pelanggan,
            'nama_penerima' => $customer->nama,
            'no_hp_penerima' => $customer->no_hp,
            'alamat_pengiriman' => $customer->alamat,
            'id_platform' => Platform::where('nama_platform', 'Website')->value('id_platform'),
            'tanggal' => now()->toDateString(),
            'total_harga' => 78000,
            'ongkos_kirim' => 10000,
            'kurir' => 'J&T Express',
            'status_pesanan' => 'dikirim',
        ]);

        $this->actingAs($customer, 'web')
            ->get('/pesanan-saya')
            ->assertOk()
            ->assertSeeText('Terima Pesanan');

        $this->actingAs($customer, 'web')
            ->post('/pesanan-saya/'.rawurlencode($order->kode_pesanan).'/terima')
            ->assertRedirect();

        $this->assertDatabaseHas('pesanan', [
            'id_pesanan' => $order->id_pesanan,
            'status_pesanan' => 'selesai',
        ]);
    }
}
