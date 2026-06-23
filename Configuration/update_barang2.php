<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/check_role.php';
require_once __DIR__ . '/config.php';

// Cek hak akses
checkRole(['admin', 'tata_usaha']);

// Ambil data dari form modal scanner
// Perhatikan: di HTML Anda menggunakan name="kategori"
$id               = $_POST['id'];
$nama             = $_POST['nama'];
$kategori         = $_POST['kategori']; // Disesuaikan dengan name="kategori" di HTML
$stok             = (int)$_POST['stok'];
$kondisi          = $_POST['kondisi'];
$sumber_pengadaan = $_POST['id_sumber_pengadaan'];
$lokasi           = $_POST['id_lokasi'];

// Proses Update
// Kita tidak menyertakan foto di sini karena di modal scanner Anda tidak ada input file foto
$stmt = $conn->prepare("UPDATE barang SET 
    nama=?, 
    id_kategori=?, 
    stok=?, 
    kondisi=?, 
    id_sumber_pengadaan=?, 
    id_lokasi=? 
    WHERE id=?");

// "ssisssi" -> string, string, integer, string, string, string, integer
$stmt->bind_param("ssisssi", 
    $nama, 
    $kategori, 
    $stok, 
    $kondisi, 
    $sumber_pengadaan, 
    $lokasi, 
    $id
);

if ($stmt->execute()) {
    // Berhasil, kembalikan ke halaman scanner dengan status sukses
    header("Location: /restu/index.php?page=scan_barcode&status=updated");
} else {
    // Gagal
    echo "Error saat mengupdate data: " . $stmt->error;
}

$stmt->close();
$conn->close();
exit;