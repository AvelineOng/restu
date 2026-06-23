<?php
session_start();
require '../Configuration/config.php';

// Validasi input
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if (empty($email) || empty($password)) {
    $_SESSION['error'] = "Email dan password harus diisi";
    header("Location: ../Registrasi/login.php");
    exit;
}

// Validasi format email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = "Format email tidak valid";
    header("Location: ../Registrasi/login.php");
    exit;
}

// Query database dengan escaped string
$email_safe = mysqli_real_escape_string($conn, $email);
$query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email_safe'");

if (!$query) {
    $_SESSION['error'] = "Kesalahan database: " . mysqli_error($conn);
    header("Location: ../Registrasi/login.php");
    exit;
}

$user = mysqli_fetch_assoc($query);

if($user){

    // CEK STATUS USER
    if($user['status'] == 'nonaktif'){

        $_SESSION['error'] = "Akun anda telah dinonaktifkan";
        header("Location: ../Registrasi/login.php");
        exit;
    }

    // CEK PASSWORD
    if(password_verify($password, $user['password'])){

        $_SESSION['login'] = true;
        $_SESSION['id_users'] = $user['id_users'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        if($user['role'] == 'admin'){
            header("Location: ../index.php?page=dashboard");
        }
        elseif($user['role'] == 'tata_usaha'){
            header("Location: ../index.php?page=dashboard");
        }
        elseif($user['role'] == 'guru'){
            header("Location: ../index.php?page=dashboard1");
        }
        elseif($user['role'] == 'kepala_sekolah'){
            header("Location: ../index.php?page=dashboard2");
        }

        exit;

    } else {

        $_SESSION['error'] = "Email atau password salah";
        header("Location: ../Registrasi/login.php");
        exit;
    }

} else {

    $_SESSION['error'] = "Email atau password salah";
    header("Location: ../Registrasi/login.php");
    exit;
}