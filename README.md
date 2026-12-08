# Sistem Informasi Inventaris Barang Kampus / Lab

Aplikasi web untuk mencatat, memantau, dan mengelola data inventaris barang kampus dan laboratorium — mencakup manajemen master barang, kategori, lokasi/ruangan, riwayat mutasi lokasi, transaksi peminjaman multi-barang, pengembalian bertahap, deteksi keterlambatan otomatis, dashboard analitik, manajemen pengguna berbasis role, serta laporan inventaris siap cetak dan ekspor CSV.

---

## Teknologi & Versi

- **PHP**: `8.4.21`
- **Framework**: Laravel `13.45.0`
- **Database**: MySQL `8.0.30` (via Laragon)
- **Frontend**: Laravel Blade, Bootstrap `5.3.9`, Bootstrap Icons `1.13.2`, Chart.js (lokal via Vite)
- **Build Tool**: Vite `7.0.7` & Sass `1.108.2`
- **Pengujian**: PHPUnit `12.5.12` (menggunakan SQLite `:memory:` sesuai `phpunit.xml`)

---

## Persyaratan Instalasi

1. **Laragon** (atau web server lokal dengan **PHP >= 8.3**, **MySQL/MariaDB**, dan **Apache/Nginx**)
2. **Composer** (`>= 2.x`)
3. **Node.js & NPM** (`>= 20.x`)
4. **Git**

Pastikan ekstensi PHP berikut aktif: `pdo_mysql`, `pdo_sqlite` (untuk test), `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, `ctype`, `json`.

---

## Langkah Instalasi & Menjalankan di Laragon

### 1. Clone atau Salin Proyek ke Folder Laragon
Letakkan folder proyek di dalam direktori `C:\laragon\www\`, misalnya:
```bash
git clone <url-repositori-anda> Laravel_pak_Jaka_Projek_Akhir
cd Laravel_pak_Jaka_Projek_Akhir
```

### 2. Membuat Database MySQL
1. Jalankan **Laragon** dan klik **Start All** (pastikan service **MySQL** berjalan pada port `3306`).
2. Buka **HeidiSQL** / **phpMyAdmin** / terminal MySQL, lalu buat database kosong bernama `inventaris_lab`:
   ```sql
   CREATE DATABASE IF NOT EXISTS inventaris_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

### 3. Mengatur `.env` dari `.env.example`
Salin file `.env.example` menjadi `.env`:
```powershell
copy .env.example .env
```
Sesuaikan konfigurasi database pada `.env` (default bawaan Laragon menggunakan `root` tanpa password):
```env
APP_NAME="Inventaris Lab"
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventaris_lab
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Instalasi Dependency
Jalankan perintah berikut untuk menginstal dependency PHP dan frontend:
```bash
composer install
npm install
```

### 5. Generate Application Key, Storage Link, Migration & Seeder
```bash
php artisan key:generate
php artisan storage:link
php artisan migrate:fresh --seed
```
> Seeder bersifat **idempotent** (`updateOrCreate`) sehingga aman dijalankan ulang tanpa membuat duplikasi akun, kategori, lokasi, barang, maupun transaksi demo.

### 6. Build Aset Frontend & Menjalankan Aplikasi
Kompilasi aset Bootstrap 5, Bootstrap Icons, dan Chart.js secara lokal (tanpa CDN):
```bash
npm run build
```
*(Untuk mode pengembangan dengan hot-reload gunakan `npm run dev`.)*

Jalankan server pengembangan Laravel:
```bash
php artisan serve
```
Atau akses langsung melalui virtual host Laragon (contoh: `http://laravel_pak_jaka_projek_akhir.test` atau `http://127.0.0.1:8000`).

---

## Akun Demo Lokal

> **Catatan Keamanan:** Akun di bawah ini **hanya untuk demo dan pengujian lokal**. Segera ubah password atau nonaktifkan akun demo sebelum aplikasi digunakan pada lingkungan produksi.

| Role | Email | Password |
|---|---|---|
| **Admin** | `admin@inventaris.test` | `password` |
| **Laboran** | `laboran@inventaris.test` | `password` |

---

## Daftar Fitur & Hak Akses Role

### Pembagian Role

1. **Admin**:
   - Akses penuh ke seluruh modul operasional dan administrasi.
   - Dapat mengelola **Manajemen Pengguna** (tambah akun Admin/Laboran, ubah data, reset password, aktif/nonaktifkan akun; sistem melindungi Admin aktif terakhir agar tidak dapat dinonaktifkan).
   - Dapat membuat, mengubah, dan mengaktifkan/menonaktifkan **Kategori** serta **Lokasi/Ruangan**.
   - Dapat menandai barang sebagai `Hilang` atau `Dihapuskan` (selama tidak sedang dipinjam).
2. **Laboran**:
   - Fokus pada pengelolaan operasional inventaris harian.
   - Dapat melihat Dashboard, melihat daftar Kategori & Lokasi, menambah/mengubah Data Barang (selain menghapuskan/hilang), mencatat **Mutasi Barang**, membuat **Peminjaman**, memproses **Pengembalian**, dan melihat/mencetak seluruh **Laporan**.
   - **Ditolak (`403 Forbidden`)** apabila mencoba mengakses manajemen pengguna, penulisan kategori/lokasi, maupun aksi penghapusan barang.

