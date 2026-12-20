<?php
require_once __DIR__ . "/../koneksi.php";

$pesan_error = "";

// Proses penyimpanan kunjungan
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id_anggota = trim($_POST["id_anggota"] ?? "");
    $tanggal_kunjungan = $_POST["tanggal_kunjungan"] ?? "";
    $waktu_kunjungan = $_POST["waktu_kunjungan"] ?? "";
    $keperluan = trim($_POST["keperluan"] ?? "");

    if ($id_anggota === "" || $tanggal_kunjungan === "" || $waktu_kunjungan === "") {
        $pesan_error = "Nama anggota, tanggal, dan waktu wajib diisi.";

    } elseif (
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_kunjungan) ||
        !checkdate(
            (int)substr($tanggal_kunjungan, 5, 2),
            (int)substr($tanggal_kunjungan, 8, 2),
            (int)substr($tanggal_kunjungan, 0, 4)
        )
    ) {
        $pesan_error = "Tanggal kunjungan tidak valid.";

    } elseif (!preg_match('/^\d{2}:\d{2}$/', $waktu_kunjungan)) {
        $pesan_error = "Format waktu tidak valid.";

    } else {

        try {
            // Memastikan anggota tersedia
            $cek = $pdo->prepare("SELECT id FROM anggota WHERE id = ?");
            $cek->execute([$id_anggota]);

            if (!$cek->fetch()) {
                throw new Exception("Anggota tidak ditemukan.");
            }

            // Menyimpan kunjungan
            $simpan = $pdo->prepare(
                "INSERT INTO kunjungan
                (id_anggota, tanggal_kunjungan, waktu_kunjungan, keperluan)
                VALUES (?, ?, ?, ?)"
            );

            $simpan->execute([
                $id_anggota,
                $tanggal_kunjungan,
                $waktu_kunjungan,
                $keperluan
            ]);

            header("Location: index.php?status=berhasil");
            exit;

        } catch (Exception $e) {
            $pesan_error = $e->getMessage();
        }
    }
}

// Mengambil daftar anggota
$stmt_anggota = $pdo->query(
    "SELECT id, nama, kelas FROM anggota ORDER BY nama ASC"
);
$daftar_anggota = $stmt_anggota->fetchAll(PDO::FETCH_ASSOC);

// Mengambil riwayat kunjungan
$stmt_kunjungan = $pdo->query(
    "SELECT
        k.id,
        k.id_anggota,
        k.tanggal_kunjungan,
        k.waktu_kunjungan,
        k.keperluan,
        a.nama,
        a.kelas
     FROM kunjungan k
     INNER JOIN anggota a ON k.id_anggota = a.id
     ORDER BY k.tanggal_kunjungan DESC, k.waktu_kunjungan DESC, k.id DESC"
);
$daftar_kunjungan = $stmt_kunjungan->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kunjungan Perpustakaan</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">

    <h1>Kunjungan Perpustakaan</h1>

    <p>
        Sistem pencatatan kunjungan perpustakaan
        SD Negeri Ngadirejo 2 Kota Kediri.
    </p>

    <p>
        <a href="../index.php">Kembali ke Dashboard</a>
    </p>

    <?php if (($_GET["status"] ?? "") === "berhasil"): ?>
        <p class="pesan-sukses">
            Kunjungan berhasil disimpan.
        </p>
    <?php endif; ?>

    <?php if ($pesan_error !== ""): ?>
        <p class="pesan-error">
            <?= htmlspecialchars($pesan_error) ?>
        </p>
    <?php endif; ?>

    <h2>Formulir Pencatatan Kunjungan</h2>

    <form method="POST" action="index.php">

        <label>Nama Anggota</label>

        <select name="id_anggota" required>
            <option value="">-- Pilih Anggota --</option>

            <?php foreach ($daftar_anggota as $anggota): ?>
                <option value="<?= htmlspecialchars($anggota["id"]) ?>">
                    <?= htmlspecialchars(
                        $anggota["nama"] . " - " . $anggota["kelas"]
                    ) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Tanggal Kunjungan</label>
        <input
            type="date"
            name="tanggal_kunjungan"
            value="<?= date('Y-m-d') ?>"
            required
        >

        <label>Waktu Kunjungan</label>
        <input
            type="time"
            name="waktu_kunjungan"
            value="<?= date('H:i') ?>"
            required
        >

        <label>Keperluan Kunjungan</label>
        <input
            type="text"
            name="keperluan"
            placeholder="Contoh: Membaca buku"
            maxlength="200"
        >

        <button type="submit">Simpan Kunjungan</button>

    </form>

    <h2>Riwayat Kunjungan</h2>

    <div class="tabel-container">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Anggota</th>
                    <th>Kelas</th>
                    <th>Tanggal Kunjungan</th>
                    <th>Waktu</th>
                    <th>Keperluan</th>
                </tr>
            </thead>

            <tbody>
                <?php if (count($daftar_kunjungan) > 0): ?>

                    <?php foreach ($daftar_kunjungan as $nomor => $kunjungan): ?>
                        <tr>
                            <td><?= $nomor + 1 ?></td>
                            <td><?= htmlspecialchars($kunjungan["nama"]) ?></td>
                            <td><?= htmlspecialchars($kunjungan["kelas"]) ?></td>
                            <td><?= htmlspecialchars($kunjungan["tanggal_kunjungan"]) ?></td>
                            <td><?= htmlspecialchars($kunjungan["waktu_kunjungan"]) ?></td>
                            <td><?= htmlspecialchars($kunjungan["keperluan"] ?? "-") ?></td>
                        </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="6">Belum ada data kunjungan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
