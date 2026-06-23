<?php
require_once __DIR__ . '/../Configuration/auth.php';
require_once __DIR__ . '/../Configuration/check_role.php';
require_once __DIR__ . '/../Configuration/config.php';

checkRole(['admin']);

$query = mysqli_query($conn,"SELECT * FROM users ORDER BY id_users DESC");
?>

<main class="flex-1 bg-background-light dark:bg-background-dark min-h-screen">
    <div class="p-8 max-w-7xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-[#111418] dark:text-white">Manage Users</h2>
            <button onclick="document.getElementById('addModal').classList.remove('hidden')" 
                class="bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                + Tambah User
            </button>
        </div>
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-emerald-100 dark:border-slate-800 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-emerald-50/30 dark:bg-slate-800/50">
                        <tr>
                            <th class="px-6 py-3 text-xs uppercase">Nama</th>
                            <th class="px-6 py-3 text-xs uppercase">Email</th>
                            <th class="px-6 py-3 text-xs uppercase">Role</th>
                            <th class="px-6 py-3 text-xs uppercase ">Status</th>
                            <th class="px-6 py-3 text-xs uppercase text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-emerald-50 dark:divide-slate-800">
                    <?php while($row = mysqli_fetch_assoc($query)) { ?>

                        <tr class="hover:bg-emerald-50/50 dark:hover:bg-slate-800/30 
                        <?= $row['status'] == 'nonaktif' 
                        ? 'opacity-50 bg-gray-100' 
                        : '' ?>">
                        
                            <td class="px-6 py-4 text-sm font-medium text-[#111418] dark:text-white">
                            <?= $row['nama'] ?>
                            </td>

                            <td class="px-6 py-4 text-sm text-[#617589]">
                            <?= $row['email'] ?>
                            </td>

                            <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full bg-emerald-100 text-emerald-700 uppercase">
                            <?= $row['role'] ?>
                            </span>
                            </td>

                           <td class="px-6 py-4">
                                <?php if($row['status'] == 'aktif') : ?>

                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                        Aktif
                                    </span>

                                <?php else : ?>

                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                        Nonaktif
                                    </span>

                                <?php endif; ?>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-3">

                                    <!-- EDIT -->
                                    <button 
                                    onclick="openEditModal(
                                        '<?= $row['id_users'] ?>',
                                        '<?= $row['nama'] ?>',
                                        '<?= $row['email'] ?>',
                                        '<?= $row['role'] ?>'
                                    )" 
                                    class="text-blue-500 hover:text-blue-700 text-sm font-medium">
                                        Edit
                                    </button>

                                    <!-- STATUS -->
                                    <?php if($row['status'] == 'aktif') : ?>

                                        <button
                                        onclick="confirmNonaktif(
                                            '<?= $row['id_users'] ?>',
                                            '<?= $row['nama'] ?>'
                                        )"
                                        class="text-red-500 hover:text-red-700 text-sm font-medium">
                                            Nonaktifkan
                                        </button>

                                    <?php else : ?>

                                        <button
                                        onclick="confirmAktif(
                                            '<?= $row['id_users'] ?>',
                                            '<?= $row['nama'] ?>'
                                        )"
                                        class="text-green-600 hover:text-green-700 text-sm font-medium">
                                            Aktifkan
                                        </button>

                                    <?php endif; ?>

                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- MODAL TAMBAH USER -->
<div id="addModal" class="fixed inset-0 bg-black/40 hidden flex items-center justify-center z-50">
    <div class="bg-white dark:bg-slate-900 rounded-xl w-[400px] p-6">
        <h3 class="text-lg font-bold mb-5 dark:text-white">
            Tambah User
        </h3>
        <form action="Configuration/insert_user.php" method="POST" class="space-y-4">
            <!-- NAMA -->
            <div>
                <label class="block text-sm font-semibold text-slate-600 dark:text-slate-300 mb-1">
                    Nama Lengkap
                </label>
                <input type="text" name="nama" placeholder="Masukkan nama lengkap"
                class="w-full border rounded-lg px-3 py-2 dark:bg-slate-800 dark:border-slate-700 dark:text-white"
                required>
            </div>
            <!-- EMAIL -->
            <div>
                <label class="block text-sm font-semibold text-slate-600 dark:text-slate-300 mb-1">
                    Email
                </label>
                <input type="email" name="email" placeholder="Masukkan email"
                class="w-full border rounded-lg px-3 py-2 dark:bg-slate-800 dark:border-slate-700 dark:text-white"
                required>
            </div>
            <!-- PASSWORD -->
            <div>
                <label class="block text-sm font-semibold text-slate-600 dark:text-slate-300 mb-1">
                    Password
                </label>

                <input type="password" name="password" placeholder="Masukkan password"
                class="w-full border rounded-lg px-3 py-2 dark:bg-slate-800 dark:border-slate-700 dark:text-white"
                required>
            </div>
            <!-- ROLE -->
            <div>
                <label class="block text-sm font-semibold text-slate-600 dark:text-slate-300 mb-1">
                    Role User
                </label>

                <select name="role"
                class="w-full border rounded-lg px-3 py-2 dark:bg-slate-800 dark:border-slate-700 dark:text-white">
                    <option value="admin">Admin</option>
                    <option value="tata_usaha">Tata Usaha</option>
                    <option value="guru">Guru</option>
                    <option value="kepala_sekolah">Kepala Sekolah</option>
                </select>
            </div>
            <!-- BUTTON -->
            <div class="flex justify-end gap-2 pt-3">
                <button type="button"
                    onclick="document.getElementById('addModal').classList.add('hidden')"
                    class="px-4 py-2 text-sm bg-gray-200 hover:bg-gray-300 rounded-lg dark:bg-slate-700 dark:text-white">
                    Batal
                </button>
                <button type="submit"
                    class="px-4 py-2 text-sm bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg font-semibold">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT USER -->
