<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ManualTransactionController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PlatformController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Customer\ProductController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Customer\WishlistController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\ReportController;
use App\Http\Controllers\Owner\StockMonitorController;
use Illuminate\Support\Facades\Route;


Route::prefix('owner')->name('owner.')->middleware(['auth'])->group(function () {
    // Route dashboard pemilik
    Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('dashboard');

    // Route laporan bulanan yang kurang
    Route::get('/laporan/bulanan', [ReportController::class, 'monthly'])->name('laporan.bulanan');
});
// Halaman Publik & Autentikasi Pelanggan
Route::get('/', [HomeController::class, 'index']);
Route::get('/katalog', [ProductController::class, 'index']);
Route::get('/produk/{id}', [ProductController::class, 'show']);

Route::get('/daftar', [CustomerAuthController::class, 'register'])->name('customer.register');
Route::post('/daftar', [CustomerAuthController::class, 'store'])->name('customer.register.store');
Route::get('/masuk', [CustomerAuthController::class, 'login'])->name('customer.login');
Route::post('/masuk', [CustomerAuthController::class, 'login'])->name('customer.login.store');
Route::get('/lupa-kata-sandi', [CustomerAuthController::class, 'forgotPassword'])->name('customer.password.forgot');
Route::post('/lupa-kata-sandi', [CustomerAuthController::class, 'resetPassword'])->middleware('throttle:5,1')->name('customer.password.reset');
Route::post('/keluar', [CustomerAuthController::class, 'logout'])->name('customer.logout');

// Halaman Pelanggan Terautentikasi
Route::middleware(['auth:web', 'is.customer'])->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index']);
    Route::post('/wishlist/{id}', [WishlistController::class, 'toggle']);
    Route::delete('/wishlist', [WishlistController::class, 'clear']);

    Route::get('/keranjang', [CartController::class, 'index']);
    Route::post('/keranjang/{id}', [CartController::class, 'add']);
    Route::patch('/keranjang', [CartController::class, 'update']);
    Route::delete('/keranjang/{id}', [CartController::class, 'remove']);

    Route::get('/checkout', [CheckoutController::class, 'index']);
    Route::post('/checkout', [CheckoutController::class, 'process']);

    Route::get('/pembayaran/{kode}', [OrderController::class, 'paymentPage']);
    Route::post('/pembayaran/{kode}/konfirmasi-demo', [OrderController::class, 'confirmDemoQris']);
    Route::get('/pembayaran/{kode}/sukses', [OrderController::class, 'paymentSuccess']);

    Route::get('/profil', [ProfileController::class, 'index']);
    Route::put('/profil', [ProfileController::class, 'update']);
    Route::get('/profil/keamanan', [ProfileController::class, 'security'])->name('customer.profile.security');
    Route::put('/profil/keamanan', [ProfileController::class, 'updatePassword'])->name('customer.profile.password');

    Route::get('/pesanan-saya', [OrderController::class, 'index']);
    Route::get('/pesanan-saya/{kode}', [OrderController::class, 'show']);
    Route::post('/pesanan-saya/{kode}/terima', [OrderController::class, 'receive']);
    Route::post('/pesanan-saya/{kode}/batal', [OrderController::class, 'cancel']);
});

// Panel Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/masuk', [AdminAuthController::class, 'login'])->name('login');
    Route::post('/masuk', [AdminAuthController::class, 'login'])->name('login.store');
    Route::post('/keluar', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth:admin', 'is.admin'])->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::patch('/pesanan/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
        Route::patch('/pesanan/{id}/resi', [AdminOrderController::class, 'updateResi'])->name('orders.resi');

        Route::get('/catat-transaksi', [ManualTransactionController::class, 'index']);
        Route::post('/catat-transaksi', [ManualTransactionController::class, 'store']);

        // Stok Multichannel
        Route::get('/stok', [StockController::class, 'index']);
        Route::post('/stok', [StockController::class, 'update']);

        // Produk
        Route::get('/produk', [AdminProductController::class, 'index']);
        Route::post('/produk', [AdminProductController::class, 'store']);
        Route::put('/produk/{id}', [AdminProductController::class, 'update']);
        Route::delete('/produk/{id}', [AdminProductController::class, 'destroy']);

        // Kategori
        Route::get('/kategori', [CategoryController::class, 'index']);
        Route::post('/kategori', [CategoryController::class, 'store']);
        Route::put('/kategori/{id}', [CategoryController::class, 'update']);
        Route::delete('/kategori/{id}', [CategoryController::class, 'destroy']);

        // Platform
        Route::get('/platform', [PlatformController::class, 'index']);
        Route::post('/platform', [PlatformController::class, 'store']);
        Route::put('/platform/{id}', [PlatformController::class, 'update']);
        Route::delete('/platform/{id}', [PlatformController::class, 'destroy']);

        // Pelanggan
        Route::get('/pelanggan', [CustomerController::class, 'index']);
        Route::patch('/pelanggan/{id}/status', [CustomerController::class, 'toggle'])->name('pelanggan.status');

        Route::get('/export/transaksi', [AdminOrderController::class, 'exportTransactions'])->name('orders.export');
    });
});

// Panel Pemilik (Owner)
Route::prefix('pemilik')->name('owner.')->group(function () {
    Route::get('/masuk', [AdminAuthController::class, 'login'])->name('login');
    Route::post('/masuk', [AdminAuthController::class, 'login'])->name('login.store');
    Route::post('/keluar', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth:admin', 'is.owner'])->group(function () {
        Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/export/harian', [OwnerDashboardController::class, 'exportDaily'])->name('reports.daily-export');
        Route::get('/laporan/bulanan', [ReportController::class, 'monthly'])->name('reports.monthly');
        Route::get('/laporan/bulanan/{bulan}/{tahun}', [ReportController::class, 'detail'])->name('reports.detail');
        Route::get('/laporan/bulanan/{bulan}/{tahun}/cetak', [ReportController::class, 'print'])->name('reports.print');
        Route::get('/monitoring-stok', [StockMonitorController::class, 'index'])->name('stock-monitor');
        Route::get('/export/stok', [StockMonitorController::class, 'export'])->name('stock-monitor.export');
        Route::get('/export/bulanan', [ReportController::class, 'exportMonthly'])->name('reports.export');
    });
});