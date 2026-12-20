
<?php
require_once __DIR__ . "/../koneksi.php";

// Penghapusan hanya boleh melalui POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Mengambil kode buku
$kode = trim($_POST["kode"] ?? "");

if ($kode === "") {
    header("Location: index.php?status=gagal");
    exit;
}

try {
    // Memeriksa apakah buku memiliki riwayat peminjaman
    $cek = $pdo->prepare(
        "SELECT COUNT(*) FROM peminjaman WHERE kode_buku = ?"
    );

    $cek->execute([$kode]);
    $jumlah_peminjaman = (int)$cek->fetchColumn();

    // Buku yang memiliki riwayat peminjaman tidak boleh dihapus
    if ($jumlah_peminjaman > 0) {
        header("Location: index.php?status=terkait");
        exit;
    }

    // Menghapus buku dari database
    $hapus = $pdo->prepare(
        "DELETE FROM buku WHERE kode = ?"
    );

    $hapus->execute([$kode]);

    if ($hapus->rowCount() > 0) {
        header("Location: index.php?status=hapus");
    } else {
        header("Location: index.php?status=gagal");
    }

    exit;

} catch (PDOException $e) {
    header("Location: index.php?status=gagal");
    exit;
}
?>
