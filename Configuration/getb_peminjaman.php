<?php
header('Content-Type: application/json');

include '../Configuration/config.php'; // Pastikan path ke config sudah benar

if (!isset($_GET['barcode'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Barcode tidak disertakan"
    ]);
    exit;
}

$barcode = mysqli_real_escape_string($conn, $_GET['barcode']);

// QUERY DENGAN JOIN UNTUK MENGAMBIL NAMA LOKASI & KATEGORI
$sql = "
    SELECT 
        b.id, 
        b.nama, 
        b.barcode, 
        b.status,
        b.stok,
        l.nama_lokasi,
        k.nama_kategori
    FROM barang b
    LEFT JOIN lokasi l ON b.id_lokasi = l.id_lokasi
    LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
    WHERE b.barcode = '$barcode'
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

if (mysqli_num_rows($query) > 0) {
    $data = mysqli_fetch_assoc($query);
    // CEK STATUS BARANG
    if (strtolower(trim($data['status'])) != 'aktif') {

        echo json_encode([
            "status" => "inactive",
            "inactive" => true,
            "message" => "Barang sudah tidak aktif"
        ]);

        exit;
    }
    // CEK STOK BARANG
    if ($data['stok'] <= 0) {

        echo json_encode([
            "status" => "stok_habis",
            "message" => "Stok barang habis, tidak bisa dipinjam!"
        ]);

        exit;
    }
    
    // Kirim response JSON ke Scanner
    echo json_encode([
        "status"  => "success",
        "id"      => $data['id'],
        "nama"    => $data['nama'],
        "barcode" => $data['barcode'],
        "lokasi"  => $data['nama_lokasi'] ?? 'Tidak diketahui', // Mengambil nama_lokasi dari hasil JOIN
        "kategori"=> $data['nama_kategori'] ?? '-'
    ]);
} else {
    echo json_encode([
        "status"  => "error",
        "message" => "Barang dengan barcode $barcode tidak ditemukan di database."
    ]);
}