<?php
include '../Configuration/config.php';

$nama         = $_POST['nama'];
$id_kategori  = $_POST['id_kategori'];
$tahun        = $_POST['tahun']; 
$stok         = $_POST['stok'];
$kondisi      = $_POST['kondisi'];
$id_sumber    = $_POST['id_sumber_pengadaan'];
$id_lokasi    = $_POST['id_lokasi'];
$barcode      = $_POST['barcode'];
$barcodeImg   = $_POST['barcode_image'];

$foto = addslashes(file_get_contents($_FILES['foto']['tmp_name']));

$sql = "INSERT INTO barang 
(nama, id_kategori, tahun,  stok, kondisi, id_sumber_pengadaan, id_lokasi, barcode, foto, barcode_image)
VALUES 
(
'$nama',
'$id_kategori',
'$tahun',
'$stok',
'$kondisi',
'$id_sumber',
'$id_lokasi',
'$barcode',
'$foto',
'$barcodeImg'
)";


$result = mysqli_query($conn, $sql);

if ($result) {
    header("Location: /restu/index.php?page=data_barang&status=success");
} else {

    if (mysqli_errno($conn) == 1062) {
        header("Location: /restu/index.php?page=data_barang&status=duplicate");
    } else {
        header("Location: /restu/index.php?page=data_barang&status=error");
    }
}

exit;
?>
