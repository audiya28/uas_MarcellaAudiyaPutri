# Aplikasi Rekam Medis Pasien — UAS Rekayasa Web

Aplikasi web lengkap berbasis **Laravel 12** (PHP 8.3+) dan **Bootstrap 5** untuk pengelolaan **Data Rekam Medis Pasien** (Kategori NIM berakhiran **3**).

- **Nama Project:** `crud_uas_251011701043`
- **Nama Database MySQL:** `db_uas_251011701043`
- **Mata Kuliah:** Rekayasa Web — Program Studi Sistem Informasi S-1, Universitas Pamulang

---

## Fitur Utama

### 1. Halaman Publik (Tanpa Login)
- **Beranda (`/`):** halaman utama portal informasi dengan Hero Section dan kartu navigasi menu layanan (tanpa menampilkan tombol login admin di antarmuka publik).
- **Data Rekam Medis (`/data-rekam-medis`):** halaman tersendiri untuk pencarian kata kunci + filter dokter, daftar rekam medis dalam bentuk card grid responsif, pagination, dan modal detail cepat.
- **Statistik (`/statistik`):** halaman tersendiri yang menampilkan ringkasan statistik pasien (Total Pasien, Kunjungan Bulan Ini, Kunjungan Hari Ini, Dokter Praktik), distribusi kunjungan per dokter, rekap kunjungan bulanan, serta 5 kunjungan terbaru.

### 2. Autentikasi Custom (Username & Password)
- Akses halaman login admin secara langsung melalui URL `/login`.
- Login manual menggunakan `Auth::attempt` pada kolom **`username`** (bukan email).
- Middleware `auth` melindungi seluruh route `/dashboard` dan `/rekam-medis`.
- Pengguna yang belum login otomatis diarahkan ke `/login`.

### 3. Backend Admin Panel
- **Dashboard (`/dashboard`):** ringkasan statistik pasien, kunjungan terbaru, dokter dengan kunjungan terbanyak, serta akses cepat CRUD & Export PDF.
- **Data Rekam Medis (`/rekam-medis`):**
  - Tabel interaktif menggunakan **DataTables** (search, sort, pagination).
  - Kolom: `No`, `ID Pasien`, `Gambar`, `Nama Pasien`, `Diagnosa`, `Dokter`, `Tanggal Kunjungan`, `Aksi` (`Detail`, `Edit`, `Hapus`).
  - Konfirmasi **SweetAlert2** sebelum menghapus data.
  - Upload gambar pasien ke `storage/app/public/rekam_medis` dengan **preview gambar sebelum upload**; gambar lama otomatis dihapus saat update maupun hapus data.
  - Validasi input lengkap dengan pesan error **Bahasa Indonesia** di bawah masing-masing field.
- **Export Laporan PDF (`/rekam-medis/export-pdf`):** menggunakan `barryvdh/laravel-dompdf` berisi kop laporan, judul, tabel seluruh data rekam medis beserta foto pasien, dan tanggal cetak.

---

## Akun Login Default

| Field    | Nilai      |
|----------|------------|
| Username | `admin`    |
| Password | `admin123` |

---

## Langkah Instalasi Lokal (Laragon / XAMPP)

1. **Pastikan persyaratan sistem terpenuhi:**
   - PHP `>= 8.3` (ekstensi `pdo_mysql`, `gd`, `mbstring`, `fileinfo` aktif)
   - Composer
   - MySQL / MariaDB (Laragon atau XAMPP)

2. **Masuk ke folder project & install dependensi:**
   ```bash
   cd crud_uas_251011701043
   composer install
   ```

3. **Salin file `.env.example` menjadi `.env` (jika belum ada):**
   ```bash
   cp .env.example .env
   ```
   Pastikan konfigurasi database pada `.env` sesuai dengan MySQL lokal Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_uas_251011701043
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Buat database MySQL** bernama `db_uas_251011701043` melalui phpMyAdmin, HeidiSQL, atau terminal MySQL:
   ```sql
   CREATE DATABASE IF NOT EXISTS db_uas_251011701043 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

5. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

6. **Jalankan Migration dan Seeder:**
   ```bash
   php artisan migrate --seed
   ```
   Perintah ini akan membuat tabel `users`, `sessions`, `rekam_medis`, akun admin default (`admin` / `admin123`), serta 12 data dummy rekam medis pasien (tanpa foto dummy).

7. **Buat Symlink Storage Publik:**
   ```bash
   php artisan storage:link
   ```

8. **Jalankan Server Lokal:**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses:
   - Halaman Publik: `http://127.0.0.1:8000`
   - Halaman Login Admin: `http://127.0.0.1:8000/login`
