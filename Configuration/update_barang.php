<?php
include '../Configuration/config.php';

$id       = $_POST['id'];
$nama     = $_POST['nama'];
$kategori = $_POST['id_kategori'];
$tahun    = $_POST['tahun']; // TAMBAHKAN INI
$stok     = (int)$_POST['stok'];
$kondisi  = $_POST['kondisi'];
$sumber_pengadaan = $_POST['id_sumber_pengadaan'];
$lokasi   = $_POST['id_lokasi'];

// ============================
// JIKA UPDATE DENGAN FOTO
// ============================
if (!empty($_FILES['foto']['tmp_name'])) {

    $foto = file_get_contents($_FILES['foto']['tmp_name']);

    // Tambahkan kolom 'tahun' di query
    $stmt = $conn->prepare("UPDATE barang SET 
        nama=?,
        id_kategori=?,
        tahun=?, 
        stok=?,
        kondisi=?,
        id_sumber_pengadaan=?,
        id_lokasi=?,
        foto=?
        WHERE id=?");

    // Sesuaikan bind_param (tambah "s" untuk tahun di urutan ke-3)
    $stmt->bind_param("sssissssi",
        $nama,
        $kategori,
        $tahun,
        $stok,
        $kondisi,
        $sumber_pengadaan,
        $lokasi,
        $foto,
        $id
    );

// ============================
// JIKA TANPA UPDATE FOTO
// ============================
} else {

    // Tambahkan kolom 'tahun' di query
    $stmt = $conn->prepare("UPDATE barang SET 
        nama=?,
        id_kategori=?,
        tahun=?,
        stok=?,
        kondisi=?,
        id_sumber_pengadaan=?,
        id_lokasi=?
        WHERE id=?");

    // Sesuaikan bind_param (tambah "s" untuk tahun)
    $stmt->bind_param("sssisssi",
        $nama,
        $kategori,
        $tahun,
        $stok,
        $kondisi,
        $sumber_pengadaan,
        $lokasi,
        $id
    );
}

// ============================
// EKSEKUSI
// ============================
if ($stmt->execute()) {
    // Gunakan parameter status=updated untuk notifikasi sukses
    header("Location: /restu/index.php?page=data_barang&status=success");
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
exit;
?>