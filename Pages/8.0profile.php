<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../Configuration/auth.php';
require_once __DIR__ . '/../Configuration/check_role.php';
require_once __DIR__ . '/../Configuration/config.php';

$id_users = $_SESSION['id_users'];
$message = "";
$status = "";

// =======================
// PROSES UPDATE
// =======================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {

    $nama_baru  = $_POST['nama'];
    $email_baru = $_POST['email'];
    $password_baru = $_POST['password'];

    $foto_nama = null;

    // =======================
    // UPLOAD FOTO
    // =======================
    if (!empty($_FILES['foto']['name'])) {

        $target_dir = __DIR__ . "/../Uploads/Profiles/";

        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];

        if (in_array($ext, $allowed)) {

            $foto_nama = "USER_" . $id_users . "_" . time() . "." . $ext;
            $target_file = $target_dir . $foto_nama;

            if (!move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
                $message = "Upload gambar gagal!";
                $status = "error";
            }

        } else {
            $message = "Format gambar tidak didukung!";
            $status = "error";
        }
    }

// =======================
// VALIDASI INPUT
// =======================
$nama_baru  = trim($nama_baru);
$email_baru = trim($email_baru);

if (empty($nama_baru) || empty($email_baru)) {

    $message = "Nama dan email wajib diisi!";
    $status = "error";

} elseif (!filter_var($email_baru, FILTER_VALIDATE_EMAIL)) {

    $message = "Format email tidak valid!";
    $status = "error";

} else {

    // =======================
    // CEK EMAIL SUDAH DIPAKAI
    // =======================
    $cekEmail = $conn->prepare("
        SELECT id_users 
        FROM users 
        WHERE email = ? 
        AND id_users != ?
    ");

    $cekEmail->bind_param("si", $email_baru, $id_users);
    $cekEmail->execute();

    $resultEmail = $cekEmail->get_result();

    if ($resultEmail->num_rows > 0) {

        $message = "Email sudah digunakan oleh akun lain!";
        $status = "error";

    } else {

        // =======================
        // HASH PASSWORD
        // =======================
        $hashed_password = null;

        if (!empty($password_baru)) {
            $hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);
        }

        // =======================
        // UPDATE DATABASE
        // =======================
        $params = [$nama_baru, $email_baru];
        $types = "ss";

        $query = "UPDATE users SET nama=?, email=?";

        if ($hashed_password) {
            $query .= ", password=?";
            $params[] = $hashed_password;
            $types .= "s";
        }

        if ($foto_nama) {
            $query .= ", foto_profile=?";
            $params[] = $foto_nama;
            $types .= "s";
        }

        $query .= " WHERE id_users=?";
        $params[] = $id_users;
        $types .= "i";

        $stmt = $conn->prepare($query);
        $stmt->bind_param($types, ...$params);

        if ($stmt->execute()) {

            $_SESSION['nama'] = $nama_baru;

            if ($foto_nama) {
                $_SESSION['foto_profile'] = $foto_nama;
            }

            $message = "Profil berhasil diperbarui!";
            $status = "success";

        } else {

            $message = "Terjadi kesalahan saat update profil!";
            $status = "error";
        }
    }
}
}
// =======================
// AMBIL DATA USER
// =======================
$stmt = $conn->prepare("SELECT * FROM users WHERE id_users = ?");
$stmt->bind_param("i", $id_users);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>

