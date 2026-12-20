
<?php
require_once __DIR__ . "/../koneksi.php";

$pesan_error = "";

// Proses pengembalian buku
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id_peminjaman = trim($_POST["id_peminjaman"] ?? "");
    $tanggal_pengembalian = $_POST["tanggal_pengembalian"] ?? "";

    if ($id_peminjaman === "" || $tanggal_pengembalian === "") {

        $pesan_error = "Semua kolom wajib diisi.";

    } elseif (
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_pengembalian) ||
        !checkdate(
            (int) substr($tanggal_pengembalian, 5, 2),
            (int) substr($tanggal_pengembalian, 8, 2),
            (int) substr($tanggal_pengembalian, 0, 4)
        )
    ) {

        $pesan_error = "Tanggal pengembalian tidak valid.";

    } else {

        try {
            $pdo->beginTransaction();

            // Mengambil dan mengunci transaksi peminjaman
            $cek_peminjaman = $pdo->prepare(
                "SELECT id_peminjaman, kode_buku, tanggal_pinjam, status
                 FROM peminjaman
                 WHERE id_peminjaman = ?
                 FOR UPDATE"
            );

            $cek_peminjaman->execute([$id_peminjaman]);

            $peminjaman = $cek_peminjaman->fetch(PDO::FETCH_ASSOC);

            if (!$peminjaman) {
                throw new Exception("Transaksi peminjaman tidak ditemukan.");
            }

            if ($peminjaman["status"] !== "Dipinjam") {
                throw new Exception("Buku sudah dikembalikan sebelumnya.");
            }

            if ($tanggal_pengembalian < $peminjaman["tanggal_pinjam"]) {
                throw new Exception(
                    "Tanggal pengembalian tidak boleh lebih awal dari tanggal pinjam."
                );
            }

            $kode_buku = $peminjaman["kode_buku"];

            // Memastikan buku tersedia di database
            $cek_buku = $pdo->prepare(
                "SELECT kode FROM buku WHERE kode = ? FOR UPDATE"
            );

            $cek_buku->execute([$kode_buku]);

            if (!$cek_buku->fetch()) {
                throw new Exception("Data buku tidak ditemukan.");
            }

            // Menyimpan tanggal pengembalian
            $simpan_pengembalian = $pdo->prepare(
                "INSERT INTO pengembalian
                 (id_peminjaman, tanggal_pengembalian)
                 VALUES (?, ?)"
            );

            $simpan_pengembalian->execute([
                $id_peminjaman,
                $tanggal_pengembalian
            ]);

            // Memperbarui status peminjaman
            $ubah_status = $pdo->prepare(
                "UPDATE peminjaman
                 SET status = 'Dikembalikan'
                 WHERE id_peminjaman = ? AND status = 'Dipinjam'"
            );

            $ubah_status->execute([$id_peminjaman]);

            if ($ubah_status->rowCount() !== 1) {
                throw new Exception("Status peminjaman gagal diperbarui.");
            }

            // Menambahkan stok buku satu kali
            $tambah_stok = $pdo->prepare(
                "UPDATE buku SET stok = stok + 1 WHERE kode = ?"
            );

            $tambah_stok->execute([$kode_buku]);

            if ($tambah_stok->rowCount() !== 1) {
                throw new Exception("Stok buku gagal diperbarui.");
            }

            // Menyelesaikan transaksi
            $pdo->commit();

            header("Location: index.php?status=berhasil");
            exit;

        } catch (PDOException $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            if ($e->getCode() == "23000") {
                $pesan_error = "Data pengembalian sudah tercatat atau tidak sesuai.";
            } else {
                $pesan_error = "Terjadi kesalahan database saat menyimpan pengembalian.";
            }

        } catch (Exception $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $pesan_error = $e->getMessage();
        }
    }
}

