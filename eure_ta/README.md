# EURE

Aplikasi e-commerce berbasis Laravel 11 dengan konsep minimalist monochrome luxury untuk bisnis hijab premium.

## Fitur utama

- Sisi pelanggan:
  - katalog produk
  - detail produk
  - wishlist
  - keranjang
  - checkout
  - pembayaran Midtrans
  - profil pelanggan
  - riwayat pesanan
- Panel admin:
  - dashboard performa penjualan
  - pengelolaan produk, kategori, platform
  - pengelolaan stok
  - pesanan dan status pengiriman
  - transaksi manual
  - export transaksi CSV
- Panel pemilik:
  - dashboard owner
  - monitoring stok
  - laporan bulanan
  - export laporan bulanan CSV

## Struktur autentikasi

- Guard `web` untuk pelanggan
- Guard `admin` untuk admin dan pemilik
- Role:
  - `admin`
  - `pemilik`

## Persyaratan lokal

- PHP 8.2+
- Composer
- Node.js + npm
- SQLite untuk validasi lokal (dapat diubah sesuai environment production)

## Setup awal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
```

## Menjalankan aplikasi

```bash
npm run start
```

Lalu buka:
- http://127.0.0.1:8000

Perintah `npm run start` menyalakan Laravel dan Vite secara bersamaan, sehingga
CSS selalu dimuat dari sumber yang sama selama pengembangan. Hentikan keduanya
dengan `Ctrl+C` pada terminal tersebut.

Jangan menjalankan `php artisan migrate:fresh --seed` setiap kali memulai aplikasi
karena perintah tersebut menghapus seluruh database lalu mengisi ulang data contoh.
Itulah sebabnya jumlah/nama produk dan tampilan katalog dapat terlihat berubah.
Seeder biasa (`php artisan db:seed`) menggunakan `updateOrCreate`, tetapi tetap akan
memperbarui data produk dengan nilai yang ada di seeder.

### QRIS demo

Mode `QRIS_DEMO_MODE=true` menampilkan QRIS contoh di halaman pembayaran.
Setelah tombol konfirmasi demo digunakan, pembayaran ditandai `paid` dan pesanan
menjadi `diproses`, sehingga muncul di dashboard admin. Ini hanya simulasi lokal
dan tidak memverifikasi transaksi bank atau QRIS sungguhan.

## Akun default

Setelah seeder dijalankan, tersedia akun berikut:

- Admin: `admin@eure.id` / `admin123`
- Pemilik: `pemilik@eure.id` / `pemilik123`

## Testing

```bash
php artisan test
```

## Pembayaran Midtrans Sandbox

Checkout memerlukan server key dan client key sandbox yang valid. Ambil keduanya dari dashboard Midtrans mode Sandbox, lalu isi hanya di file `.env` lokal:

```env
MIDTRANS_SERVER_KEY=SB-Mid-server-...
MIDTRANS_CLIENT_KEY=SB-Mid-client-...
MIDTRANS_IS_PRODUCTION=false
```

Jangan gunakan placeholder dari `.env.example`, membagikan key di chat, atau memasukkannya ke source control. Setelah mengubah `.env`, jalankan `php artisan config:clear` lalu mulai ulang `php artisan serve`. Pembayaran Sandbox tidak menarik uang sungguhan.

## Catatan penting

- Validasi lokal menggunakan SQLite agar pengujian dan flow dapat berjalan cepat di lingkungan ini.
- Checkout akan berhenti dengan pesan konfigurasi jika key Midtrans masih berupa placeholder, agar tidak membuat pesanan yang tidak bisa dibayar.
- Status pembayaran yang kembali dari Snap diverifikasi melalui server Midtrans; webhook `/api/midtrans/callback` tetap tersedia untuk deployment dengan URL callback publik.
- Dashboard owner dan laporan menggunakan query yang aman untuk SQLite serta tetap kompatibel dengan lingkungan MySQL pada deployment yang lebih luas.

## License

Proyek ini dibuat untuk kebutuhan pengembangan aplikasi EURE secara lokal dan dapat dikembangkan lebih lanjut sesuai kebutuhan bisnis.
