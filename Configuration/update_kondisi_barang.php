<?php
include 'config.php';
require_once __DIR__ . '/auth.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pengembalian = $_POST['id_pengembalian'];
    $id_barang = $_POST['id_barang'];
    $kondisi_baru = $_POST['kondisi'];

    // 1. Update di tabel Pengembalian
    $update_pengembalian = mysqli_query($conn, "UPDATE pengembalian SET kondisi_barang = '$kondisi_baru' WHERE id_pengembalian = '$id_pengembalian'");

    // 2. Update di tabel Barang Utama agar kondisi barang terbaru tercatat
    $update_barang = mysqli_query($conn, "UPDATE barang SET kondisi = '$kondisi_baru' WHERE id = '$id_barang'");

    if ($update_pengembalian && $update_barang) {
        // Kembali ke halaman data pengembalian dengan status sukses
        header("Location: ../index.php?page=laporan_pengembalian&status=updated");
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($conn);
    }
}
?>