// Mengambil daftar peminjaman yang masih aktif
$stmt_peminjaman = $pdo->query(
    "SELECT
        p.id_peminjaman,
        p.kode_buku,
        p.tanggal_pinjam,
        p.tanggal_kembali,
        b.judul
     FROM peminjaman p
     INNER JOIN buku b ON p.kode_buku = b.kode
     WHERE p.status = 'Dipinjam'
     ORDER BY p.tanggal_pinjam ASC"
);

$daftar_peminjaman = $stmt_peminjaman->fetchAll(PDO::FETCH_ASSOC);

// Mengambil riwayat pengembalian dari MySQL
$sql_riwayat = "
    SELECT
        p.id_peminjaman,
        p.kode_buku,
        p.tanggal_pinjam,
        p.tanggal_kembali,
        p.status,
        pg.tanggal_pengembalian
    FROM pengembalian pg
    INNER JOIN peminjaman p
        ON pg.id_peminjaman = p.id_peminjaman
    ORDER BY pg.tanggal_pengembalian DESC, pg.id DESC
";

$stmt_riwayat = $pdo->query($sql_riwayat);
$daftar_pengembalian = $stmt_riwayat->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian Buku</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">

    <h1>Pengembalian Buku</h1>

    <p>
        Sistem pengembalian buku perpustakaan
        SD Negeri Ngadirejo 2 Kota Kediri.
    </p>

    <p>
        <a href="../index.php">Kembali ke Dashboard</a>
    </p>

    <?php if (($_GET["status"] ?? "") === "berhasil"): ?>
        <p class="pesan-sukses">
            Buku berhasil dikembalikan dan stok telah diperbarui.
        </p>
    <?php endif; ?>

    <?php if ($pesan_error !== ""): ?>
        <p class="pesan-error">
            <?= htmlspecialchars($pesan_error) ?>
        </p>
    <?php endif; ?>

    <h2>Formulir Pengembalian Buku</h2>

    <form method="POST" action="index.php">

        <label>ID Peminjaman</label>

        <select name="id_peminjaman" required>

    <option value="">-- Pilih Transaksi --</option>

    <?php foreach ($daftar_peminjaman as $peminjaman): ?>

        <option value="<?= htmlspecialchars($peminjaman["id_peminjaman"]) ?>">
            <?= htmlspecialchars(
                $peminjaman["id_peminjaman"] .
                " - " .
                $peminjaman["kode_buku"] .
                " - " .
                $peminjaman["judul"]
            ) ?>
        </option>

    <?php endforeach; ?>

</select>
            <option value="">-- Pilih Transaksi --</option>

            <?php foreach ($daftar_peminjaman as $peminjaman): ?>

                <option value="<?= htmlspecialchars($peminjaman["id_peminjaman"]) ?>">
                    <?= htmlspecialchars(
                        $peminjaman["id_peminjaman"] .
                        " - " .
                        $peminjaman["kode_buku"] .
                        " - " .
                        $peminjaman["judul"]
                    ) ?>
                </option>

            <?php endforeach; ?>

        </select>

        <label>Tanggal Pengembalian</label>

        <input
            type="date"
            name="tanggal_pengembalian"
            required
        >

        <button type="submit">Simpan Pengembalian</button>

    </form>

    <h2>Riwayat Pengembalian</h2>

    <table>

        <thead>
            <tr>
                <th>No.</th>
                <th>ID Peminjaman</th>
                <th>Kode Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Rencana Kembali</th>
                <th>Tanggal Dikembalikan</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

            <?php if (count($daftar_pengembalian) > 0): ?>

                <?php foreach ($daftar_pengembalian as $nomor => $pengembalian): ?>

                    <tr>
                        <td><?= $nomor + 1 ?></td>

                        <td>
                            <?= htmlspecialchars($pengembalian["id_peminjaman"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($pengembalian["kode_buku"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($pengembalian["tanggal_pinjam"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($pengembalian["tanggal_kembali"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($pengembalian["tanggal_pengembalian"]) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($pengembalian["status"]) ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7">
                        Belum ada buku yang dikembalikan.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>

</body>
</html>
