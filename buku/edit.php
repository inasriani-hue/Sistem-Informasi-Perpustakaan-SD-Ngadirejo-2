
<?php
require_once __DIR__ . "/../koneksi.php";

$pesan_error = "";

// Mengambil kode buku dari URL atau formulir
$kode_lama = trim($_GET["kode"] ?? $_POST["kode_lama"] ?? "");

if ($kode_lama === "") {
    echo "Kode buku tidak ditemukan.";
    exit;
}

// Mengambil data buku dari MySQL
$stmt = $pdo->prepare("SELECT * FROM buku WHERE kode = ?");
$stmt->execute([$kode_lama]);
$buku_edit = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$buku_edit) {
    echo "Data buku tidak ditemukan.";
    exit;
}

// Proses menyimpan perubahan
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $kode_baru = trim($_POST["kode"] ?? "");
    $judul = trim($_POST["judul"] ?? "");
    $penulis = trim($_POST["penulis"] ?? "");
    $kategori = trim($_POST["kategori"] ?? "");
    $stok = trim($_POST["stok"] ?? "");

    if (
        $kode_baru === "" ||
        $judul === "" ||
        $penulis === "" ||
        $kategori === "" ||
        $stok === ""
    ) {
        $pesan_error = "Semua kolom wajib diisi.";

    } elseif (!in_array($kategori, ["Fiksi", "Nonfiksi", "Pelajaran"], true)) {
        $pesan_error = "Kategori buku tidak valid.";

    } elseif (
        filter_var($stok, FILTER_VALIDATE_INT) === false ||
        (int)$stok < 0
    ) {
        $pesan_error = "Stok harus berupa angka bulat dan tidak boleh negatif.";

    } else {
        // Memeriksa kode buku duplikat
        $cek = $pdo->prepare(
            "SELECT COUNT(*) FROM buku WHERE kode = ? AND kode != ?"
        );
        $cek->execute([$kode_baru, $kode_lama]);

        if ($cek->fetchColumn() > 0) {
            $pesan_error = "Kode buku sudah digunakan.";

        } else {
            try {
                // Memperbarui data buku di MySQL
                $update = $pdo->prepare(
                    "UPDATE buku
                     SET kode = ?, judul = ?, penulis = ?,
                         kategori = ?, stok = ?
                     WHERE kode = ?"
                );

                $update->execute([
                    $kode_baru,
                    $judul,
                    $penulis,
                    $kategori,
                    (int)$stok,
                    $kode_lama
                ]);

                header("Location: index.php?status=edit");
                exit;

            } catch (PDOException $e) {
                $pesan_error = "Data buku gagal diperbarui. Periksa kembali data yang dimasukkan.";
            }
        }
    }

    // Menampilkan kembali isian jika validasi gagal
    $buku_edit = [
        "kode" => $kode_baru,
        "judul" => $judul,
        "penulis" => $penulis,
        "kategori" => $kategori,
        "stok" => $stok
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Buku</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">

    <h1>Edit Data Buku</h1>
    <p>Silakan ubah informasi buku pada formulir berikut.</p>

    <?php if ($pesan_error !== ""): ?>
        <p class="pesan-error">
            <?= htmlspecialchars($pesan_error) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="edit.php">

        <input
            type="hidden"
            name="kode_lama"
            value="<?= htmlspecialchars($kode_lama) ?>"
        >

        <label>Kode Buku</label>
        <input
            type="text"
            name="kode"
            value="<?= htmlspecialchars((string)$buku_edit["kode"]) ?>"
            required
        >

        <label>Judul Buku</label>
        <input
            type="text"
            name="judul"
            value="<?= htmlspecialchars($buku_edit["judul"]) ?>"
            required
        >

        <label>Penulis</label>
        <input
            type="text"
            name="penulis"
            value="<?= htmlspecialchars($buku_edit["penulis"]) ?>"
            required
        >

        <label>Kategori</label>
        <select name="kategori" required>
            <option value="">-- Pilih Kategori --</option>

            <option value="Fiksi"
                <?= $buku_edit["kategori"] === "Fiksi" ? "selected" : "" ?>>
                Fiksi
            </option>

            <option value="Nonfiksi"
                <?= $buku_edit["kategori"] === "Nonfiksi" ? "selected" : "" ?>>
                Nonfiksi
            </option>

            <option value="Pelajaran"
                <?= $buku_edit["kategori"] === "Pelajaran" ? "selected" : "" ?>>
                Pelajaran
            </option>
        </select>

        <label>Stok Buku</label>
        <input
            type="number"
            name="stok"
            min="0"
            value="<?= htmlspecialchars((string)$buku_edit["stok"]) ?>"
            required
        >

        <button type="submit">Simpan Perubahan</button>
        <a href="index.php">Batal</a>

    </form>

</div>

</body>
</html>
