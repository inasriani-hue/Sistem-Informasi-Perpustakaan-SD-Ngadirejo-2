# SISTEM INFORMASI PERPUSTAKAAN
## SD NEGERI NGADIREJO 2 KOTA KEDIRI

### 1. Deskripsi Proyek

Sistem Informasi Perpustakaan Berbasis Website merupakan aplikasi yang dikembangkan untuk membantu pengelolaan administrasi perpustakaan SD Negeri Ngadirejo 2 Kota Kediri secara digital.

Aplikasi ini dibuat sebagai proyek Ujian Akhir Semester (UAS) mata kuliah Pemrograman Web Dasar.

### 2. Tujuan

- Mempermudah pengelolaan data buku.
- Mengelola data anggota perpustakaan.
- Mencatat transaksi peminjaman dan pengembalian buku.
- Mencatat kunjungan perpustakaan.
- Menyediakan laporan data perpustakaan.

### 3. Fitur Aplikasi

1. **Data Buku** – mengelola data buku perpustakaan.
2. **Data Anggota** – mengelola identitas anggota perpustakaan.
3. **Peminjaman** – mencatat transaksi peminjaman buku.
4. **Pengembalian** – mencatat pengembalian buku dan memperbarui stok.
5. **Kunjungan** – mencatat aktivitas kunjungan siswa ke perpustakaan.
6. **Laporan Perpustakaan** – menu laporan data perpustakaan.

### 4. Teknologi yang Digunakan

- HTML
- CSS
- PHP
- MySQL / MariaDB
- XAMPP
- Visual Studio Code
- Git dan GitHub

### 5. Struktur Folder Proyek

```text
perpustakaan/
├── anggota/
├── buku/
├── kunjungan/
├── laporan/
├── peminjaman/
├── pengembalian/
├── backup/
├── backup_data.php
├── database.sql
├── koneksi.php
├── koneksi.example.php
├── index.php
├── style.css
└── README.md
```

### 6. Cara Menjalankan Aplikasi

1. Instal dan jalankan XAMPP.
2. Aktifkan Apache dan MySQL.
3. Buat database dengan nama `perpustakaan_sd`.
4. Buka phpMyAdmin melalui browser.
5. Impor file `database.sql` ke database `perpustakaan_sd`.
6. Pastikan konfigurasi koneksi database pada file `koneksi.php` sudah sesuai.
7. Simpan folder proyek di dalam direktori `htdocs`.
8. Buka aplikasi melalui browser:

`http://localhost:8080/perpustakaan/`

### 7. Database

Database yang digunakan bernama `perpustakaan_sd`, dengan tabel utama:

- `anggota`
- `buku`
- `kunjungan`
- `peminjaman`
- `pengembalian`

### 8. Identitas Proyek

**Nama Proyek:** Sistem Informasi Perpustakaan Berbasis Website

**Instansi:** SD Negeri Ngadirejo 2 Kota Kediri

**Mata Kuliah:** Pemrograman Web Dasar

**Jenis Proyek:** Ujian Akhir Semester (UAS)