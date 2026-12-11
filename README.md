# Sistem Inventaris Sekolah

Aplikasi web inventaris sekolah berbasis **Laravel 11**, **Blade**, **Bootstrap 5**, dan **MySQL**. Aplikasi memiliki dua peran pengguna, yaitu **Admin** dan **User**, dengan antarmuka berbahasa Indonesia.

## Fitur

- Login, registrasi, dan logout (akun baru otomatis berperan **User**).
- Dashboard berbeda untuk Admin dan User.
- CRUD Kategori (Admin) dengan validasi kategori yang masih memiliki barang.
- CRUD Barang (Admin) dan daftar barang untuk User.
- Peminjaman barang: Admin dapat menambahkan peminjaman untuk user mana pun; User dapat mengajukan peminjaman dari halaman Barang.
- Pengembalian barang (Admin) dengan pencatatan tanggal, kondisi, dan catatan.
- Status peminjaman: `dipinjam`, `dikembalikan`, dan `terlambat` yang diperbarui otomatis saat halaman peminjaman atau dashboard dibuka.
- Manajemen User (Admin) dengan akun Admin yang tidak dapat dihapus.
- Activity Log untuk mencatat aktivitas masuk, keluar, tambah, ubah, hapus, pinjam, dan kembalikan.
- Pencarian, filter, pengurutan kolom, dan pilihan tampilan 10/25/50/Semua data pada setiap tabel.
- Sidebar yang dapat dilipat, notifikasi toast, dialog konfirmasi hapus/logout, breadcrumb, dan tata letak responsif.

## Kebutuhan

- PHP 8.2 atau lebih baru
- Composer
- MySQL 8.x (basis data `inventaris_sekolah`)
- Node.js dan NPM (opsional, hanya untuk aset bawaan Laravel)

## Langkah Instalasi

1. Unduh proyek lalu masuk ke direktorinya

    ```bash
    git clone https://github.com/Musyaffa-Ramdhan/sistem-inventaris-sekolah.git
    cd sistem-inventaris-sekolah
    ```

2. Pasang dependensi PHP dan salin berkas lingkungan.

    ```bash
    composer install
    copy .env.example .env
    php artisan key:generate
    ```

    Di Linux/macOS gunakan `cp .env.example .env`.

3. Sesuaikan koneksi basis data pada `.env`.

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=inventaris_sekolah
    DB_USERNAME=root
    DB_PASSWORD=
    ```

4. Buat basis data (jika belum ada), lalu jalankan migrasi dan seeder.

    ```sql
    CREATE DATABASE inventaris_sekolah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    ```

    ```bash
    php artisan migrate:fresh --seed
    ```

5. Opsional, jika ingin membangun aset bawaan Laravel melalui Vite. Aset antarmuka utama sudah tersedia di `public/css` dan `public/js`, jadi langkah ini tidak wajib.

    ```bash
    npm install
    npm run build
    ```

6. Jalankan server aplikasi.

    ```bash
    php artisan serve
    ```

7. Buka `http://127.0.0.1:8000` di peramban.

## Akun Demo

Semua akun menggunakan kata sandi **`password`**.

| Peran | Email                | Kata Sandi |
| ----- | -------------------- | ---------- |
| Admin | `admin@sekolah.test` | `password` |
| User  | `maya@sekolah.test`  | `password` |
| User  | `ratih@sekolah.test` | `password` |

## Data Awal

Seeder menyediakan 4 kategori, 10 barang, 6 peminjaman (3 dikembalikan, 2 dipinjam, 1 terlambat), 3 catatan pengembalian, dan beberapa activity log. Stok barang pada data awal sudah memperhitungkan peminjaman aktif.

## Struktur Penting

- `app/Http/Controllers` — logika dashboard, barang, kategori, peminjaman, pengembalian, user, dan activity log.
- `app/Http/Requests` — validasi berbahasa Indonesia untuk setiap formulir.
- `app/Models` — model Eloquent beserta relasi, soft delete, dan sinkronisasi status terlambat.
- `resources/views` — seluruh tampilan Blade (layout, komponen, halaman).
- `database/migrations` — skema basis data.
- `database/seeders` — data demo.
- `routes/web.php` dan `routes/auth.php` — definisi rute aplikasi.

## Catatan keamanan dan batasan

- Proyek memakai Laravel 11 (sesuai brief). Cabang 11 sudah melewati masa dukungan keamanan resmi (12 Maret 2026), sehingga beberapa advisory framework hanya diperbaiki di Laravel 12.60+/13.10+. Aplikasi ini dirancang untuk lingkungan lokal/sekolah dan tidak mengirim email. Untuk deployment publik, upgrade ke Laravel 12 atau lebih baru disarankan.
- Vite hanya dipakai sebagai paket pengembangan dan tidak dimuat di layout aplikasi.
- Status peminjaman "terlambat" diperbarui saat halaman dashboard/peminjaman dibuka (tanpa cron).
- Untuk produksi HTTPS: aktifkan SESSION_SECURE_COOKIE=true dan pertimbangkan indeks tambahan pada kolom pencarian.
- Kode barang yang sudah dihapus (soft delete) tetap menempati kode unik tersebut.
