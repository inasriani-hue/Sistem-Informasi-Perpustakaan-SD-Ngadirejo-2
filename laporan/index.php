<?php
require_once __DIR__ . "/../koneksi.php";

$jenis = $_GET['jenis'] ?? 'buku';
$tanggal_awal = $_GET['tanggal_awal'] ?? '';
$tanggal_akhir = $_GET['tanggal_akhir'] ?? '';
$kelas = $_GET['kelas'] ?? '';
$cari = trim($_GET['cari'] ?? '');
$export = $_GET['export'] ?? '';

$judul_laporan = [
    'buku' => 'Laporan Data Buku',
    'anggota' => 'Laporan Data Anggota',
    'peminjaman' => 'Laporan Peminjaman',
    'pengembalian' => 'Laporan Pengembalian',
    'kunjungan' => 'Laporan Kunjungan'
];

if (!isset($judul_laporan[$jenis])) {
    $jenis = 'buku';
}

$judul = $judul_laporan[$jenis];
$sql = "";
$params = [];
$kolom = [];

if ($jenis === 'buku') {
    $sql = "SELECT kode AS kode_buku, judul, penulis, kategori, stok
            FROM buku WHERE 1=1";

    if ($cari !== '') {
        $sql .= " AND (kode LIKE :cari OR judul LIKE :cari
                   OR penulis LIKE :cari OR kategori LIKE :cari)";
        $params[':cari'] = "%$cari%";
    }

    $kolom = ['Kode Buku', 'Judul Buku', 'Penulis', 'Kategori', 'Stok'];

} elseif ($jenis === 'anggota') {
    $sql = "SELECT id, nama, kelas, jenis_kelamin, alamat
            FROM anggota WHERE 1=1";

    if ($kelas !== '') {
        $sql .= " AND kelas = :kelas";
        $params[':kelas'] = $kelas;
    }

    if ($cari !== '') {
        $sql .= " AND (id LIKE :cari OR nama LIKE :cari)";
        $params[':cari'] = "%$cari%";
    }

    $kolom = ['ID Anggota', 'Nama', 'Kelas', 'Jenis Kelamin', 'Alamat'];

} elseif ($jenis === 'peminjaman') {
    $sql = "SELECT p.id_peminjaman, a.nama, a.kelas,
                   b.kode, b.judul, p.tanggal_pinjam,
                   p.tanggal_kembali, p.status
            FROM peminjaman p
            LEFT JOIN anggota a ON p.id_anggota = a.id
            LEFT JOIN buku b ON p.kode_buku = b.kode
            WHERE 1=1";

    if ($tanggal_awal !== '') {
        $sql .= " AND p.tanggal_pinjam >= :awal";
        $params[':awal'] = $tanggal_awal;
    }

    if ($tanggal_akhir !== '') {
        $sql .= " AND p.tanggal_pinjam <= :akhir";
        $params[':akhir'] = $tanggal_akhir;
    }

    if ($kelas !== '') {
        $sql .= " AND a.kelas = :kelas";
        $params[':kelas'] = $kelas;
    }

    if ($cari !== '') {
        $sql .= " AND (a.nama LIKE :cari OR b.judul LIKE :cari
                   OR p.id_peminjaman LIKE :cari)";
        $params[':cari'] = "%$cari%";
    }

    $kolom = ['ID Peminjaman', 'Nama Anggota', 'Kelas',
              'Kode Buku', 'Judul Buku', 'Tanggal Pinjam',
              'Rencana Kembali', 'Status'];

} elseif ($jenis === 'pengembalian') {
    $sql = "SELECT r.id, p.id_peminjaman, a.nama, a.kelas,
                   b.kode, b.judul, r.tanggal_pengembalian
            FROM pengembalian r
            LEFT JOIN peminjaman p ON r.id_peminjaman = p.id_peminjaman
            LEFT JOIN anggota a ON p.id_anggota = a.id
            LEFT JOIN buku b ON p.kode_buku = b.kode
            WHERE 1=1";

    if ($tanggal_awal !== '') {
        $sql .= " AND r.tanggal_pengembalian >= :awal";
        $params[':awal'] = $tanggal_awal;
    }

    if ($tanggal_akhir !== '') {
        $sql .= " AND r.tanggal_pengembalian <= :akhir";
        $params[':akhir'] = $tanggal_akhir;
    }

    if ($kelas !== '') {
        $sql .= " AND a.kelas = :kelas";
        $params[':kelas'] = $kelas;
    }

    if ($cari !== '') {
        $sql .= " AND (a.nama LIKE :cari OR b.judul LIKE :cari
                   OR p.id_peminjaman LIKE :cari)";
        $params[':cari'] = "%$cari%";
    }

    $kolom = ['ID', 'ID Peminjaman', 'Nama Anggota', 'Kelas',
              'Kode Buku', 'Judul Buku', 'Tanggal Pengembalian'];

} elseif ($jenis === 'kunjungan') {
    $sql = "SELECT k.id, a.nama, a.kelas,
                   k.tanggal_kunjungan, k.waktu_kunjungan, k.keperluan
            FROM kunjungan k
            LEFT JOIN anggota a ON k.id_anggota = a.id
            WHERE 1=1";

    if ($tanggal_awal !== '') {
        $sql .= " AND k.tanggal_kunjungan >= :awal";
        $params[':awal'] = $tanggal_awal;
    }

    if ($tanggal_akhir !== '') {
        $sql .= " AND k.tanggal_kunjungan <= :akhir";
        $params[':akhir'] = $tanggal_akhir;
    }

    if ($kelas !== '') {
        $sql .= " AND a.kelas = :kelas";
        $params[':kelas'] = $kelas;
    }

    if ($cari !== '') {
        $sql .= " AND (a.nama LIKE :cari OR k.keperluan LIKE :cari)";
        $params[':cari'] = "%$cari%";
    }

    $kolom = ['ID', 'Nama Anggota', 'Kelas',
              'Tanggal Kunjungan', 'Waktu', 'Keperluan'];
}

