<?php
session_start();

// Memastikan data anggota tersedia
if (!isset($_SESSION["daftar_anggota"])) {
    header("Location: index.php");
    exit;
}

$daftar_anggota = $_SESSION["daftar_anggota"];
$pesan_error = "";

// Mengambil ID anggota dari URL atau formulir
$id_lama = $_GET["id"] ?? $_POST["id_lama"] ?? "";

// Mencari anggota yang akan diedit
$index_anggota = null;

foreach ($daftar_anggota as $index => $anggota) {
    if ($anggota["id"] === $id_lama) {
        $index_anggota = $index;
        break;
    }
}

if ($index_anggota === null) {
    echo "Data anggota tidak ditemukan.";
    exit;
}

$anggota_edit = $daftar_anggota[$index_anggota];

// Proses menyimpan perubahan
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id_baru = trim($_POST["id"] ?? "");
    $nama = trim($_POST["nama"] ?? "");
    $kelas = trim($_POST["kelas"] ?? "");
    $jenis_kelamin = $_POST["jenis_kelamin"] ?? "";
    $alamat = trim($_POST["alamat"] ?? "");

    if (
        $id_baru === "" ||
        $nama === "" ||
        $kelas === "" ||
        $jenis_kelamin === "" ||
        $alamat === ""
    ) {
        $pesan_error = "Semua kolom wajib diisi.";

    } elseif (!in_array($jenis_kelamin, ["Laki-laki", "Perempuan"])) {
        $pesan_error = "Jenis kelamin tidak valid.";

    } else {

        // Memeriksa ID anggota duplikat
        $id_sudah_ada = false;

        foreach ($daftar_anggota as $index => $anggota) {
            if ($index !== $index_anggota && $anggota["id"] === $id_baru) {
                $id_sudah_ada = true;
                break;
            }
        }

        if ($id_sudah_ada) {
            $pesan_error = "ID anggota sudah digunakan.";

        } else {

            // Memperbarui data anggota
            $daftar_anggota[$index_anggota] = [
                "id" => $id_baru,
                "nama" => $nama,
                "kelas" => $kelas,
                "jenis_kelamin" => $jenis_kelamin,
                "alamat" => $alamat
            ];

            $_SESSION["daftar_anggota"] = $daftar_anggota;

            header("Location: index.php?status=edit");
            exit;
        }
    }

    // Mempertahankan isian jika validasi gagal
    $anggota_edit = [
        "id" => $id_baru,
        "nama" => $nama,
        "kelas" => $kelas,
        "jenis_kelamin" => $jenis_kelamin,
        "alamat" => $alamat
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Anggota</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">

    <h1>Edit Data Anggota</h1>
    <p>Silakan ubah informasi anggota berikut.</p>

    <?php if ($pesan_error !== ""): ?>
        <p class="pesan-error">
            <?= htmlspecialchars($pesan_error) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="edit.php">

        <input type="hidden" name="id_lama"
               value="<?= htmlspecialchars($id_lama) ?>">

        <label>ID Anggota</label>
        <input type="text" name="id"
               value="<?= htmlspecialchars($anggota_edit["id"]) ?>"
               required>

        <label>Nama Anggota</label>
        <input type="text" name="nama"
               value="<?= htmlspecialchars($anggota_edit["nama"]) ?>"
               required>

        <label>Kelas</label>
        <select name="kelas" required>
            <option value="">-- Pilih Kelas --</option>
            <?php
            $kelas_list = [
                "1A", "1B", "2A", "2B",
                "3A", "3B", "4A", "4B",
                "5A", "5B", "6A", "6B"
            ];

            foreach ($kelas_list as $kelas):
            ?>
                <option value="<?= $kelas ?>"
                    <?= $anggota_edit["kelas"] === $kelas ? "selected" : "" ?>>
                    <?= $kelas ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" required>
            <option value="Laki-laki"
                <?= $anggota_edit["jenis_kelamin"] === "Laki-laki" ? "selected" : "" ?>>
                Laki-laki
            </option>

            <option value="Perempuan"
                <?= $anggota_edit["jenis_kelamin"] === "Perempuan" ? "selected" : "" ?>>
                Perempuan
            </option>
        </select>

        <label>Alamat</label>
        <input type="text" name="alamat"
               value="<?= htmlspecialchars($anggota_edit["alamat"]) ?>"
               required>

        <button type="submit">Simpan Perubahan</button>
        <a href="index.php">Batal</a>

    </form>

</div>

</body>
</html>
