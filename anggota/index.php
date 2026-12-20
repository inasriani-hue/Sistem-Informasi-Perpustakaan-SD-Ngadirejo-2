
<?php
require_once __DIR__ . "/../koneksi.php";

$pesan_error = "";

// Proses tambah anggota
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = trim($_POST["id"] ?? "");
    $nama = trim($_POST["nama"] ?? "");
    $kelas = trim($_POST["kelas"] ?? "");
    $jenis_kelamin = $_POST["jenis_kelamin"] ?? "";
    $alamat = trim($_POST["alamat"] ?? "");

    if (
        $id === "" ||
        $nama === "" ||
        $kelas === "" ||
        $jenis_kelamin === "" ||
        $alamat === ""
    ) {
        $pesan_error = "Semua kolom wajib diisi.";

    } elseif (!in_array($jenis_kelamin, ["Laki-laki", "Perempuan"])) {
        $pesan_error = "Jenis kelamin tidak valid.";

    } else {

        try {
            // Periksa apakah ID sudah digunakan
            $cek = $pdo->prepare(
                "SELECT id FROM anggota WHERE id = ?"
            );
            $cek->execute([$id]);

            if ($cek->fetch()) {
                $pesan_error = "ID anggota sudah digunakan.";

            } else {
                // Simpan anggota ke MySQL
                $sql = "INSERT INTO anggota
                        (id, nama, kelas, jenis_kelamin, alamat)
                        VALUES (?, ?, ?, ?, ?)";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $id,
                    $nama,
                    $kelas,
                    $jenis_kelamin,
                    $alamat
                ]);

                header("Location: index.php?status=tambah");
                exit;
            }

        } catch (PDOException $e) {
            $pesan_error = "Gagal menyimpan data anggota.";
        }
    }
}

// Mengambil data anggota dari MySQL
$stmt = $pdo->query(
    "SELECT * FROM anggota ORDER BY id ASC"
);
$daftar_anggota = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota Perpustakaan</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">

    <h1>Data Anggota Perpustakaan</h1>
    <p>Daftar anggota perpustakaan SD Negeri Ngadirejo 2 Kota Kediri.</p>

    <p>
        <a href="../index.php">Kembali ke Dashboard</a>
    </p>

    <?php if (($_GET["status"] ?? "") === "tambah"): ?>
        <p class="pesan-sukses">
            Data anggota berhasil ditambahkan.
        </p>
    <?php endif; ?>

    <?php if (($_GET["status"] ?? "") === "edit"): ?>
        <p class="pesan-sukses">
            Data anggota berhasil diperbarui.
        </p>
    <?php endif; ?>


<?php if (($_GET["status"] ?? "") === "hapus"): ?>
    <p class="pesan-sukses">
        Data anggota berhasil dihapus.
    </p>
<?php endif; ?>

<?php if (($_GET["status"] ?? "") === "terkait"): ?>
    <p class="pesan-error">
        Anggota tidak dapat dihapus karena memiliki riwayat peminjaman.
    </p>
<?php endif; ?>

<?php if (($_GET["status"] ?? "") === "gagal"): ?>
    <p class="pesan-error">
        Data anggota gagal dihapus atau tidak ditemukan.
    </p>
<?php endif; ?>


    <?php if ($pesan_error !== ""): ?>
        <p class="pesan-error">
            <?= htmlspecialchars($pesan_error) ?>
        </p>
    <?php endif; ?>

    <h2>Tambah Anggota Baru</h2>

    <form method="POST" action="index.php">

        <label>ID Anggota</label>
        <input type="text" name="id"
               placeholder="Contoh: AG001" required>

        <label>Nama Anggota</label>
        <input type="text" name="nama"
               placeholder="Masukkan nama anggota" required>

        <label>Kelas</label>
        <select name="kelas" required>
            <option value="">-- Pilih Kelas --</option>
            <option value="1A">1A</option>
            <option value="1B">1B</option>
            <option value="2A">2A</option>
            <option value="2B">2B</option>
            <option value="3A">3A</option>
            <option value="3B">3B</option>
            <option value="4A">4A</option>
            <option value="4B">4B</option>
            <option value="5A">5A</option>
            <option value="5B">5B</option>
            <option value="6A">6A</option>
            <option value="6B">6B</option>
        </select>

        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" required>
            <option value="">-- Pilih Jenis Kelamin --</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>

        <label>Alamat</label>
        <input type="text" name="alamat"
               placeholder="Masukkan alamat" required>

        <button type="submit">Simpan Anggota</button>

    </form>

    <h2>Daftar Anggota</h2>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>ID Anggota</th>
                <th>Nama Anggota</th>
                <th>Kelas</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            <?php if (count($daftar_anggota) > 0): ?>

                <?php foreach ($daftar_anggota as $nomor => $anggota): ?>
                    <tr>
                        <td><?= $nomor + 1 ?></td>

                        <td><?= htmlspecialchars($anggota["id"]) ?></td>

                        <td><?= htmlspecialchars($anggota["nama"]) ?></td>

                        <td><?= htmlspecialchars($anggota["kelas"]) ?></td>

                        <td><?= htmlspecialchars($anggota["jenis_kelamin"]) ?></td>

                        <td><?= htmlspecialchars($anggota["alamat"]) ?></td>

                        <td>
                            <a href="edit.php?id=<?= urlencode($anggota["id"]) ?>"
                               class="tombol-edit">Edit</a>

                            <form action="hapus.php" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus anggota ini?');">

                                <input type="hidden" name="id"
                                       value="<?= htmlspecialchars($anggota["id"]) ?>">

                                <button type="submit" class="tombol-hapus">
                                    Hapus
                                </button>

                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7">Belum ada data anggota.</td>
                </tr>

            <?php endif; ?>

        </tbody>
    </table>

</div>

</body>
</html>
