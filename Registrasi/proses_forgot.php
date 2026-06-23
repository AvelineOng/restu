<?php
session_start();
require '../Configuration/config.php';

$email = $_POST['email'];

// cek email ada atau tidak
$query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
$data = mysqli_fetch_assoc($query);

if($data){
    // password baru random
    $new_password = rand(100000,999999);

    // hash password
    $hash = password_hash($new_password, PASSWORD_DEFAULT);

    mysqli_query($conn, "UPDATE users SET password='$hash' WHERE email='$email'");

    $_SESSION['success'] = "Password baru: $new_password";
    header("Location: login.php");
}else{
    $_SESSION['error'] = "Email tidak ditemukan!";
    header("Location: forgot_password.php");
}