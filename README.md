# Sistem Informasi Perpustakaan Sederhana

## Deskripsi Aplikasi

Sistem Informasi Perpustakaan Sederhana merupakan aplikasi berbasis web yang dibuat untuk membantu proses pengelolaan data perpustakaan secara lebih mudah dan terstruktur.

Aplikasi ini digunakan untuk mengelola data buku, kategori, anggota, serta proses peminjaman dan pengembalian buku. Selain itu, aplikasi dilengkapi dengan fitur login dan pembagian hak akses antara admin dan petugas agar setiap pengguna dapat mengakses fitur sesuai dengan perannya.

Pada proses peminjaman, sistem secara otomatis menentukan tanggal jatuh tempo selama 7 hari setelah tanggal peminjaman. Sistem juga dapat menampilkan keterangan apabila buku terlambat dikembalikan, termasuk jumlah hari keterlambatannya.

## Fitur Aplikasi

Berikut fitur-fitur yang tersedia dalam aplikasi:

1. **Login dan Logout**
   - Pengguna dapat masuk ke aplikasi menggunakan email dan password.
   - Pengguna dapat keluar dari aplikasi melalui fitur logout.

2. **Dashboard**
   - Menampilkan halaman utama aplikasi.
   - Menampilkan informasi dan ringkasan data perpustakaan.

3. **Pengelolaan Kategori**
   - Menampilkan daftar kategori buku.
   - Menambahkan kategori baru.
   - Mengubah data kategori.
   - Menghapus kategori.

4. **Pengelolaan Buku**
   - Menampilkan daftar buku.
   - Menambahkan data buku.
   - Mengubah informasi buku.
   - Melihat detail buku.
   - Menghapus data buku.
   - Mengelola jumlah stok buku.

5. **Pengelolaan Anggota**
   - Menampilkan daftar anggota perpustakaan.
   - Menambahkan anggota baru.
   - Mengubah data anggota.
   - Melihat detail anggota.
   - Menghapus data anggota.

6. **Pengelolaan Peminjaman dan Pengembalian**
   - Mencatat transaksi peminjaman buku.
   - Memilih anggota dan buku yang dipinjam.
   - Mengatur tanggal peminjaman dan jatuh tempo secara otomatis.
   - Memperbarui stok buku ketika terjadi peminjaman.
   - Memperbarui stok buku ketika buku dikembalikan.
   - Menampilkan status peminjaman dan pengembalian.
   - Menampilkan keterangan keterlambatan pengembalian buku beserta jumlah hari keterlambatan.

7. **Hak Akses Pengguna**
   - Admin: memiliki hak akses untuk mengelola data dan fitur aplikasi sesuai pengaturan sistem.
   - Petugas: memiliki hak akses untuk menjalankan kegiatan operasional perpustakaan sesuai pengaturan sistem.

## Teknologi yang Digunakan

Aplikasi ini dikembangkan menggunakan beberapa teknologi berikut:

| Teknologi | Keterangan |
|---|---|
| PHP 8.4.25 | Bahasa pemrograman backend |
| Laravel 13 | Framework pengembangan aplikasi |
| MySQL | Sistem manajemen basis data |
| Composer 2.10.2 | Dependency manager PHP |
| HTML | Struktur halaman web |
| CSS | Mengatur tampilan aplikasi |
| Blade | Template engine Laravel |

## Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat sudah memiliki beberapa perangkat lunak berikut:

- PHP versi 8.4.25 atau yang kompatibel dengan Laravel 13.
- Composer versi 2.10.2
- MySQL.
- Web browser seperti Google Chrome atau Microsoft Edge.
- Git untuk melakukan clone repository.
- Visual Studio Code atau code editor lainnya (opsional).

Pastikan juga ekstensi PHP yang dibutuhkan Laravel sudah aktif.

## Instalasi dan Konfigurasi

Ikuti langkah-langkah berikut untuk menjalankan aplikasi di komputer lokal.

### 1. Clone Repository

Buka terminal atau CMD, kemudian jalankan perintah:

```bash
git clone https://github.com/NajibHidayatulloh/projectsisteminformasiperpustakaan.git
```

Masuk ke folder project:

```bash
cd projectsisteminformasiperpustakaan
```

### 2. Install Dependency

Jalankan perintah berikut untuk menginstal dependency Laravel:

```bash
composer install
```

### 3. Konfigurasi File Environment

Salin file `.env.example` menjadi `.env`:

```bash
copy .env.example .env
```

Kemudian buat application key:

```bash
php artisan key:generate
```

### 4. Konfigurasi Database

Buat database baru melalui phpMyAdmin atau MySQL.

Contoh nama database:

```text
library_system
```

Selanjutnya, sesuaikan konfigurasi database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_system
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan port, username, dan password dengan konfigurasi MySQL pada komputer masing-masing.

### 5. Migrasi Database

Jalankan perintah berikut untuk membuat tabel-tabel database:

```bash
php artisan migrate
```

Jika project sudah menyediakan seeder dan seeder tersebut berisi data awal yang diperlukan, jalankan:

```bash
php artisan migrate --seed
```

Jika belum tersedia seeder, buat akun pengguna melalui proses yang sudah disediakan dalam aplikasi.

### 6. Menjalankan Aplikasi

Setelah konfigurasi selesai, jalankan server Laravel:

```bash
php artisan serve
```

Buka browser dan akses alamat berikut:

```text
http://127.0.0.1:8000
```

Aplikasi sudah dapat digunakan melalui browser.

## Akun Demo

Akun berikut dapat digunakan untuk pengujian aplikasi setelah akun demo dibuat dan tersedia di database.

| Role | Email | Password |
|---|---|---|
| Admin | [admin@example.com] | [password123] |
| Petugas | [petugas@example.com] | [password123] |

## Screenshot Aplikasi

Berikut beberapa halaman aplikasi yang dapat ditampilkan sebagai dokumentasi visual.

### 1. Halaman Login

<img width="959" height="446" alt="image" src="https://github.com/user-attachments/assets/7233032f-322f-4952-91a9-7e6484595c3f" />


### 2. Halaman Dashboard

<img width="953" height="439" alt="image" src="https://github.com/user-attachments/assets/001c9d7d-e527-4fdd-8fb1-18ce3a0616d9" />


### 3. Halaman Data Buku

<img width="953" height="440" alt="image" src="https://github.com/user-attachments/assets/de8f1543-3e67-4c2b-89e6-565ea98bf52a" />


### 4. Halaman Data Anggota

<img width="953" height="442" alt="image" src="https://github.com/user-attachments/assets/fca5dd53-4627-4509-8b53-9e860196dcf5" />


### 5. Halaman Data Peminjaman

<img width="959" height="443" alt="image" src="https://github.com/user-attachments/assets/62b53981-74cb-4e61-ae98-aaf2e9e092d7" />


## Penutup

Sistem Informasi Perpustakaan Sederhana ini diharapkan dapat membantu proses pengelolaan perpustakaan, mulai dari pengelolaan data buku dan anggota hingga pencatatan transaksi peminjaman dan pengembalian.

Dengan adanya aplikasi ini, proses administrasi perpustakaan dapat dilakukan secara lebih terstruktur, sehingga memudahkan admin maupun petugas dalam menjalankan kegiatan operasional perpustakaan.

---

**Dikembangkan oleh:**  
[Najib Hidayatulloh]
[Marcellino H.R Sitanggang]
[Kornelius Todoan]
S1 Sistem Informasi  
Universitas Singaperbangsa Karawang (UNSIKA)
