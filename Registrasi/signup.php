<!DOCTYPE html>
<html class="light" lang="id">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Daftar Akun | PAUD Inventory</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#10b981",
                        "primary-dark": "#059669",
                        "background-light": "#f6f7f8",
                        "background-dark": "#101922",
                        "pastel-green": "#D1FAE5",
                        "pastel-yellow": "#FEF3C7"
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
        @layer base {
            body {
                font-family: 'Lexend', sans-serif;
            }
        }
        .bg-pattern {
            background-color: #f6f7f8;
            background-image: radial-gradient(#d1fae5 2px, transparent 2px), radial-gradient(#fef3c7 2px, transparent 2px);
            background-size: 40px 40px;
            background-position: 0 0, 20px 20px;
        }
        .dark .bg-pattern {
            background-color: #101922;
            background-image: radial-gradient(#064e3b 2px, transparent 2px), radial-gradient(#2d2a1a 2px, transparent 2px);
        }
    </style>
</head>

    <body class="bg-background-light dark:bg-background-dark min-h-screen flex flex-col font-display">
        <header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-gray-200 dark:border-gray-800 bg-white dark:bg-background-dark px-6 md:px-10 py-4 sticky top-0 z-50">
            <div class="flex items-center gap-3 text-primary">
                <div class="size-8 text-primary">
                    <svg fill="currentColor" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 42.4379C4 42.4379 14.0962 36.0744 24 41.1692C35.0664 46.8624 44 42.2078 44 42.2078L44 7.01134C44 7.01134 35.068 11.6577 24.0031 5.96913C14.0971 0.876274 4 7.27094 4 7.27094L4 42.4379Z"></path>
                    </svg>
                </div>
            <h2 class="text-[#111418] dark:text-white text-xl font-bold leading-tight tracking-tight">PAUD Inventory</h2>
            </div>
            <div class="flex items-center gap-6">
                <div class="hidden md:flex items-center gap-8">
                    <a class="text-[#111418] dark:text-gray-300 text-sm font-medium hover:text-primary transition-colors" href="#">Tentang Kami</a>
                    <a class="text-[#111418] dark:text-gray-300 text-sm font-medium hover:text-primary transition-colors" href="#">Bantuan</a>
                </div>
                <a href="login.php">
                    <button class="flex min-w-[84px] cursor-pointer items-center justify-center rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold transition-all hover:bg-primary-dark shadow-sm">
                        Masuk
                    </button>
                </a>
            </div>
        </header>

        <main class="flex-1 flex items-center justify-center p-6 bg-pattern relative overflow-hidden">
        <div class="absolute top-20 left-10 w-64 h-64 bg-primary/20 dark:bg-primary/10 rounded-full blur-3xl -z-10"></div>
        <div class="absolute bottom-20 right-10 w-80 h-80 bg-pastel-yellow/40 dark:bg-yellow-900/10 rounded-full blur-3xl -z-10"></div>
        <div class="w-full max-w-[540px] bg-white dark:bg-gray-900 rounded-xl shadow-xl border border-gray-100 dark:border-gray-800 p-8 md:p-12">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center p-3 mb-4 rounded-full bg-pastel-green text-primary-dark dark:bg-primary/20 dark:text-primary">
                <span class="material-symbols-outlined text-3xl">school</span>
            </div>
            <h1 class="text-[#111418] dark:text-white text-3xl font-bold leading-tight mb-2">Daftar Akun Baru</h1>
            <p class="text-gray-600 dark:text-gray-400 text-base">Kelola inventaris sekolah dengan mudah menggunakan sistem barcode kami.</p>
        </div>
        <form action="../Configuration/signup_process.php" method="POST" class="space-y-5">
            <div class="flex flex-col gap-2">
            <label class="text-[#111418] dark:text-gray-200 text-sm font-semibold flex items-center gap-2">
            <span class="material-symbols-outlined text-lg opacity-70">person</span>
                                    Nama Lengkap
            </label>
            <input class="form-input w-full rounded-lg border border-[#dbe0e6] dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary h-12 px-4 text-base placeholder:text-gray-400" placeholder="Masukkan nama lengkap Anda" type="text" name="nama"/>
            </div>
        <div class="flex flex-col gap-2">
            <label class="text-[#111418] dark:text-gray-200 text-sm font-semibold flex items-center gap-2">
            <span class="material-symbols-outlined text-lg opacity-70">mail</span>
                                    Alamat Email
            </label>
            <input class="form-input w-full rounded-lg border border-[#dbe0e6] dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary h-12 px-4 text-base placeholder:text-gray-400" placeholder="nama@sekolah.sch.id" type="email" name="email"/>
        </div>
        <div class="flex flex-col gap-2">
            <label class="text-[#111418] dark:text-gray-200 text-sm font-semibold flex items-center gap-2">
            <span class="material-symbols-outlined text-lg opacity-70">lock</span>
                                    Kata Sandi
            </label>
            <div class="relative">
                <input class="form-input w-full rounded-lg border border-[#dbe0e6] dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:ring-2 focus:ring-primary focus:border-primary h-12 px-4 pr-12 text-base placeholder:text-gray-400" placeholder="Min. 8 karakter" type="password" name="password"/>
                <button class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-primary transition-colors" type="button">
                <span class="material-symbols-outlined text-xl">visibility</span>
                </button>
            </div>
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-[#111418] dark:text-gray-200 text-sm font-semibold flex items-center gap-2">
            <span class="material-symbols-outlined text-lg opacity-70">badge</span>
                                    Pilih Peran
            </label>
        <div class="grid grid-cols-2 gap-4">
            <label class="relative cursor-pointer">
                <input checked="" class="peer sr-only" name="role" type="radio" value="admin"/>
                <div class="p-3 text-center rounded-lg border border-gray-200 dark:border-gray-700 peer-checked:border-primary peer-checked:bg-primary/5 dark:peer-checked:bg-primary/10 transition-all hover:bg-gray-50 dark:hover:bg-gray-800">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300 peer-checked:text-primary">Admin</span>
                </div>
            </label>
            <label class="relative cursor-pointer">
                <input class="peer sr-only" name="role" type="radio" value="kepala_sekolah"/>
                <div class="p-3 text-center rounded-lg border border-gray-200 dark:border-gray-700 peer-checked:border-primary peer-checked:bg-primary/5 dark:peer-checked:bg-primary/10 transition-all hover:bg-gray-50 dark:hover:bg-gray-800">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300 peer-checked:text-primary">Kepala Sekolah</span>
                </div>
            </label>
            <label class="relative cursor-pointer">
                <input class="peer sr-only" name="role" type="radio" value="tata_usaha"/>
                <div class="p-3 text-center rounded-lg border border-gray-200 dark:border-gray-700 peer-checked:border-primary peer-checked:bg-primary/5 dark:peer-checked:bg-primary/10 transition-all hover:bg-gray-50 dark:hover:bg-gray-800">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300 peer-checked:text-primary">Tata Usaha</span>
                </div>
            </label>
            <label class="relative cursor-pointer">
                <input class="peer sr-only" name="role" type="radio" value="guru"/>
                <div class="p-3 text-center rounded-lg border border-gray-200 dark:border-gray-700 peer-checked:border-primary peer-checked:bg-primary/5 dark:peer-checked:bg-primary/10 transition-all hover:bg-gray-50 dark:hover:bg-gray-800">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300 peer-checked:text-primary">Guru</span>
                </div>
            </label>
        </div>

        </div>
        <button class="w-full flex items-center justify-center gap-2 h-14 bg-primary text-white text-lg font-bold rounded-lg hover:bg-primary-dark transition-all shadow-md mt-4" type="submit">
            <span>Daftar Sekarang</span>
            <span class="material-symbols-outlined">arrow_forward</span>
        </button>
        </form>
        <div class="mt-8 text-center border-t border-gray-100 dark:border-gray-800 pt-6">
            <p class="text-gray-600 dark:text-gray-400 text-sm">
                                Sudah punya akun? 
                                <a class="text-primary font-bold hover:underline ml-1" href="#">Masuk di sini</a>
            </p>
                <div class="mt-4 flex items-center justify-center gap-4 text-xs text-gray-400">
                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-xs">verified_user</span> Aman</span>
                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-xs">qr_code_scanner</span> Berbasis Barcode</span>
                </div>
        </div>
</div>
</main>
        <footer class="bg-white dark:bg-background-dark py-6 border-t border-gray-200 dark:border-gray-800 text-center">
            <p class="text-gray-500 dark:text-gray-500 text-xs">
                        © 2024 PAUD Inventory Management System. Semua hak dilindungi.
            </p>
        </footer>

        <script>
document.addEventListener("DOMContentLoaded", function () {
    const toggleBtn = document.querySelector(".relative button");
    const passwordInput = document.querySelector('input[name="password"]');
    const icon = toggleBtn.querySelector("span");

    toggleBtn.addEventListener("click", function () {
        const isPassword = passwordInput.type === "password";
        
        passwordInput.type = isPassword ? "text" : "password";
        icon.textContent = isPassword ? "visibility_off" : "visibility";
    });
});
</script>

    </body>
</html>