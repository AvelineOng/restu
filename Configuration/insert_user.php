<?php
require_once 'config.php';

session_start();

// =======================
// VALIDASI REQUEST
// =======================
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: ../index.php?page=manage_user");
    exit;
}

// =======================
// AMBIL DATA FORM
// =======================
$nama     = trim($_POST['nama'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role     = trim($_POST['role'] ?? '');

// =======================
// VALIDASI INPUT
// =======================
if (
    empty($nama) ||
    empty($email) ||
    empty($password) ||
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
// VALIDASI PASSWORD
// =======================
if (strlen($password) < 3) {

    $_SESSION['notif'] = [
        'icon'  => 'warning',
        'title' => 'Password Terlalu Pendek',
        'text'  => 'Password minimal 3 karakter!'
    ];

    header("Location: ../index.php?page=manage_user");
    exit;
}

// =======================
// ESCAPE DATA
// =======================
$nama  = mysqli_real_escape_string($conn, $nama);
$email = mysqli_real_escape_string($conn, $email);
$role  = mysqli_real_escape_string($conn, $role);

// =======================
// CEK EMAIL SUDAH ADA
// =======================
$cekEmail = mysqli_query($conn, "
    SELECT id_users 
    FROM users
    WHERE email = '$email'
");

if (mysqli_num_rows($cekEmail) > 0) {

    $_SESSION['notif'] = [
        'icon'  => 'error',
        'title' => 'Email Sudah Digunakan',
        'text'  => 'Gunakan email lain untuk user baru!'
    ];

    header("Location: ../index.php?page=manage_user");
    exit;
}

// =======================
// CEK NAMA SUDAH ADA
// =======================
$cekNama = mysqli_query($conn, "
    SELECT id_users 
    FROM users
    WHERE nama = '$nama'
");

if (mysqli_num_rows($cekNama) > 0) {

    $_SESSION['notif'] = [
        'icon'  => 'warning',
        'title' => 'Nama Sudah Terdaftar',
        'text'  => 'Nama user tersebut sudah ada!'
    ];

    header("Location: ../index.php?page=manage_user");
    exit;
}

// =======================
// HASH PASSWORD
// =======================
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// =======================
// INSERT USER
// =======================
$stmt = $conn->prepare("
    INSERT INTO users (
        nama,
        email,
        password,
        role,
        status
    )
    VALUES (?, ?, ?, ?, 'aktif')
");

$stmt->bind_param(
    "ssss",
    $nama,
    $email,
    $password_hash,
    $role
);

$insert = $stmt->execute();

// =======================
// HASIL INSERT
// =======================
if ($insert) {

    $_SESSION['notif'] = [
        'icon'  => 'success',
        'title' => 'Berhasil',
        'text'  => 'User berhasil ditambahkan!'
    ];

} else {

    $_SESSION['notif'] = [
        'icon'  => 'error',
        'title' => 'Gagal',
        'text'  => 'Terjadi kesalahan saat menambahkan user!'
    ];

}

$stmt->close();

header("Location: ../index.php?page=manage_user");
exit;
?>