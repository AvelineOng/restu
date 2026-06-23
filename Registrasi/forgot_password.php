<?php
session_start();
require '../Configuration/config.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lupa Password</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>
    body {
        font-family: 'Segoe UI', sans-serif;
    }
</style>
</head>

<body class="bg-gradient-to-br from-green-100 to-green-200 min-h-screen flex items-center justify-center">

<div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-md">

    <!-- Judul -->
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-green-600">Lupa Password</h2>
        <p class="text-gray-500 text-sm">Masukkan email untuk reset password</p>
    </div>

    <!-- Alert -->
    <?php if (isset($_SESSION['error'])): ?>
        <div class="mb-4 p-3 bg-red-100 text-red-600 rounded-lg text-sm">
            <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg text-sm">
            <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <!-- Form -->
    <form action="../Registrasi/proses_forgot.php" method="POST" class="space-y-4">

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
            <input 
                type="email" 
                name="email" 
                placeholder="contoh@sekolah.sch.id"
                required
                class="w-full px-4 py-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-green-500 transition"
            >
        </div>

        <button 
            type="submit"
            class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-3 rounded-lg transition duration-300 shadow-md"
        >
            Kirim Password Baru
        </button>

    </form>

    <!-- Link kembali -->
    <div class="mt-6 text-center">
        <a href="login.php" class="text-sm text-green-600 hover:underline">
            ← Kembali ke Login
        </a>
    </div>

</div>

</body>
</html>