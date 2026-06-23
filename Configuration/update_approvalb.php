<?php
include __DIR__ . '/config.php';

$id = $_GET['id'];        // ini id_pengembalian
$status = $_GET['status'];

// 🔥 ambil data yang BENAR
$data = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT p.id_barang, p.id_peminjaman, k.approval 
FROM pengembalian k
JOIN peminjaman p ON k.id_peminjaman = p.id_peminjaman
WHERE k.id_pengembalian = '$id'
"));

$id_barang      = $data['id_barang'];
$id_peminjaman  = $data['id_peminjaman'];
$old_status     = $data['approval'];

// 🔥 update approval (FIX)
mysqli_query($conn, "
UPDATE pengembalian 
SET approval = '$status' 
WHERE id_pengembalian = '$id'
");

// ==========================
// LOGIKA STOK
// ==========================

// pending → approved
if ($status == 'approved' && $old_status != 'approved') {
    mysqli_query($conn, "
    UPDATE barang 
    SET stok = stok + 1
    WHERE id = '$id_barang'
    ");
}

// approved → pending/rejected
if ($old_status == 'approved' && $status != 'approved') {
    mysqli_query($conn, "
    UPDATE barang 
    SET stok = stok - 1
    WHERE id = '$id_barang'
    ");
}

// ==========================
// 🔥 UPDATE PEMINJAMAN (INI YANG KAMU MAKSUD)
// ==========================

if ($status == 'approved') {
    mysqli_query($conn, "
    UPDATE peminjaman 
    SET status='Dikembalikan'
    WHERE id_peminjaman = '$id_peminjaman'
    ");
}

// optional (biar konsisten)
if ($old_status == 'approved' && $status != 'approved') {
    mysqli_query($conn, "
    UPDATE peminjaman 
    SET status='Dipinjam'
    WHERE id_peminjaman = '$id_peminjaman'
    ");
}

header("Location: ../index.php?page=laporan_pengembalian");
exit;
?>