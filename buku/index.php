
<?php
require_once "../koneksi.php";

// Daftar kategori buku
$kategori = ["Semua", "Fiksi", "Nonfiksi", "Pelajaran"];

$pesan_error = "";
$pesan_berhasil = isset($_GET["berhasil"]);
$pesan_hapus = $_GET["status"] ?? "";

// Proses tambah buku
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $kode = strtoupper(trim($_POST["kode"] ?? ""));
    $judul = trim($_POST["judul"] ?? "");
    $penulis = trim($_POST["penulis"] ?? "");
    $kategori_baru = $_POST["kategori"] ?? "";
    $stok = $_POST["stok"] ?? "";

    if (
        $kode == "" ||
        $judul == "" ||
        $penulis == "" ||
        $kategori_baru == "" ||
        $stok === ""
    ) {
        $pesan_error = "Semua kolom wajib diisi.";

    } elseif (!in_array(
        $kategori_baru,
        ["Fiksi", "Nonfiksi", "Pelajaran"],
        true
    )) {
        $pesan_error = "Kategori buku tidak valid.";

    } elseif (
        filter_var($stok, FILTER_VALIDATE_INT) === false ||
        (int)$stok < 0
    ) {
        $pesan_error = "Stok harus berupa angka nol atau lebih.";

    } else {
        try {
            $sql = "INSERT INTO buku
                    (kode, judul, penulis, kategori, stok)
                    VALUES
                    (:kode, :judul, :penulis, :kategori, :stok)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":kode" => $kode,
                ":judul" => $judul,
                ":penulis" => $penulis,
                ":kategori" => $kategori_baru,
                ":stok" => (int)$stok
            ]);

            header("Location: index.php?berhasil=1");
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() == "23000") {
                $pesan_error = "Kode buku sudah digunakan.";
            } else {
                $pesan_error = "Gagal menyimpan data buku.";
            }
        }
    }
}

// Mengambil kategori dari URL
$kategori_dipilih = $_GET["kategori"] ?? "Semua";

if (!in_array($kategori_dipilih, $kategori, true)) {
    $kategori_dipilih = "Semua";
}

// Mengambil kata kunci pencarian
$kata_kunci = trim($_GET["kata_kunci"] ?? "");

// Menyiapkan query daftar buku
$sql = "SELECT * FROM buku WHERE 1=1";
$params = [];

// Filter kategori
if ($kategori_dipilih != "Semua") {
    $sql .= " AND kategori = :kategori";
    $params[":kategori"] = $kategori_dipilih;
}

// Pencarian judul atau penulis
if ($kata_kunci != "") {
    $sql .= " AND (judul LIKE :kata_judul
              OR penulis LIKE :kata_penulis)";

    $params[":kata_judul"] = "%" . $kata_kunci . "%";
    $params[":kata_penulis"] = "%" . $kata_kunci . "%";
}

$sql .= " ORDER BY kode ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$buku_tampil = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku Perpustakaan</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<header>
    <h1>SISTEM INFORMASI PERPUSTAKAAN</h1>
    <p>SD Negeri Ngadirejo 2 Kota Kediri</p>
</header>

<nav>
    <a href="../index.php">Beranda</a>
    <a href="index.php">Data Buku</a>
</nav>

<main>

    <section class="welcome">
        <h2>Data Koleksi Buku</h2>
        <p>Halaman untuk melihat koleksi buku perpustakaan sekolah.</p>
    </section>