if ($jenis === 'buku') {
    $sql .= " ORDER BY kode ASC";
} elseif ($jenis === 'anggota') {
    $sql .= " ORDER BY nama ASC";
} elseif ($jenis === 'peminjaman') {
    $sql .= " ORDER BY p.tanggal_pinjam DESC";
} elseif ($jenis === 'pengembalian') {
    $sql .= " ORDER BY r.tanggal_pengembalian DESC";
} else {
    $sql .= " ORDER BY k.tanggal_kunjungan DESC, k.waktu_kunjungan DESC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll(PDO::FETCH_NUM);

// Unduh laporan dalam format CSV yang dapat dibuka di Excel
if ($export === 'csv') {
    $nama_file = 'laporan_' . $jenis . '_' . date('Ymd_His') . '.csv';

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $nama_file . '"');

    $output = fopen('php://output', 'w');

    // BOM agar karakter Indonesia terbaca dengan baik di Excel
    fwrite($output, "\xEF\xBB\xBF");

    fputcsv($output, $kolom, ';');

    foreach ($data as $baris) {
        fputcsv($output, $baris, ';');
    }

    fclose($output);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Perpustakaan</title>

    <link rel="stylesheet" href="../style.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 25px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        h2 {
            color: #174a7e;
            margin-top: 0;
        }

        .filter {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin: 20px 0;
            align-items: end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        input, select {
            padding: 9px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button, .tombol {
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            color: white;
            display: inline-block;
            font-size: 14px;
        }

        .btn-filter { background: #1769aa; }
        .btn-excel { background: #16834a; }
        .btn-cetak { background: #e28a16; }
        .btn-kembali { background: #555; }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #174a7e;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f6fa;
        }

        .jumlah {
            margin-top: 15px;
            font-weight: bold;
            color: #174a7e;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .container {
                box-shadow: none;
                padding: 0;
            }

            .filter, .aksi, .btn-kembali {
                display: none !important;
            }

            th {
                background: #ddd !important;
                color: black !important;
            }

            table {
                font-size: 11px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>📊 Laporan Perpustakaan</h2>

    <p><strong>SD Negeri Ngadirejo 2 Kota Kediri</strong></p>

    <a href="../index.php" class="tombol btn-kembali">
        ← Kembali ke Dashboard
    </a>

    <hr>

    <form method="GET" class="filter">

        <div class="filter-group">
            <label>Jenis Laporan</label>
            <select name="jenis">
                <option value="buku" <?= $jenis == 'buku' ? 'selected' : '' ?>>Data Buku</option>
                <option value="anggota" <?= $jenis == 'anggota' ? 'selected' : '' ?>>Data Anggota</option>
                <option value="peminjaman" <?= $jenis == 'peminjaman' ? 'selected' : '' ?>>Peminjaman</option>
                <option value="pengembalian" <?= $jenis == 'pengembalian' ? 'selected' : '' ?>>Pengembalian</option>
                <option value="kunjungan" <?= $jenis == 'kunjungan' ? 'selected' : '' ?>>Kunjungan</option>
            </select>
        </div>

        <div class="filter-group">
            <label>Tanggal Awal</label>
            <input type="date" name="tanggal_awal"
                   value="<?= htmlspecialchars($tanggal_awal) ?>">
        </div>

        <div class="filter-group">
            <label>Tanggal Akhir</label>
            <input type="date" name="tanggal_akhir"
                   value="<?= htmlspecialchars($tanggal_akhir) ?>">
        </div>

        <div class="filter-group">
            <label>Kelas</label>
            <select name="kelas">
                <option value="">Semua Kelas</option>
                <?php
                $daftar_kelas = ['1', '2', '3', '4', '5', '6'];
                foreach ($daftar_kelas as $k):
                ?>
                    <option value="<?= $k ?>"
                        <?= $kelas == $k ? 'selected' : '' ?>>
                        Kelas <?= $k ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filter-group">
            <label>Pencarian</label>
            <input type="text" name="cari"
                   placeholder="Nama, judul, atau kode..."
                   value="<?= htmlspecialchars($cari) ?>">
        </div>

        <button type="submit" class="btn-filter">Tampilkan</button>

    </form>

    <div class="aksi">
        <a class="tombol btn-excel"
           href="?<?= htmlspecialchars(http_build_query([
               'jenis' => $jenis,
               'tanggal_awal' => $tanggal_awal,
               'tanggal_akhir' => $tanggal_akhir,
               'kelas' => $kelas,
               'cari' => $cari,
               'export' => 'csv'
           ])) ?>">
            ↓ Unduh Excel (CSV)
        </a>

        <button type="button" class="btn-cetak"
                onclick="window.print()">
            🖨 Cetak / Simpan PDF
        </button>
    </div>

    <h3><?= htmlspecialchars($judul) ?></h3>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <?php foreach ($kolom as $nama_kolom): ?>
                        <th><?= htmlspecialchars($nama_kolom) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>

            <tbody>
                <?php if (count($data) > 0): ?>
                    <?php foreach ($data as $nomor => $baris): ?>
                        <tr>
                            <td><?= $nomor + 1 ?></td>

                            <?php foreach ($baris as $nilai): ?>
                                <td>
                                    <?= htmlspecialchars((string)($nilai ?? '-')) ?>
                                </td>
                            <?php endforeach; ?>

                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?= count($kolom) + 1 ?>"
                            style="text-align:center;">
                            Belum ada data laporan.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <p class="jumlah">
        Jumlah data: <?= count($data) ?> baris
    </p>

</div>

</body>
</html>
