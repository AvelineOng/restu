<?php
include '../Configuration/config.php';

$id = $_POST['id'];
$sumber = $_POST['sumber_pengadaan'];

// Ubah id_sumber menjadi id_sumber_pengadaan sesuai dengan struktur tabel Anda
mysqli_query($conn, "UPDATE sumber_pengadaan SET nama_sumber='$sumber' WHERE id_sumber_pengadaan='$id'");

header("Location: ../index.php?page=master_data");
exit(); // Selalu tambahkan exit setelah header location
?>