<?php
session_start();
include 'config.php';

$id = $_GET['id'];
$status = $_GET['status'];

$role = $_SESSION['role'];

// ==========================
// Ambil data lama
// ==========================
$query = mysqli_query($conn, "SELECT * FROM peminjaman WHERE id_peminjaman='$id'");
$data = mysqli_fetch_assoc($query);

$id_barang = $data['id_barang'];
$approval_lama = $data['approval'];
$status_barang = $data['status']; // Dipinjam / Dikembalikan

// ==========================
// CEK KHUSUS ROLE TU
// ==========================
if ($role == 'tata_usaha' && $approval_lama != 'pending') {
    echo "Approval sudah dikunci!";
    exit;
}

// ==========================
// CEK JIKA STATUS SAMA (biar tidak double update)
// ==========================
if ($approval_lama == $status) {
    header("Location: ../index.php?page=laporan_peminjaman");
    exit;
}

// ==========================
// UPDATE APPROVAL
// ==========================
mysqli_query($conn, "
UPDATE peminjaman 
SET approval='$status' 
WHERE id_peminjaman='$id'
");

// ==========================
// LOGIC STOK
// ==========================

// 🔥 Kalau di APPROVED → stok -1
if ($status == 'approved' && $approval_lama != 'approved') {

    mysqli_query($conn, "
    UPDATE barang 
    SET stok = stok - 1 
    WHERE id = '$id_barang' AND stok > 0
    ");
}
// 2. dari approved → jadi pending/rejected → stok +1
if ($approval_lama == 'approved' && $status != 'approved') {
    mysqli_query($conn, "
    UPDATE barang 
    SET stok = stok + 1 
    WHERE id = '$id_barang'
    ");
}

// 🔥 Kalau status barang DIKEMBALIKAN → stok +1
if ($status_barang == 'Dikembalikan') {

    mysqli_query($conn, "
    UPDATE barang 
    SET stok = stok + 1 
    WHERE id = '$id_barang'
    ");
}

header("Location: ../index.php?page=laporan_peminjaman");
exit;
?>