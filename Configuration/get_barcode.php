<?php
header('Content-Type: application/json');

include '../Configuration/config.php';

// ========================
// VALIDASI BARCODE
// ========================
if (!isset($_GET['barcode']) || empty($_GET['barcode'])) {

    echo json_encode([
        "status"  => "error",
        "message" => "Barcode tidak disertakan"
    ]);

    exit;
}

$barcode = mysqli_real_escape_string($conn, trim($_GET['barcode']));

// ========================
// QUERY BARANG
// ========================
$sql = "
SELECT 
    b.*,

    l.nama_lokasi,
    k.nama_kategori,
    s.nama_sumber

FROM barang b

LEFT JOIN lokasi l 
    ON b.id_lokasi = l.id_lokasi

LEFT JOIN kategori k 
    ON b.id_kategori = k.id_kategori

LEFT JOIN sumber_pengadaan s
    ON b.id_sumber_pengadaan = s.id_sumber_pengadaan

WHERE b.barcode = '$barcode'

LIMIT 1
";

$query = mysqli_query($conn, $sql);

// ========================
// ERROR QUERY
// ========================
if (!$query) {

    echo json_encode([
        "status"  => "error",
        "message" => "Database Error: " . mysqli_error($conn)
    ]);

    exit;
}

// ========================
// BARANG TIDAK DITEMUKAN
// ========================
if (mysqli_num_rows($query) == 0) {

    echo json_encode([
        "status"  => "error",
        "message" => "Barang tidak ditemukan"
    ]);

    exit;
}

$data = mysqli_fetch_assoc($query);

// ========================
// CEK STATUS BARANG
// ========================
$statusBarang = strtolower(trim($data['status'] ?? ''));

if ($statusBarang != 'aktif') {

    echo json_encode([
        "status"   => "inactive",
        "inactive" => true,
        "message"  => "Barang sudah tidak aktif"
    ]);

    exit;
}

// ========================
// FOTO BASE64
// ========================
$foto_base64 = "";

if (!empty($data['foto'])) {
    $foto_base64 = base64_encode($data['foto']);
}

// ========================
// RESPONSE SUCCESS
// ========================
echo json_encode([

    "status"  => "success",
    "success" => true,

    "id"      => $data['id'],
    "nama"    => $data['nama'],
    "barcode" => $data['barcode'],

    "stok"    => $data['stok'],
    "kondisi" => $data['kondisi'],

    "status_barang" => $data['status'],

    // KATEGORI
    "id_kategori" => $data['id_kategori'],
    "kategori"    => $data['nama_kategori'] ?? '-',

    // LOKASI
    "id_lokasi" => $data['id_lokasi'],
    "lokasi"    => $data['nama_lokasi'] ?? 'Tidak diketahui',

    // SUMBER
    "id_sumber_pengadaan" => $data['id_sumber_pengadaan'],
    "sumber_pengadaan"    => $data['nama_sumber'] ?? '-',

    // FOTO
    "foto" => $foto_base64
]);

exit;
?>