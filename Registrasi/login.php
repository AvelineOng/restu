<?php
session_start();
require '../Configuration/config.php'; 
?>

<!DOCTYPE html>
<html class="light" lang="id">

<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Login Page PAUD Inventory - RESTU 2</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#4ade80", // Changed to a soft vibrant green (Emerald/Green 400ish)
                        "primary-dark": "#22c55e",
                        "soft-green": "#f0fdf4",
                        "soft-yellow": "#fef9c3",
                        "background-light": "#f8fafc",
                        "background-dark": "#0f172a",
                    },
                    fontFamily: {
                        "display": ["Lexend", "sans-serif"]
                    },
                    borderRadius: {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                },
            },
        }
    </script>
    <style type="text/tailwindcss">
        body {
            font-family: 'Lexend', sans-serif;
        }
        .bg-pastel-gradient {
            background: linear-gradient(135deg, #fef9c3 0%, #dcfce7 100%);
        }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark min-h-screen flex flex-col">
    <header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-b-slate-100 dark:border-b-slate-800 px-10 py-3 bg-white dark:bg-background-dark">
        <div class="flex items-center gap-3 text-[#111418] dark:text-white">
            <div class="w-10 h-10 rounded-full overflow-hidden bg-white flex items-center justify-center">
                <img src="../Registrasi/logo.png" 
                    alt="Logo Sekolah" 
                    class="w-8 h-8 object-contain">
            </div>
            <div class="flex flex-col">
                <h2 class="text-[#111418] dark:text-white text-lg font-bold leading-tight tracking-[-0.015em]">Sekolah RESTU 2</h2>
                <span class="text-xs font-medium text-slate-500">Inventaris Paud</span>
            </div>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center p-6 bg-pastel-gradient dark:bg-none dark:bg-background-dark">
        <div class="max-w-[1000px] w-full bg-white dark:bg-slate-900 rounded-xl shadow-xl overflow-hidden flex flex-col md:flex-row border border-green-50 dark:border-slate-800">
        <div class="hidden md:flex md:w-1/2 bg-soft-green dark:bg-slate-800 items-center justify-center p-12 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-full opacity-10 pointer-events-none text-green-600">
                <svg height="100%" width="100%" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern height="40" id="grid" patternUnits="userSpaceOnUse" width="40">
                            <path d="M 40 0 L 0 0 0 40" fill="none" stroke="currentColor" stroke-width="1"></path>
                        </pattern>
                    </defs>
                    <rect fill="url(#grid)" height="100%" width="100%"></rect>
                </svg>
            </div>
            <div class="relative z-10 flex flex-col items-center text-center">
                <div class="w-full rounded-xl overflow-hidden shadow-lg border-4 border-white mb-8">
                    <div class="w-full bg-center bg-no-repeat bg-cover min-h-[300px]" 
                    style="background-image: url('sekolah.png');">
                    </div>
                </div>
            <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">SEKOLAH RESTU 2</h3>
            <p class="text-slate-600 dark:text-slate-400">Kelola fasilitas pendidikan dengan mudah melalui sistem manajemen inventaris berbasis barcode.</p>
            </div>
        </div>
            <div class="w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center">
            <div class="mb-8 text-center md:text-left">
                    <h1 class="text-[#111418] dark:text-white text-3xl font-bold leading-tight pb-2">Selamat Datang</h1>
                    <p class="text-slate-500 dark:text-slate-400 text-base">Masuk ke Akun Anda untuk mengelola inventaris sekolah</p>
                </div>

                <?php if (isset($_SESSION['error'])): ?>
                    <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg text-red-700 dark:text-red-300 text-sm">
                        <span class="material-symbols-outlined inline mr-2 text-lg align-middle">error</span>
                        <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg text-green-700 dark:text-green-300 text-sm">
                        <span class="material-symbols-outlined inline mr-2 text-lg align-middle">check_circle</span>
                        <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>

            <form action="../Configuration/login_process.php" method="POST" class="space-y-5">
                <div class="flex flex-col gap-2">
                <label class="text-[#111418] dark:text-white text-sm font-semibold">Email Sekolah</label>
                    <div class="relative">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" data-icon="mail">mail</span>
                    <input class="flex w-full rounded-lg text-[#111418] dark:text-white border border-[#dbe0e6] dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-primary/20 focus:border-primary-dark h-12 pl-10 pr-4 placeholder:text-[#617589] transition-all" placeholder="contoh@sekolah.sch.id" type="email" name="email" required/>
                    </div>
                </div>
                <div class="flex flex-col gap-2">
                    <div class="flex justify-between">
                        <label class="text-[#111418] dark:text-white text-sm font-semibold">Kata Sandi</label>
                        <a class="text-xs text-primary-dark font-medium hover:underline" href="../Registrasi/forgot_password.php">Lupa Password?</a>
                    </div>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" data-icon="lock">lock</span>
                        <input class="flex w-full rounded-lg text-[#111418] dark:text-white border border-[#dbe0e6] dark:border-slate-700 bg-white dark:bg-slate-800 focus:ring-2 focus:ring-primary/20 focus:border-primary-dark h-12 pl-10 pr-4 placeholder:text-[#617589] transition-all" placeholder="••••••••" type="password" name="password" required/>
                    </div>
                </div>
                <button class="w-full flex items-center justify-center gap-2 rounded-lg h-12 bg-primary-dark text-white font-bold text-base hover:bg-green-600 transition-all shadow-md active:scale-[0.98]" type="submit">
                    <span class="material-symbols-outlined" data-icon="login">login</span>
                    <span>Masuk ke Sistem</span>
                </button>
            </form>
                <div class="mt-8 flex items-center justify-center gap-3 px-4 py-3 bg-green-50 dark:bg-green-900/20 rounded-lg border border-green-100 dark:border-green-800/30">
                    <span class="material-symbols-outlined text-primary-dark" data-icon="barcode_scanner">barcode_scanner</span>
                    <p class="text-[11px] leading-tight text-slate-600 dark:text-slate-300">
                    Siapkan pemindai barcode Anda untuk proses inventarisasi yang lebih cepat dan akurat demi kenyamanan belajar mengajar.
                    </p>
                </div>
            </div>
        </div>
    </main>
    <footer class="py-6 text-center text-slate-400 text-xs bg-white dark:bg-background-dark">
        © 2026 Sistem Manajemen Inventaris PAUD Terintegrasi. Seluruh Hak Cipta Dilindungi.
    </footer>
</body>
</html>