### Fitur Utama Aplikasi

- **Autentikasi & Profil**: Login berbasis session Laravel, penolakan akun nonaktif, regenerasi/invalidasi session, proteksi CSRF, serta ubah password mandiri pada halaman Profil.
- **Dashboard Analitik**: Kartu KPI berbasis query database nyata, grafik *Ringkasan Inventaris per Kategori* dan *Komposisi Kondisi Barang* (Chart.js lokal), feed aktivitas terbaru, daftar barang rusak/perawatan, dan tabel peminjaman terlambat.
- **Master Data (Kategori, Lokasi, Barang)**:
  - Kode inventaris otomatis (`INV-YYYY-XXXX`), upload gambar opsional (JPG/PNG maksimal 2 MB) dengan preview, filter & pencarian lengkap, serta pagination server-side.
  - Data historis tidak pernah dihapus permanen (menggunakan penonaktifan kategori/lokasi dan status `Dihapuskan` pada barang).
- **Mutasi Barang**: Perpindahan barang antarlokasi menggunakan `DB::transaction` + locking, kode otomatis (`MUT-YYYY-XXXX`), penolakan mutasi ke lokasi yang sama atau untuk barang yang sedang dipinjam/hilang/dihapuskan.
- **Peminjaman Multi-Barang & Pengembalian Bertahap**:
  - Peminjaman satu atau lebih barang layak pinjam secara atomik (`PJM-YYYY-XXXX`), pencegahan peminjaman ganda, serta status pinjaman dan status `Dipinjam` barang diturunkan langsung dari `loan_items` (`returned_at IS NULL`).
  - Pengembalian dapat dilakukan sekaligus atau bertahap per unit; barang yang kembali dalam kondisi rusak otomatis berubah status operasionalnya menjadi `Dalam Perbaikan`.
  - Status `Terlambat` dihitung otomatis apabila melewati jatuh tempo dan masih terdapat unit yang belum dikembalikan.
- **7 Jenis Laporan Inventaris**:
  - Daftar Inventaris, Barang per Lokasi, Barang per Kategori, Kondisi Barang, Riwayat Mutasi, Peminjaman & Pengembalian, dan Keterlambatan Pengembalian.
  - Mendukung filter relevan, tampilan cetak browser (`@media print` dengan kop & blok tanda tangan), dan ekspor **CSV** (UTF-8 BOM).

---

## Pengujian Otomatis

Seluruh skenario penerimaan kritis (`TC01`–`TC22`) telah diuji menggunakan PHPUnit Feature Tests (`tests/Feature/`):

```bash
php artisan test
```

Cakupan pengujian meliputi:
- `AuthAndRoleTest`: Login Admin/Laboran, penolakan akun nonaktif, proteksi route `403`, dan invalidasi session saat logout (`TC01`–`TC04`, `TC20`).
- `UserManagementTest`: Pembuatan pengguna, validasi email unik, dan proteksi Admin aktif terakhir.
- `MasterDataTest`: CRUD Kategori/Lokasi, pembatasan Laboran, kode otomatis + upload gambar, validasi kondisi rusak vs tersedia, pencarian/filter, penonaktifan kategori/lokasi tanpa merusak riwayat, dan larangan dispose barang pinjaman (`TC05`–`TC08`, `TC21`).
- `TransactionTest`: Mutasi barang valid & penolakan lokasi sama/dipinjam/hilang, peminjaman multi-barang & rollback atomik, pengembalian bertahap/penuh & pembaruan kondisi rusak, serta deteksi keterlambatan otomatis (`TC09`–`TC18`, `TC22`).
- `DashboardAndReportTest`: Akurasi metrik Dashboard berbasis database nyata, konsistensi filter pada seluruh 7 laporan, dan ekspor CSV (`TC19`).

---

## Catatan Penggunaan AI & Package Pihak Ketiga

Sesuai ketentuan tugas akhir mata kuliah Pemrograman Web 2:

1. **Penggunaan Asisten AI**:
   - Pengembangan aplikasi (perancangan struktur database, implementasi MVC Laravel, Service class transaksi, tampilan Blade/Bootstrap 5, dan penyusunan pengujian otomatis) dibantu oleh coding agent berbasis AI sesuai spesifikasi kebutuhan sistem.
2. **Package Pihak Ketiga yang Digunakan**:
   - **PHP/Composer**: `laravel/framework` (`^13.0`), `laravel/tinker` (`^3.0`), `fakerphp/faker`, `laravel/pint`, `phpunit/phpunit`.
   - **NPM/Frontend**: `bootstrap` (`^5.3.9`), `@popperjs/core` (`^2.11.8`), `bootstrap-icons` (`^1.13.2`), `chart.js` (bundling lokal untuk grafik dashboard), `sass`, `vite`, `laravel-vite-plugin`, `axios`.
   - Tidak menggunakan template admin CRUD siap pakai maupun CDN eksternal pada runtime aplikasi.
