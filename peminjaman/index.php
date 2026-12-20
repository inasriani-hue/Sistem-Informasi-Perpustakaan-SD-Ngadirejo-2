<?php
require_once __DIR__ . "/../koneksi.php";

$pesan_error = "";

// Proses penyimpanan peminjaman
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id_peminjaman = strtoupper(trim($_POST["id_peminjaman"] ?? ""));
    $id_anggota = trim($_POST["id_anggota"] ?? "");
    $kode_buku = trim($_POST["kode_buku"] ?? "");
    $tanggal_pinjam = $_POST["tanggal_pinjam"] ?? "";
    $tanggal_kembali = $_POST["tanggal_kembali"] ?? "";

    if (
        $id_peminjaman === "" ||
        $id_anggota === "" ||
        $kode_buku === "" ||
        $tanggal_pinjam === "" ||
        $tanggal_kembali === ""
    ) {
        $pesan_error = "Semua kolom wajib diisi.";

    } elseif (
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_pinjam) ||
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_kembali) ||
        !checkdate(
            (int)substr($tanggal_pinjam, 5, 2),
            (int)substr($tanggal_pinjam, 8, 2),
            (int)substr($tanggal_pinjam, 0, 4)
        ) ||
        !checkdate(
            (int)substr($tanggal_kembali, 5, 2),
            (int)substr($tanggal_kembali, 8, 2),
            (int)substr($tanggal_kembali, 0, 4)
        )
    ) {
        $pesan_error = "Format tanggal tidak valid.";

    } elseif ($tanggal_kembali < $tanggal_pinjam) {
        $pesan_error = "Tanggal kembali tidak boleh lebih awal dari tanggal pinjam.";

    } else {

        try {
            $pdo->beginTransaction();

            // Memastikan anggota tersedia
            $cek_anggota = $pdo->prepare(
                "SELECT id FROM anggota WHERE id = ?"
            );
            $cek_anggota->execute([$id_anggota]);

            if (!$cek_anggota->fetch()) {
                throw new Exception("Anggota tidak ditemukan.");
            }

            // Memastikan buku tersedia dan mengunci stok
            $cek_buku = $pdo->prepare(
                "SELECT kode, stok FROM buku
                 WHERE kode = ? FOR UPDATE"
            );
            $cek_buku->execute([$kode_buku]);
            $buku = $cek_buku->fetch(PDO::FETCH_ASSOC);

            if (!$buku) {
                throw new Exception("Buku tidak ditemukan.");
            }

            if ((int)$buku["stok"] < 1) {
                throw new Exception("Stok buku tidak tersedia.");
            }

            // Memastikan ID peminjaman belum digunakan
            $cek_id = $pdo->prepare(
                "SELECT COUNT(*) FROM peminjaman
                 WHERE id_peminjaman = ?"
            );
            $cek_id->execute([$id_peminjaman]);

            if ($cek_id->fetchColumn() > 0) {
                throw new Exception("ID peminjaman sudah digunakan.");
            }

            // Menyimpan transaksi peminjaman
            $simpan = $pdo->prepare(
                "INSERT INTO peminjaman
                (id_peminjaman, id_anggota, kode_buku,
                 tanggal_pinjam, tanggal_kembali, status)
                VALUES (?, ?, ?, ?, ?, 'Dipinjam')"
            );

            $simpan->execute([
                $id_peminjaman,
                $id_anggota,
                $kode_buku,
                $tanggal_pinjam,
                $tanggal_kembali
            ]);

            // Mengurangi stok buku
            $kurangi_stok = $pdo->prepare(
                "UPDATE buku SET stok = stok - 1
                 WHERE kode = ? AND stok > 0"
            );

            $kurangi_stok->execute([$kode_buku]);

            if ($kurangi_stok->rowCount() !== 1) {
                throw new Exception("Stok buku gagal diperbarui.");
            }

            $pdo->commit();

            header("Location: index.php?status=berhasil");
            exit;

        } catch (Exception $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $pesan_error = $e->getMessage();

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            if ($e->getCode() == "23000") {
                $pesan_error = "ID peminjaman sudah digunakan atau data tidak sesuai.";
            } else {
                $pesan_error = "Transaksi peminjaman gagal disimpan.";
            }
        }
    }
}

