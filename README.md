# POS Laravel 11

POS Laravel 11 adalah aplikasi Point of Sale berbasis web untuk membantu pengelolaan transaksi penjualan, stok barang, pembelian, supplier, produk, kategori, laporan, dan aktivitas pengguna. Aplikasi ini dibangun menggunakan Laravel 11 dengan sistem autentikasi dan pembagian hak akses berdasarkan role.

Project ini cocok digunakan sebagai sistem kasir toko, minimarket, gudang kecil, atau sebagai bahan pembelajaran pengembangan aplikasi POS dengan Laravel.

## Fitur Utama

### Autentikasi dan Role

- Login pengguna menggunakan username dan password.
- Redirect dashboard otomatis sesuai role pengguna.
- Hak akses dibedakan berdasarkan role:
  - Super Admin
  - Owner
  - Kasir
  - Staff Gudang

### Super Admin

Super Admin memiliki akses paling lengkap untuk mengelola seluruh data dan operasional sistem.

- Dashboard Super Admin.
- Manajemen user.
- Manajemen produk.
- Manajemen kategori produk.
- Manajemen supplier.
- Manajemen inventory atau stok barang.
- Input stok barang.
- Manajemen pembelian barang.
- Transaksi POS atau kasir.
- Scan barcode produk.
- Pencarian produk secara live.
- Checkout transaksi.
- Cetak atau lihat receipt transaksi.
- Laporan penjualan.
- Analytics dashboard.
- Pengaturan toko.
- Activity log untuk mencatat aktivitas penting di sistem.
- Import produk.
- Export produk.
- Export produk ke Excel.

### Kasir

Role Kasir difokuskan untuk proses transaksi penjualan.

- Dashboard Kasir.
- Halaman POS.
- Pencarian produk.
- Scan barcode produk.
- Checkout transaksi.
- Riwayat transaksi kasir.
- Filter riwayat transaksi berdasarkan invoice dan tanggal.
- Lihat receipt transaksi.

### Staff Gudang

Role Staff Gudang digunakan untuk kebutuhan pengelolaan stok dan pembelian barang.

- Dashboard Staff Gudang.
- Melihat data inventory.
- Input stok barang.
- Manajemen pembelian.
- Manajemen supplier.

### Owner

Role Owner digunakan untuk memantau performa toko dan laporan penjualan.

- Dashboard Owner.
- Laporan penjualan.
- Laporan harian.
- Laporan bulanan.
- Filter laporan berdasarkan tanggal.
- Statistik transaksi.
- Melihat inventory.
- Input stok barang.

## Fitur Sales Reports Owner

Menu Sales Reports pada role Owner berisi ringkasan performa penjualan berdasarkan periode tertentu.

- Total penjualan pada periode yang dipilih.
- Jumlah transaksi pada periode yang dipilih.
- Rata-rata nilai transaksi.
- Transaksi tertinggi.
- Ringkasan penjualan hari ini.
- Ringkasan penjualan bulan ini.
- Tabel laporan harian.
- Tabel laporan bulanan.
- Produk terlaris berdasarkan jumlah terjual.
- Daftar transaksi terbaru.
- Filter tanggal awal dan tanggal akhir.

## Modul Data

Aplikasi ini memiliki beberapa data utama:

- Users: data akun pengguna dan role.
- Categories: kategori produk.
- Suppliers: data supplier.
- Products: data produk, barcode, harga, stok, dan status produk.
- Stock Histories: riwayat perubahan stok.
- Purchases: data pembelian barang.
- Purchase Details: detail item pembelian.
- Sales: data transaksi penjualan.
- Sale Details: detail item penjualan.
- Settings: pengaturan toko dan pajak.
- Activity Logs: catatan aktivitas pengguna.

## Teknologi yang Digunakan

- PHP 8.2 atau lebih baru.
- Laravel 11.
- Laravel Breeze.
- MySQL atau database lain yang didukung Laravel.
- Blade Template.
- Tailwind CSS.
- Alpine.js.
- Vite.

## Persyaratan Sistem

Pastikan perangkat sudah memiliki:

- PHP minimal versi 8.2.
- Composer.
- Node.js dan npm.
- MySQL atau MariaDB.
- Web server lokal seperti Laragon, XAMPP, Laravel Herd, atau Laravel Sail.

## Instalasi

Clone repository:

```bash
git clone https://github.com/username/nama-repository.git
cd nama-repository
```

Install dependency Laravel:

```bash
composer install
```

Install dependency frontend:

```bash
npm install
```

Salin file environment:

```bash
cp .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

Atur konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_laravel_11
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migration dan seeder:

```bash
php artisan migrate --seed
```

Jalankan server Laravel:

```bash
php artisan serve
```

Jalankan Vite:

```bash
npm run dev
```

Buka aplikasi di browser:

```text
http://127.0.0.1:8000
```

## Akun Default

Seeder menyediakan akun Super Admin:

```text
Username: superadmin
Password: password
Role: super_admin
```

User dengan role lain dapat dibuat melalui menu manajemen user oleh Super Admin.

## Alur Penggunaan Singkat

1. Login menggunakan akun Super Admin.
2. Buat kategori produk.
3. Tambahkan supplier.
4. Tambahkan produk beserta barcode, harga, stok, dan status.
5. Input pembelian atau penambahan stok jika diperlukan.
6. Gunakan menu POS untuk melakukan transaksi penjualan.
7. Cetak atau lihat receipt transaksi.
8. Pantau laporan penjualan melalui menu reports atau role Owner.
9. Gunakan activity log untuk melihat riwayat aktivitas sistem.

## Hak Akses Route

Route utama dipisahkan berdasarkan role:

- `/super-admin/*` untuk Super Admin.
- `/kasir/*` untuk Kasir.
- `/staff-gudang/*` untuk Staff Gudang.
- `/owner/*` untuk Owner.

Setiap route dilindungi middleware autentikasi dan role, sehingga pengguna hanya dapat mengakses menu sesuai hak aksesnya.

## Struktur Folder Penting

```text
app/Http/Controllers
app/Models
database/migrations
database/seeders
resources/views
routes
```

Beberapa file route utama:

```text
routes/web.php
routes/auth.php
routes/superadmin.php
routes/kasir.php
routes/staffgudang.php
routes/owner.php
```

## Catatan Pengembangan

- Gunakan `php artisan migrate:fresh --seed` jika ingin reset database saat pengembangan.
- Jalankan `npm run build` sebelum deployment agar asset frontend siap digunakan di production.
- Pastikan konfigurasi `.env` production sudah disesuaikan, terutama `APP_ENV`, `APP_DEBUG`, database, dan URL aplikasi.

## Lisensi

Project ini dapat digunakan untuk kebutuhan pembelajaran dan pengembangan sistem POS berbasis Laravel.
