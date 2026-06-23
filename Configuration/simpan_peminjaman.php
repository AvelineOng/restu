<?php

include '../Configuration/config.php';

$id_barang = $_POST['id_barang'];
$id_users = $_POST['id_users'];
$nama = $_POST['nama_peminjam'];
$keperluan = $_POST['keperluan'];
$tgl_kembali = $_POST['batas_kembali'];

// VALIDASI BARANG BELUM DISCAN
if (empty($id_barang)) {
    echo "
    <script>
        alert('Barang belum terdeteksi, scan barang terlebih dahulu!');
        window.history.back();
    </script>
    ";
    exit;
}

$query = mysqli_query($conn,"INSERT INTO peminjaman 
(id_barang,id_users,nama_peminjam,keperluan,batas_kembali)
VALUES
('$id_barang','$id_users','$nama','$keperluan','$tgl_kembali')");

header("Location: ../index.php?page=peminjaman");

?>