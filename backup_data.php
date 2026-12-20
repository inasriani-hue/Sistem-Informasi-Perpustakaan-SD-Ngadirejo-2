<?php
session_start();

// Membuat folder backup jika belum tersedia
$folder_backup = __DIR__ . "/backup";

if (!is_dir($folder_backup)) {
    mkdir($folder_backup, 0777, true);
}

// Menyiapkan nama file berdasarkan tanggal dan waktu
$nama_file = "backup_" . date("Y-m-d_H-i-s") . ".json";
$lokasi_file = $folder_backup . "/" . $nama_file;

// Mengambil seluruh data Session
$data_backup = [
    "waktu_backup" => date("Y-m-d H:i:s"),
    "data_session" => $_SESSION
];

// Mengubah data menjadi format JSON
$json = json_encode(
    $data_backup,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);

// Menyimpan file backup
if ($json !== false && file_put_contents($lokasi_file, $json) !== false) {
    echo "<h2>Backup Berhasil!</h2>";
    echo "<p>Data PHP Session berhasil dicadangkan.</p>";
    echo "<p>Nama file: " . htmlspecialchars($nama_file) . "</p>";
    echo "<p>Lokasi: folder backup pada proyek perpustakaan.</p>";
    echo "<p>Jumlah data Session: " . count($_SESSION) . " kelompok data.</p>";
} else {
    echo "<h2>Backup Gagal!</h2>";
    echo "<p>Silakan periksa izin folder proyek.</p>";
}
?>
