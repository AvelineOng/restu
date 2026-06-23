<?php
header('Content-Type: application/json');
include 'config.php'; 

if (!isset($_GET['barcode'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Barcode tidak disertakan"
    ]);
    exit;
}

$barcode = mysqli_real_escape_string($conn, $_GET['barcode']);

// --- PERUBAHAN DI SINI: Tambahkan b.kondisi ---
$sql = "
    SELECT 
        b.id AS id_barang,
        b.nama AS nama_barang,
        b.barcode,
        b.kondisi, -- Ambil kondisi dari tabel barang
        l.nama_lokasi,
        p.id_peminjaman,
        p.nama_peminjam,
        p.status,
        p.approval
    FROM barang b
    INNER JOIN peminjaman p ON b.id = p.id_barang
    LEFT JOIN lokasi l ON b.id_lokasi = l.id_lokasi
    WHERE b.barcode = '$barcode'
    AND p.status = 'Dipinjam'
    AND p.approval = 'approved'
    ORDER BY p.tanggal_pinjam DESC 
    LIMIT 1
";

$query = mysqli_query($conn, $sql);

if (!$query) {
    echo json_encode([
        "status" => "error",
        "message" => "Database Error: " . mysqli_error($conn)
    ]);
    exit;
}

$data = mysqli_fetch_assoc($query);

if ($data) {
    echo json_encode([
        "status" => "success",
        "id" => $data['id_barang'],
        "nama" => $data['nama_barang'],
        "lokasi" => $data['nama_lokasi'] ?? 'Tidak diketahui',
        "barcode" => $data['barcode'],
        "kondisi" => $data['kondisi'], // --- PERUBAHAN DI SINI: Kirim kondisi ke JS ---
        "id_peminjaman" => $data['id_peminjaman'],
        "nama_peminjam" => $data['nama_peminjam']
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Barang tidak ditemukan atau sudah dikembalikan."
    ]);
}