<main class="flex-1 bg-slate-50 dark:bg-slate-950 min-h-screen p-8">
    <div class="max-w-4xl mx-auto">
        
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-[#111418] dark:text-white italic uppercase tracking-tight">Pengaturan Profil</h2>
            <p class="text-sm text-slate-500">Kelola informasi akun dan foto profil Anda.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <div class="space-y-6">
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-emerald-100 dark:border-slate-800 p-6 text-center shadow-sm">
                    <div class="relative w-32 h-32 mx-auto mb-4 group">
                        <?php 
                        $foto_path = !empty($user['foto_profile']) ? "Uploads/Profiles/" . $user['foto_profile'] : null;
                        ?>
                        <div class="w-full h-full rounded-full overflow-hidden border-4 border-white dark:border-slate-800 shadow-lg bg-emerald-50 flex items-center justify-center">
                            <?php if ($foto_path): ?>
                                <img src="<?= $foto_path ?>" id="preview" class="w-full h-full object-cover">
                            <?php else: ?>
                                <span class="material-symbols-outlined text-6xl text-emerald-300">person</span>
                            <?php endif; ?>
                        </div>
                        <label for="foto_input" class="absolute bottom-0 right-0 bg-emerald-500 text-white p-2 rounded-full cursor-pointer shadow-lg hover:scale-110 transition-all">
                            <span class="material-symbols-outlined text-sm">photo_camera</span>
                        </label>
                    </div>
                    
                    <h3 class="font-bold text-lg dark:text-white"><?= htmlspecialchars($user['nama']) ?></h3>
                    <p class="text-xs text-slate-400 mb-4"><?= htmlspecialchars($user['email']) ?></p>
                    <span class="px-3 py-1 bg-emerald-50 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-400 text-[10px] font-black uppercase tracking-widest rounded-full">
                        <?= $user['role'] ?>
                    </span>
                </div>
            </div>

            <div class="md:col-span-2">
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-emerald-100 dark:border-slate-800 shadow-sm overflow-hidden">
                    
                    <form action="" method="POST" enctype="multipart/form-data" class="p-8 space-y-5">
                        <input type="hidden" name="update_profile" value="1">
                        <input type="file" name="foto" id="foto_input" class="hidden" accept="image/*" onchange="previewImage(this)">

                        <?php if ($message): ?>
                            <div class="p-4 rounded-xl text-sm font-medium flex items-center gap-3 <?= $status === 'success' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-red-50 text-red-700 border border-red-200' ?>">
                                <span class="material-symbols-outlined"><?= $status === 'success' ? 'check_circle' : 'error' ?></span>
                                <?= htmlspecialchars($message) ?>
                            </div>
                        <?php endif; ?>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Nama Lengkap</label>
                                <input type="text" name="nama" value="<?= htmlspecialchars($user['nama']) ?>" required
                                    class="w-full px-4 py-2.5 rounded-lg border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-2 focus:ring-emerald-500 outline-none transition">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Alamat Email</label>
                                <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required
                                    class="w-full px-4 py-2.5 rounded-lg border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-2 focus:ring-emerald-500 outline-none transition">
                            </div>
                        </div>

                        <hr class="border-slate-100 dark:border-slate-800 my-2">

                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Ganti Kata Sandi</label>
                            <input type="password" name="password" placeholder="Isi hanya jika ingin mengubah password"
                                class="w-full px-4 py-2.5 rounded-lg border border-slate-200 dark:border-slate-700 dark:bg-slate-800 dark:text-white focus:ring-2 focus:ring-emerald-500 outline-none transition">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Status Akun</label>
                            <input type="text" value="<?= strtoupper($user['role']) ?>" disabled
                                class="w-full px-4 py-2.5 rounded-lg bg-slate-50 dark:bg-slate-800/50 text-slate-400 border border-slate-100 dark:border-slate-800 cursor-not-allowed font-bold">
                        </div>

                        <div class="flex items-center gap-3 pt-4">
                            <button type="submit" 
                                class="bg-emerald-500 hover:bg-emerald-600 text-white font-bold px-6 py-2.5 rounded-xl shadow-lg shadow-emerald-500/20 transition-all active:scale-95 text-sm">
                                Simpan Perubahan
                            </button>
                            <a href="index.php" class="text-sm font-bold text-slate-400 hover:text-slate-600 transition">
                                Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            // Jika belum ada tag img (masih icon), ganti isinya
            let container = document.querySelector('.relative.w-32.h-32 div');
            container.innerHTML = `<img src="${e.target.result}" id="preview" class="w-full h-full object-cover">`;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
function previewImage(input) {
    if (input.files && input.files[0]) {
        let reader = new FileReader();

        reader.onload = function(e) {
            let preview = document.getElementById("preview");

            if (preview) {
                preview.src = e.target.result;
            } else {
                let container = document.querySelector('.w-32.h-32 div');
                container.innerHTML = `<img src="${e.target.result}" id="preview" class="w-full h-full object-cover">`;
            }
        }

        reader.readAsDataURL(input.files[0]);
    }
}
</script>