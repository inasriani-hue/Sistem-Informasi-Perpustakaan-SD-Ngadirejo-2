
<?php
$nama_sekolah = "SD Negeri Ngadirejo 2 Kota Kediri";
$tahun = date("Y");

// Data menu dashboard
$menu = [
    [
        "judul" => "Data Buku",
        "deskripsi" => "Mengelola koleksi buku perpustakaan.",
        "ikon" => "📚",
        "link" => "buku/index.php"
    ],
    [
        "judul" => "Data Anggota",
        "deskripsi" => "Mengelola data anggota perpustakaan.",
        "ikon" => "👨‍🎓",
        "link" => "anggota/index.php"
    ],
    [
        "judul" => "Peminjaman",
        "deskripsi" => "Mencatat transaksi peminjaman buku.",
        "ikon" => "📖",
        "link" => "peminjaman/index.php"
    ],
    [
        "judul" => "Pengembalian",
        "deskripsi" => "Mencatat pengembalian buku.",
        "ikon" => "📋",
        "link" => "pengembalian/index.php"
    ],
    [
        "judul" => "Kunjungan",
        "deskripsi" => "Mencatat aktivitas kunjungan siswa ke perpustakaan.",
        "ikon" => "🏫",
        "link" => "kunjungan/index.php"
    ],
    [
        "judul" => "Laporan Perpustakaan",
        "deskripsi" => "Melihat dan mencetak laporan perpustakaan.",
        "ikon" => "📊",
        "link" => "laporan/index.php"
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>SISTEM INFORMASI PERPUSTAKAAN</h1>
        <p><?php echo htmlspecialchars($nama_sekolah); ?></p>
    </header>

    <nav>
        <a href="index.php">Beranda</a>
        <a href="#menu">Menu Perpustakaan</a>
        <a href="#informasi">Informasi</a>
    </nav>

    <main>

        <section class="welcome">
            <h2>Selamat Datang di Perpustakaan Sekolah</h2>

            <p>
                Sistem ini dirancang untuk membantu pengelolaan
                administrasi perpustakaan SD Negeri Ngadirejo 2
                Kota Kediri secara lebih terstruktur,
                efektif, dan terdokumentasi.
            </p>
        </section>

        <section id="menu">

            <h2>Menu Utama</h2>

            <div class="menu-container">

                <?php foreach ($menu as $item): ?>

                    <a
                        href="<?php echo htmlspecialchars($item["link"]); ?>"
                        class="menu-card menu-link"
                    >

                        <div class="ikon">
                            <?php echo $item["ikon"]; ?>
                        </div>

                        <h3>
                            <?php echo htmlspecialchars($item["judul"]); ?>
                        </h3>

                        <p>
                            <?php echo htmlspecialchars($item["deskripsi"]); ?>
                        </p>

                    </a>

                <?php endforeach; ?>

            </div>

        </section>

        <section id="informasi" class="informasi">

            <h2>Informasi Sistem</h2>

            <p>
                Nama Sekolah:
                <?php echo htmlspecialchars($nama_sekolah); ?>
            </p>

            <p>
                Tahun:
                <?php echo $tahun; ?>
            </p>

            <p>Status: Pengembangan Sistem</p>

        </section>

    </main>

    <footer>
        &copy; <?php echo $tahun; ?>
        <?php echo htmlspecialchars($nama_sekolah); ?>
    </footer>

</body>
</html>
