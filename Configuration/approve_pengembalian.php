<?php
include 'config.php';

$id = $_GET['id'];
$status = $_GET['status'];

// update approval di pengembalian
mysqli_query($conn, "
UPDATE pengembalian 
SET approval='$status'
WHERE id_pengembalian='$id'
");

// kalau di-approve → update peminjaman + stok
if($status == 'approved'){

    // ambil data dulu
    $data = mysqli_fetch_assoc(mysqli_query($conn,"
        SELECT p.id_barang, k.id_peminjaman
        FROM pengembalian k
        JOIN peminjaman p ON k.id_peminjaman = p.id_peminjaman
        WHERE k.id_pengembalian = '$id'
    "));

    // update peminjaman
    mysqli_query($conn,"
    UPDATE peminjaman
    SET status='Dikembalikan'
    WHERE id_peminjaman='".$data['id_peminjaman']."'
    ");

    // update stok barang (tambah 1)
    mysqli_query($conn,"
    UPDATE barang
    SET stok = stok + 1
    WHERE id='".$data['id_barang']."'
    ");
}

header("Location: ../index.php?page=pengembalian");