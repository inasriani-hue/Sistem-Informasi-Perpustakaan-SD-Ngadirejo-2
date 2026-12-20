<?php
require_once __DIR__ . "/../koneksi.php";

// Hanya menerima metode POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = trim($_POST["id"] ?? "");

if ($id === "") {
    header("Location: index.php?status=gagal");
    exit;
}

try {

    // Periksa apakah anggota memiliki riwayat peminjaman
    $cek = $pdo->prepare(
        "SELECT COUNT(*) FROM peminjaman WHERE id_anggota = ?"
    );

    $cek->execute([$id]);
    $jumlah_peminjaman = $cek->fetchColumn();

    if ($jumlah_peminjaman > 0) {

        header("Location: index.php?status=terkait");
        exit;
    }

    // Hapus anggota dari database
    $stmt = $pdo->prepare(
        "DELETE FROM anggota WHERE id = ?"
    );

    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        header("Location: index.php?status=hapus");
    } else {
        header("Location: index.php?status=gagal");
    }

    exit;

} catch (PDOException $e) {

    header("Location: index.php?status=gagal");
    exit;
}
