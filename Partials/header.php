<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../Configuration/config.php';

// Proteksi kalau belum login
if (!isset($_SESSION['login'])) {
    header("Location: Configuration/login_process.php");
    exit;
}

$id_users = $_SESSION['id_users'];
$nama = $_SESSION['nama'];
$role = $_SESSION['role'];
$roleText = ucwords(str_replace('_', ' ', $role));

// =======================
// AMBIL DATA TERBARU DARI DATABASE
// =======================
$foto_final = "";

$stmt = $conn->prepare("SELECT nama, foto_profile FROM users WHERE id_users = ?");
$stmt->bind_param("i", $id_users);
$stmt->execute();
$result = $stmt->get_result();
$user_db = $result->fetch_assoc();

if ($user_db && !empty($user_db['foto_profile'])) {
    // Sesuaikan path ini dengan struktur folder kamu
    // Jika diakses dari index.php di root, gunakan path relatif
    $foto_final = "Uploads/Profiles/" . $user_db['foto_profile'];
} else {
    // Jika foto kosong, pakai UI Avatars agar tetap cantik
    $foto_final = "https://ui-avatars.com/api/?name=" . urlencode($nama) . "&background=0D9488&color=fff";
}
?>

<header class="sticky top-0 z-10 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-emerald-100 dark:border-slate-800 px-8 py-4 flex items-center justify-between">
    <div class="flex items-center gap-4">
        <button onclick="toggleSidebar()" class="flex items-center justify-center w-10 h-10 rounded-lg hover:bg-gray-100 transition">
            <span class="material-symbols-outlined text-[24px] leading-none">menu</span>
        </button>

        <h1 class="text-2xl font-semibold text-gray-800 dark:text-white leading-none">
            <?php echo isset($title) ? $title : 'Dashboard'; ?>
        </h1>
    </div>

    <div class="flex items-center gap-6">
        <div class="flex items-center gap-3">
            <div class="h-8 w-[1px] bg-emerald-100 dark:bg-slate-800 mx-1"></div>
            
            <div class="relative">
                <button onclick="toggleProfileMenu()" class="flex items-center gap-3 pl-1 focus:outline-none group">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-semibold text-[#111418] dark:text-white leading-none group-hover:text-emerald-600 transition">
                            <?php echo htmlspecialchars($user_db['nama'] ?? $nama); ?>
                        </p>
                        <p class="text-[10px] text-[#617589] dark:text-slate-400 mt-1 uppercase font-bold tracking-wider">
                            <?php echo htmlspecialchars($roleText); ?>
                        </p>
                    </div>
                    
                    <div class="w-10 h-10 rounded-full border-2 border-emerald-100 group-hover:border-emerald-400 transition overflow-hidden bg-slate-200 shadow-sm">
                        <img src="<?php echo $foto_final; ?>" 
                             alt="Profile" 
                             class="w-full h-full object-cover"
                             onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($nama); ?>'">
                    </div>
                </button>

                <div id="profileDropdown" class="hidden absolute right-0 mt-2 w-52 bg-white dark:bg-slate-800 rounded-2xl shadow-xl border border-emerald-50 dark:border-slate-700 py-2 z-50 animate-in fade-in slide-in-from-top-2 duration-200">
                    <div class="px-4 py-3 border-b border-gray-100 dark:border-slate-700 mb-1 sm:hidden">
                        <p class="text-sm font-bold text-gray-800 dark:text-white"><?php echo htmlspecialchars($nama); ?></p>
                        <p class="text-[10px] text-gray-500 uppercase"><?php echo htmlspecialchars($roleText); ?></p>
                    </div>
                    
                    <a href="index.php?page=profile" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-slate-700 transition">
                        <span class="material-symbols-outlined text-lg">person_edit</span>
                        Edit Profil
                    </a>

                    <div class="h-[1px] bg-gray-100 dark:bg-slate-700 my-1 mx-2"></div>

                    <a href="/restu/Configuration/logout.php" class="flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition font-semibold">
                        <span class="material-symbols-outlined text-lg">logout</span>
                        Keluar Aplikasi
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
function toggleProfileMenu() {
    const dropdown = document.getElementById('profileDropdown');
    dropdown.classList.toggle('hidden');
}

// Menutup dropdown jika klik di luar area
document.addEventListener('click', function(event) {
    const isClickInside = document.querySelector('.relative').contains(event.target);
    const dropdown = document.getElementById('profileDropdown');
    
    if (!isClickInside && !dropdown.classList.contains('hidden')) {
        dropdown.classList.add('hidden');
    }
});
</script>