<div id="editModal" class="fixed inset-0 bg-black/40 hidden flex items-center justify-center z-50">
    <div class="bg-white dark:bg-slate-900 rounded-xl w-[400px] p-6">
        
        <h3 class="text-lg font-bold mb-4 dark:text-white">Edit User</h3>

        <form action="Configuration/update_user.php" method="POST" class="space-y-4">
            <!-- ID -->
            <input type="hidden" name="id" id="edit_id">
            <!-- NAMA -->
            <div>
                <label class="block text-sm font-semibold text-slate-600 dark:text-slate-300 mb-1">
                    Nama Lengkap
                </label>
                <input 
                    type="text" 
                    name="nama" 
                    id="edit_nama"
                    placeholder="Masukkan nama lengkap"
                    class="w-full border rounded-lg px-3 py-2 
                    dark:bg-slate-800 dark:border-slate-700 dark:text-white"
                    required
                >
            </div>
            <!-- EMAIL -->
            <div>
                <label class="block text-sm font-semibold text-slate-600 dark:text-slate-300 mb-1">
                    Email
                </label>

                <input 
                    type="email" 
                    name="email" 
                    id="edit_email"
                    placeholder="Masukkan email"
                    class="w-full border rounded-lg px-3 py-2 
                    dark:bg-slate-800 dark:border-slate-700 dark:text-white"
                    required
                >
            </div>
            <!-- ROLE -->
            <div>
                <label class="block text-sm font-semibold text-slate-600 dark:text-slate-300 mb-1">
                    Role User
                </label>

                <select 
                    name="role" 
                    id="edit_role"
                    class="w-full border rounded-lg px-3 py-2 
                    dark:bg-slate-800 dark:border-slate-700 dark:text-white"
                >
                    <option value="admin">Admin</option>
                    <option value="tata_usaha">Tata Usaha</option>
                    <option value="guru">Guru</option>
                    <option value="kepala_sekolah">Kepala Sekolah</option>
                </select>
            </div>
            <!-- BUTTON -->
            <div class="flex justify-end gap-2 pt-3">

                <button 
                    type="button"
                    onclick="closeEditModal()"
                    class="px-4 py-2 text-sm bg-gray-200 hover:bg-gray-300 
                    rounded-lg dark:bg-slate-700 dark:text-white"
                >
                    Batal
                </button>
                <button 
                    type="submit"
                    class="px-4 py-2 text-sm bg-blue-500 hover:bg-blue-600 
                    text-white rounded-lg font-semibold"
                >
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if(isset($_SESSION['notif'])): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {

    Swal.fire({
        icon: '<?= $_SESSION['notif']['icon'] ?>',
        title: '<?= $_SESSION['notif']['title'] ?>',
        text: '<?= $_SESSION['notif']['text'] ?>',
        confirmButtonColor: '#10b981'
    });

});
</script>
<?php unset($_SESSION['notif']); ?>
<?php endif; ?>

<script>
function openEditModal(id, nama, email, role) {
    document.getElementById('editModal').classList.remove('hidden');

    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_email').value = email;
    document.getElementById('edit_role').value = role;

    document.body.classList.add('overflow-hidden');
}

function closeEditModal() {
    document.getElementById('editModal').classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

function confirmNonaktif(id, nama){

    Swal.fire({
        icon: 'warning',
        title: 'Nonaktifkan User?',
        html: `
            User <b>${nama}</b> akan dinonaktifkan dan
            tidak dapat login ke sistem.
        `,
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Nonaktifkan',
        cancelButtonText: 'Batal'
    }).then((result) => {

        if(result.isConfirmed){
            window.location.href =
            'Configuration/nonaktif_user.php?id=' + id;
        }

    });

}

function confirmAktif(id, nama){

    Swal.fire({
        icon: 'question',
        title: 'Aktifkan Kembali User?',
        html: `
            User <b>${nama}</b> akan diaktifkan kembali
            dan dapat login ke sistem.
        `,
        showCancelButton: true,
        confirmButtonColor: '#16a34a',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Aktifkan',
        cancelButtonText: 'Batal'
    }).then((result) => {

        if(result.isConfirmed){
            window.location.href =
            'Configuration/aktif_user.php?id=' + id;
        }

    });

}

</script>

