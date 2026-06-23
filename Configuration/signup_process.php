<?php
session_start();
require '../Configuration/config.php';

// Validasi input
$nama     = isset($_POST['nama']) ? trim($_POST['nama']) : '';
$email    = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$role     = isset($_POST['role']) ? $_POST['role'] : 'user';

// Validasi ketersediaan field
if (empty($nama) || empty($email) || empty($password)) {
    $_SESSION['error'] = "Semua field harus diisi";
    header("Location: ../Registrasi/signup.php");
    exit;
}

// Validasi format email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = "Format email tidak valid";
    header("Location: ../Registrasi/signup.php");
    exit;
}

// Validasi panjang password
if (strlen($password) < 6) {
    $_SESSION['error'] = "Password minimal 6 karakter";
    header("Location: ../Registrasi/signup.php");
    exit;
}

// Cek email sudah terdaftar
$email_safe = mysqli_real_escape_string($conn, $email);
$cek = mysqli_query($conn, "SELECT id FROM users WHERE email='$email_safe'");
if (mysqli_num_rows($cek) > 0) {
    $_SESSION['error'] = "Email sudah terdaftar";
    header("Location: ../Registrasi/signup.php");
    exit;
}

// Hash password
$hash = password_hash($password, PASSWORD_DEFAULT);

// Insert data dengan escaped strings
$nama_safe = mysqli_real_escape_string($conn, $nama);

$query = mysqli_query($conn, "
    INSERT INTO users (nama, email, password, role)
    VALUES ('$nama_safe', '$email_safe', '$hash', '$role')
");

if ($query) {
    $_SESSION['success'] = "Akun berhasil dibuat, silakan login";
    header("Location: ../Registrasi/login.php");
} else {
    $_SESSION['error'] = "Gagal mendaftar: " . mysqli_error($conn);
    header("Location: ../Registrasi/signup.php");
}
