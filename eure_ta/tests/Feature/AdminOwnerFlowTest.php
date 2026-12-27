<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Platform;
use App\Models\Produk;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOwnerFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_can_manage_store_sections(): void
    {
        $this->post('/admin/masuk', [
            'email' => 'admin@eure.id',
            'password' => 'admin123',
        ])->assertRedirect('/admin/dashboard');

        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertSeeText('Ringkasan Pesanan Hari Ini')
            ->assertSeeText('Ringkasan Stok Platform')
            ->assertSeeText('Transaksi Terbaru')
            ->assertSeeText('Semua Platform');
        $this->get('/admin/stok')->assertOk();
        $this->get('/admin/produk')->assertOk();
        $this->get('/admin/export/transaksi')->assertDownload('transaksi-eure.csv');

        $this->post('/admin/kategori', [
            'nama_kategori' => 'Hijab Premium Baru',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('kategori', [
            'nama_kategori' => 'Hijab Premium Baru',
        ]);

        $this->post('/admin/produk', [
            'id_kategori' => Kategori::first()->id_kategori,
            'nama_produk' => 'Produk Uji Admin',
            'harga' => 199000,
            'deskripsi' => 'Produk test admin',
            'is_active' => true,
            'is_new_arrival' => true,
            'is_best_seller' => false,
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('produk', [
            'nama_produk' => 'Produk Uji Admin',
        ]);
    }

    public function test_owner_can_access_owner_dashboard_and_reports(): void
    {
        Pengguna::updateOrCreate(
            ['email' => 'pemilik@eure.id'],
            [
                'nama' => 'Pemilik EURE',
                'username' => 'pemilik',
                'password' => bcrypt('pemilik123'),
                'role' => 'pemilik',
            ]
        );
        Pesanan::create([
            'kode_pesanan' => 'OWN-TEST-1',
            'nama_penerima' => 'Pelanggan Uji',
            'no_hp_penerima' => '+628123456789',
            'alamat_pengiriman' => 'Jl. Uji',
            'id_platform' => Platform::where('nama_platform', 'Shopee')->value('id_platform'),
            'tanggal' => today()->toDateString(),
            'total_harga' => 123000,
            'status_pesanan' => 'diproses',
        ]);

        $this->get('/admin/masuk')->assertViewIs('admin.login');
        $this->get('/pemilik/masuk')->assertViewIs('owner.login');

        $this->post('/pemilik/masuk', [
            'email' => 'pemilik',
            'password' => 'pemilik123',
        ])->assertRedirect('/pemilik/dashboard');

        $this->get('/pemilik/dashboard')->assertOk();
        $this->get('/pemilik/monitoring-stok')->assertOk();
        $this->get('/pemilik/laporan/bulanan?bulan='.today()->format('Y-m'))
            ->assertOk()
            ->assertSeeText('Rata-rata Omzet Bulanan')
            ->assertSeeText('Komparasi Pemasukan Per Bulan')
            ->assertSeeText('Rekapan Laporan Bulanan')
            ->assertSeeText('Rp 123.000')
            ->assertSeeText('Pelanggan Uji');
        $this->get('/pemilik/export/harian')->assertDownload('laporan-harian-'.today()->toDateString().'.csv');
        $this->get('/pemilik/export/stok')->assertDownload('monitoring-stok.csv');
        $this->get('/pemilik/export/bulanan')->assertDownload('laporan-bulanan.csv');

        $this->post('/pemilik/keluar')->assertRedirect('/pemilik/masuk');
        $this->assertGuest('admin');
    }
}
