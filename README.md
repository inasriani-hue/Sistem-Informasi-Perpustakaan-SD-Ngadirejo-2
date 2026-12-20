
# SISTEM INFORMASI PERPUSTAKAAN
## SD NEGERI NGADIREJO 2 KOTA KEDIRI

### Deskripsi Proyek
Sistem Informasi Perpustakaan Berbasis Website merupakan aplikasi yang dikembangkan untuk membantu pengelolaan administrasi perpustakaan sekolah secara digital.

Aplikasi ini dibuat sebagai proyek UAS mata kuliah Pemrograman Web Dasar.

### Tujuan
- Mempermudah pengelolaan data buku.
- Mengelola data anggota perpustakaan.
- Mencatat transaksi peminjaman dan pengembalian buku.
- Mencatat kunjungan perpustakaan.
- Menyediakan laporan data perpustakaan.

### Teknologi yang Digunakan
- HTML
- CSS
- PHP
- MySQL
- XAMPP
- Visual Studio Code
- Git dan GitHub

### Fitur Aplikasi
1. Dashboard perpustakaan.
2. Manajemen data buku (tambah, tampil, edit, hapus).
3. Manajemen data anggota.
4. Pencatatan peminjaman buku.
5. Pencatatan pengembalian buku.
6. Pencatatan kunjungan perpustakaan.
7. Laporan data buku.
8. Laporan data anggota.
9. Laporan peminjaman.
10. Laporan pengembalian.
11. Laporan kunjungan.
12. Pencarian dan filter laporan.
13. Ekspor laporan ke CSV yang dapat dibuka di Excel.
14. Cetak laporan dan simpan sebagai PDF.

### Struktur Folder
```text
perpustakaan/
├── anggota/
├── buku/
├── kunjungan/
├── laporan/
├── peminjaman/
├── pengembalian/
├── backup/
├── koneksi.php
├── index.php
├── style.css
├── backup_data.php
├── .gitignore
└── README.md
```

### Cara Menjalankan Aplikasi
1. Instal XAMPP.
2. Aktifkan Apache dan MySQL.
3. Buat database dengan nama `perpustakaan_sd`.
4. Impor struktur dan data awal database melalui phpMyAdmin.
5. Simpan folder proyek di dalam `htdocs`.
6. Sesuaikan konfigurasi database pada file `koneksi.php`.
7. Buka browser dan akses:

   `http://localhost:8080/perpustakaan/`

### Pengujian
Pengujian dilakukan melalui localhost dengan memeriksa:
- Penambahan, pengubahan, dan penghapusan data.
- Proses peminjaman dan pengembalian buku.
- Pencatatan kunjungan perpustakaan.
- Penampilan laporan.
- Ekspor data CSV dan pencetakan PDF.

### Identitas Proyek
Nama Proyek: Sistem Informasi Perpustakaan Berbasis Website

Instansi: SD Negeri Ngadirejo 2 Kota Kediri

Mata Kuliah: Pemrograman Web Dasar

Tahun: 2026