// Mengambil data anggota dari MySQL
$stmt_anggota = $pdo->query(
    "SELECT id, nama FROM anggota ORDER BY nama ASC"
);
$daftar_anggota = $stmt_anggota->fetchAll(PDO::FETCH_ASSOC);

// Mengambil data buku dari MySQL
$stmt_buku = $pdo->query(
    "SELECT kode, judul, stok FROM buku ORDER BY judul ASC"
);
$daftar_buku = $stmt_buku->fetchAll(PDO::FETCH_ASSOC);

// Mengambil riwayat peminjaman
$sql = "SELECT
            p.id_peminjaman,
            p.id_anggota,
            p.kode_buku,
            p.tanggal_pinjam,
            p.tanggal_kembali,
            p.status,
            a.nama AS nama_anggota,
            b.judul AS judul_buku
        FROM peminjaman p
        LEFT JOIN anggota a ON p.id_anggota = a.id
        LEFT JOIN buku b ON p.kode_buku = b.kode
        ORDER BY p.tanggal_pinjam DESC, p.id_peminjaman DESC";

$stmt_peminjaman = $pdo->query($sql);
$daftar_peminjaman = $stmt_peminjaman->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Buku</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">

    <h1>Peminjaman Buku</h1>

    <p>
        Sistem transaksi peminjaman buku perpustakaan
        SD Negeri Ngadirejo 2 Kota Kediri.
    </p>

    <p>
        <a href="../index.php">Kembali ke Dashboard</a>
    </p>

    <?php if (($_GET["status"] ?? "") === "berhasil"): ?>
        <p class="pesan-sukses">
            Transaksi peminjaman berhasil disimpan.
            Stok buku telah dikurangi.
        </p>
    <?php endif; ?>

    <?php if ($pesan_error !== ""): ?>
        <p class="pesan-error">
            <?= htmlspecialchars($pesan_error) ?>
        </p>
    <?php endif; ?>

    <h2>Formulir Peminjaman Buku</h2>

    <form method="POST" action="index.php">

        <label>ID Peminjaman</label>
        <input
            type="text"
            name="id_peminjaman"
            placeholder="Contoh: PJ001"
            required
        >

        <label>Nama Anggota</label>
        <select name="id_anggota" required>
            <option value="">-- Pilih Anggota --</option>

            <?php foreach ($daftar_anggota as $anggota): ?>
                <option value="<?= htmlspecialchars($anggota["id"]) ?>">
                    <?= htmlspecialchars(
                        $anggota["id"] . " - " . $anggota["nama"]
                    ) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label>Judul Buku</label>
        <select name="kode_buku" required>
            <option value="">-- Pilih Buku --</option>

            <?php foreach ($daftar_buku as $buku): ?>
                <option
                    value="<?= htmlspecialchars($buku["kode"]) ?>"
                    <?= (int)$buku["stok"] < 1 ? "disabled" : "" ?>
                >
                    <?= htmlspecialchars(
                        $buku["kode"] . " - " .
                        $buku["judul"] . " (Stok: " .
                        $buku["stok"] . ")"
                    ) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <label>Tanggal Peminjaman</label>
        <input type="date" name="tanggal_pinjam" required>

        <label>Tanggal Rencana Pengembalian</label>
        <input type="date" name="tanggal_kembali" required>

        <button type="submit">Simpan Peminjaman</button>

    </form>

    <h2>Riwayat Peminjaman</h2>

    <div class="tabel-container">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>ID Peminjaman</th>
                    <th>Anggota</th>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Rencana Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php if (count($daftar_peminjaman) > 0): ?>

                    <?php foreach ($daftar_peminjaman as $nomor => $peminjaman): ?>

                        <tr>
                            <td><?= $nomor + 1 ?></td>

                            <td>
                                <?= htmlspecialchars($peminjaman["id_peminjaman"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($peminjaman["nama_anggota"] ?? "Tidak ditemukan") ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($peminjaman["judul_buku"] ?? "Tidak ditemukan") ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($peminjaman["tanggal_pinjam"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($peminjaman["tanggal_kembali"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($peminjaman["status"]) ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7">
                            Belum ada transaksi peminjaman.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

</body>
</html>