<section class="informasi">

    <h2>Tambah Buku Baru</h2>

    <?php if ($pesan_error != "") { ?>
        <p class="pesan-error">
            <?php echo htmlspecialchars($pesan_error); ?>
        </p>
    <?php } ?>

    <?php if ($pesan_berhasil) { ?>
        <p class="pesan-sukses">
            Buku berhasil ditambahkan!
        </p>
    <?php } ?>

    <form method="POST" action="index.php">

        <p>
            <label>Kode Buku</label><br>
            <input type="text" name="kode"
                   placeholder="Contoh: BK007" required>
        </p>

        <p>
            <label>Judul Buku</label><br>
            <input type="text" name="judul"
                   placeholder="Masukkan judul buku" required>
        </p>

        <p>
            <label>Nama Penulis</label><br>
            <input type="text" name="penulis"
                   placeholder="Masukkan nama penulis" required>
        </p>

        <p>
            <label>Kategori Buku</label><br>
            <select name="kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="Fiksi">Fiksi</option>
                <option value="Nonfiksi">Nonfiksi</option>
                <option value="Pelajaran">Pelajaran</option>
            </select>
        </p>

        <p>
            <label>Jumlah Stok</label><br>
            <input type="number" name="stok"
                   min="0" placeholder="Masukkan stok buku" required>
        </p>

        <button type="submit">Simpan Buku</button>

    </form>

</section>

    <section class="informasi">
        <h2>Filter Kategori Buku</h2>

        
<form method="GET" action="index.php">

    <label for="kata_kunci">Cari Buku:</label>

    <input
        type="text"
        name="kata_kunci"
        id="kata_kunci"
        placeholder="Masukkan judul atau nama penulis"
        value="<?php echo htmlspecialchars($kata_kunci); ?>"
    >

    <label for="kategori">Kategori:</label>

    <select name="kategori" id="kategori">

        <?php foreach ($kategori as $pilihan) { ?>

            <option
                value="<?php echo htmlspecialchars($pilihan); ?>"
                <?php
                if ($kategori_dipilih == $pilihan) {
                    echo "selected";
                }
                ?>
            >
                <?php echo htmlspecialchars($pilihan); ?>
            </option>

        <?php } ?>

    </select>

    <button type="submit">Cari Buku</button>

    <a href="index.php" class="tombol-reset">Reset</a>

</form>

    </section>

    <section class="informasi">

<?php if ($pesan_hapus == "hapus") { ?>

    <p class="pesan-sukses">
        Data buku berhasil dihapus.
    </p>

<?php } elseif ($pesan_hapus == "gagal") { ?>

    <p class="pesan-error">
        Data buku gagal dihapus atau tidak ditemukan.
    </p>

<?php } elseif ($pesan_hapus == "terkait") { ?>

    <p class="pesan-error">
        Buku tidak dapat dihapus karena sudah memiliki riwayat peminjaman.
    </p>

<?php } ?>

<?php if (($_GET["status"] ?? "") == "edit") { ?>

    <p class="pesan-sukses">
        Data buku berhasil diperbarui.
    </p>

<?php } ?>

        <h2>Daftar Buku</h2>

        <p>
            Kategori dipilih:
            <strong><?php echo htmlspecialchars($kategori_dipilih); ?></strong>
        </p>

        <div class="tabel-container">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Buku</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (count($buku_tampil) > 0) { ?>

                        <?php $no = 1; ?>

                        <?php foreach ($buku_tampil as $buku) { ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($buku["kode"]); ?></td>
                                <td><?php echo htmlspecialchars($buku["judul"]); ?></td>
                                <td><?php echo htmlspecialchars($buku["penulis"]); ?></td>
                                <td><?php echo htmlspecialchars($buku["kategori"]); ?></td>
                                <td><?php echo htmlspecialchars((string)$buku["stok"]); ?></td>
                                
<td>
    <a href="edit.php?kode=<?= urlencode($buku["kode"]) ?>"
       class="tombol-edit">Edit</a>

    <form action="hapus.php" method="POST"
          onsubmit="return confirm('Yakin ingin menghapus buku ini?');">
        <input type="hidden" name="kode"
               value="<?= htmlspecialchars($buku["kode"]) ?>">
        <button type="submit" class="tombol-hapus">Hapus</button>
    </form>
</td>

                            </tr>
                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="7">Data buku tidak ditemukan.</td>
                        </tr>

                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>

</main>

<footer>
    &copy; <?php echo date("Y"); ?> SD Negeri Ngadirejo 2 Kota Kediri
</footer>

</body>
</html>
