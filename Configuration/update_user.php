<?php
session_start();

require_once 'config.php';

// =======================
// VALIDASI METHOD
// =======================
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: ../index.php?page=manage_user");
    exit;
}

// =======================
// AMBIL DATA
// =======================
$id    = $_POST['id'];
$nama  = trim($_POST['nama']);
$email = trim($_POST['email']);
$role  = trim($_POST['role']);

// =======================
// VALIDASI INPUT
// =======================
if (
    empty($id) ||
    empty($nama) ||
    empty($email) ||
    empty($role)
) {

    $_SESSION['notif'] = [
        'icon'  => 'warning',
        'title' => 'Data Belum Lengkap',
        'text'  => 'Semua field wajib diisi!'
    ];

    header("Location: ../index.php?page=manage_user");
    exit;
}

// =======================
// VALIDASI EMAIL
// =======================
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $_SESSION['notif'] = [
        'icon'  => 'error',
        'title' => 'Email Tidak Valid',
        'text'  => 'Format email tidak sesuai!'
    ];

    header("Location: ../index.php?page=manage_user");
    exit;
}

// =======================
// CEK EMAIL SUDAH ADA
// =======================
// id_users != ?
// agar email milik sendiri tetap bisa dipakai
// =======================

$cek = $conn->prepare("
    SELECT id_users 
    FROM users 
    WHERE email = ?
    AND id_users != ?
");

$cek->bind_param("si", $email, $id);
$cek->execute();

$result = $cek->get_result();

if ($result->num_rows > 0) {

    $_SESSION['notif'] = [
        'icon'  => 'error',
        'title' => 'Email Sudah Digunakan',
        'text'  => 'Gunakan email lain!'
    ];

    header("Location: ../index.php?page=manage_user");
    exit;
}

// =======================
// UPDATE USER
// =======================
$stmt = $conn->prepare("
    UPDATE users 
    SET 
        nama = ?,
        email = ?,
        role = ?
    WHERE id_users = ?
");

$stmt->bind_param(
    "sssi",
    $nama,
    $email,
    $role,
    $id
);

$update = $stmt->execute();

// =======================
// HASIL UPDATE
// =======================
if ($update) {

    $_SESSION['notif'] = [
        'icon'  => 'success',
        'title' => 'Berhasil',
        'text'  => 'Data user berhasil diperbarui!'
    ];

} else {

    $_SESSION['notif'] = [
        'icon'  => 'error',
        'title' => 'Gagal',
        'text'  => 'Terjadi kesalahan saat update user!'
    ];
}

header("Location: ../index.php?page=manage_user");
exit;
?>