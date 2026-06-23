<?php
include __DIR__ . '/../Configuration/config.php';
require_once __DIR__ . '/../Configuration/auth.php';
require_once __DIR__ . '/../Configuration/check_role.php';
checkRole(['admin','tata_usaha']);

// Ambil data
$dataKategori = mysqli_query($conn,"
    SELECT * FROM kategori
    WHERE status = 'aktif'
    ORDER BY nama_kategori ASC
");

$dataSumber = mysqli_query($conn,"
    SELECT * FROM sumber_pengadaan
    WHERE status = 'aktif'
    ORDER BY nama_sumber ASC
");

$dataLokasi = mysqli_query($conn,"
    SELECT * FROM lokasi
    WHERE status = 'aktif'
    ORDER BY nama_lokasi ASC
");

// DATA NONAKTIF
$dataKategoriNonaktif = mysqli_query($conn,"
    SELECT * FROM kategori
    WHERE status='nonaktif'
    ORDER BY nama_kategori ASC
");

$dataSumberNonaktif = mysqli_query($conn,"
    SELECT * FROM sumber_pengadaan
    WHERE status='nonaktif'
    ORDER BY nama_sumber ASC
");

$dataLokasiNonaktif = mysqli_query($conn,"
    SELECT * FROM lokasi
    WHERE status='nonaktif'
    ORDER BY nama_lokasi ASC
");
?>

<main class="flex-1 bg-gray-50 min-h-screen">
<div class="p-8 max-w-6xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center">

        <div>
            <h1 class="text-2xl font-bold text-gray-800">Master Data</h1>
            <p class="text-gray-500 text-sm">
                Kelola kategori, sumber pengadaan, dan lokasi
            </p>
        </div>

        <button
            onclick="openRestoreModal()"
            class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-sm font-semibold shadow">
            Restore Data
        </button>

    </div>

    <!-- GRID -->
    <div class="grid md:grid-cols-3 gap-6">

        <!-- KATEGORI -->
        <div class="bg-white p-5 rounded-xl shadow border">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-bold text-yellow-600">Kategori</h2>
                <button onclick="openModal('kategori')" 
                    class="bg-yellow-500 text-white px-3 py-1.5 rounded-lg text-sm hover:bg-yellow-600">
                    + Tambah
                </button>
            </div>

            <ul class="space-y-2 text-sm">
            <?php while($k = mysqli_fetch_assoc($dataKategori)) : ?>
                <li class="flex justify-between items-center border-b pb-2
                    <?= $k['status'] == 'nonaktif' 
                        ? 'opacity-50 bg-gray-100 rounded-lg px-2 py-2' 
                        : '' ?>">

                    <div class="flex items-center gap-2">
                        <span><?= $k['nama_kategori'] ?></span>
                        <?php if($k['status'] == 'nonaktif') : ?>
                            <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded-full">
                                Nonaktif
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="flex gap-2">

                    <!-- EDIT -->
                    <button 
                        <?= $k['status'] == 'nonaktif' ? 'disabled' : '' ?>
                        onclick="editKategori('<?= $k['id_kategori'] ?>','<?= $k['nama_kategori'] ?>')" 
                        class="
                        text-sm
                        <?= $k['status'] == 'nonaktif' 
                            ? 'text-gray-400 cursor-not-allowed' 
                            : 'text-yellow-600 hover:text-yellow-800' ?>">
                        ✏️
                    </button>

                    <!-- DELETE -->
                    <button 
                        <?= $k['status'] == 'nonaktif' ? 'disabled' : '' ?>
                        onclick="deleteData('kategori', <?= $k['id_kategori'] ?>)" 
                        class="
                        text-sm
                        <?= $k['status'] == 'nonaktif' 
                            ? 'text-gray-400 cursor-not-allowed' 
                            : 'text-red-600 hover:text-red-800' ?>">
                        🗑️
                    </button>

                </div>

                </li>
            <?php endwhile; ?>
            </ul>
        </div>

        <!-- SUMBER -->
        <div class="bg-white p-5 rounded-xl shadow border">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-bold text-blue-600">Sumber Pengadaan</h2>
                <button onclick="openModal('sumber')" 
                    class="bg-blue-500 text-white px-3 py-1.5 rounded-lg text-sm hover:bg-blue-600">
                    + Tambah
                </button>
            </div>

            <ul class="space-y-2 text-sm">
            <?php while($s = mysqli_fetch_assoc($dataSumber)) : ?>
                <li class="flex justify-between items-center border-b pb-2
                    <?= $s['status'] == 'nonaktif' 
                        ? 'opacity-50 bg-gray-100 rounded-lg px-2 py-2' 
                        : '' ?>">

                    <div class="flex items-center gap-2">
                        <span><?= $s['nama_sumber'] ?></span>
                        <?php if($s['status'] == 'nonaktif') : ?>
                            <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded-full">
                                Nonaktif
                            </span>
                        <?php endif; ?>
                    </div>

                   <div class="flex gap-2">

                        <!-- EDIT -->
                        <button 
                            <?= $s['status'] == 'nonaktif' ? 'disabled' : '' ?>
                            onclick="editSumber('<?= $s['id_sumber_pengadaan'] ?>','<?= $s['nama_sumber'] ?>')" 
                            class="
                            text-sm
                            <?= $s['status'] == 'nonaktif' 
                                ? 'text-gray-400 cursor-not-allowed' 
                                : 'text-blue-600 hover:text-blue-800' ?>">
                            ✏️
                        </button>

                        <!-- DELETE -->
                        <button 
                            <?= $s['status'] == 'nonaktif' ? 'disabled' : '' ?>
                            onclick="deleteData('sumber', <?= $s['id_sumber_pengadaan'] ?>)" 
                            class="
                            text-sm
                            <?= $s['status'] == 'nonaktif' 
                                ? 'text-gray-400 cursor-not-allowed' 
                                : 'text-red-600 hover:text-red-800' ?>">
                            🗑️
                        </button>

                    </div>
                </li>
            <?php endwhile; ?>
            </ul>
        </div>

        <!-- LOKASI -->
        <div class="bg-white p-5 rounded-xl shadow border">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-bold text-green-600">Lokasi</h2>
                <button onclick="openModal('lokasi')" 
                    class="bg-green-600 text-white px-3 py-1.5 rounded-lg text-sm hover:bg-green-700">
                    + Tambah
                </button>
            </div>

            <ul class="space-y-2 text-sm">
            <?php while($l = mysqli_fetch_assoc($dataLokasi)) : ?>
                <li class="flex justify-between items-center border-b pb-2
                    <?= $l['status'] == 'nonaktif' 
                        ? 'opacity-50 bg-gray-100 rounded-lg px-2 py-2' 
                        : '' ?>">

                    <div class="flex items-center gap-2">
                        <span><?= $l['nama_lokasi'] ?></span>
                        <?php if($l['status'] == 'nonaktif') : ?>
                            <span class="text-xs bg-red-100 text-red-600 px-2 py-1 rounded-full">
                                Nonaktif
                            </span>
                        <?php endif; ?>
                    </div>

                    <div class="flex gap-2">
                        <button 
                            <?= $l['status'] == 'nonaktif' ? 'disabled' : '' ?>
                            onclick="editLokasi('<?= $l['id_lokasi'] ?>','<?= $l['nama_lokasi'] ?>')" 
                            class="
                            text-sm
                            <?= $l['status'] == 'nonaktif' 
                                ? 'text-gray-400 cursor-not-allowed' 
                                : 'text-green-600 hover:text-green-800' ?>">
                            ✏️
                        </button>

                        <button 
                            <?= $l['status'] == 'nonaktif' ? 'disabled' : '' ?>
                            onclick="deleteData('lokasi', <?= $l['id_lokasi'] ?>)" 
                            class="
                            text-sm
                            <?= $l['status'] == 'nonaktif' 
                                ? 'text-gray-400 cursor-not-allowed' 
                                : 'text-red-600 hover:text-red-800' ?>">
                            🗑️
                        </button>
                    </div>

                </li>
            <?php endwhile; ?>
            </ul>
        </div>

    </div>

</div>

<!-- ================= MODAL ================= -->

<!-- OVERLAY -->
<div id="overlay" class="fixed inset-0 bg-black/30 hidden z-40" onclick="closeModal()"></div>

<!-- MODAL KATEGORI -->
<div id="modalKategori" class="fixed inset-0 hidden z-50 items-center justify-center">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6">
        <h2 class="text-lg font-bold mb-4 text-yellow-600">Tambah Kategori</h2>
        <form action="Configuration/simpan_kategori.php" method="POST" class="space-y-4">
            <input type="text" name="kategori" placeholder="Nama Kategori"
                class="w-full border rounded-lg px-3 py-2 text-sm" required>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()"
                    class="px-4 py-2 border rounded-lg text-sm">Batal</button>
                <button type="submit"
                    class="px-4 py-2 bg-yellow-500 text-white rounded-lg text-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL SUMBER -->
<div id="modalSumber" class="fixed inset-0 hidden z-50 items-center justify-center">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6">
        <h2 class="text-lg font-bold mb-4 text-blue-600">Tambah Sumber</h2>
        <form action="Configuration/simpan_sumberpengadaan.php" method="POST" class="space-y-4">
            <input type="text" name="sumber_pengadaan" placeholder="Nama Sumber"
                class="w-full border rounded-lg px-3 py-2 text-sm" required>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()"
                    class="px-4 py-2 border rounded-lg text-sm">Batal</button>
                <button type="submit"
                    class="px-4 py-2 bg-blue-500 text-white rounded-lg text-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL LOKASI -->
<div id="modalLokasi" class="fixed inset-0 hidden z-50 items-center justify-center">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6">
        <h2 class="text-lg font-bold mb-4 text-green-600">Tambah Lokasi</h2>
        <form action="Configuration/simpan_lokasi.php" method="POST" class="space-y-4">
            <input type="text" name="lokasi" placeholder="Nama Lokasi"
                class="w-full border rounded-lg px-3 py-2 text-sm" required>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()"
                    class="px-4 py-2 border rounded-lg text-sm">Batal</button>
                <button type="submit"
                    class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= MODAL EDIT ================= -->
<div id="modalEditKategori" class="fixed inset-0 hidden z-50 items-center justify-center">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6">
        <h2 class="text-lg font-bold mb-4 text-yellow-600">Edit Kategori</h2>

        <form action="Configuration/update_kategori.php" method="POST" class="space-y-4">
            <input type="hidden" name="id" id="edit_kategori_id">

            <input type="text" name="kategori" id="edit_kategori_nama"
                class="w-full border rounded-lg px-3 py-2 text-sm" required>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()" class="px-4 py-2 border rounded-lg text-sm">Batal</button>
                <button type="submit" class="px-4 py-2 bg-yellow-500 text-white rounded-lg text-sm">Update</button>
            </div>
        </form>
    </div>
</div>

<div id="modalEditSumber" class="fixed inset-0 hidden z-50 items-center justify-center">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6">
        <h2 class="text-lg font-bold mb-4 text-blue-600">Edit Sumber</h2>

        <form action="Configuration/update_sumber.php" method="POST" class="space-y-4">
            <input type="hidden" name="id" id="edit_sumber_id">

            <input type="text" name="sumber_pengadaan" id="edit_sumber_nama"
                class="w-full border rounded-lg px-3 py-2 text-sm" required>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()" class="px-4 py-2 border rounded-lg text-sm">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg text-sm">Update</button>
            </div>
        </form>
    </div>
</div>

<div id="modalEditLokasi" class="fixed inset-0 hidden z-50 items-center justify-center">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6">
        <h2 class="text-lg font-bold mb-4 text-green-600">Edit Lokasi</h2>

        <form action="Configuration/update_lokasi.php" method="POST" class="space-y-4">
            <input type="hidden" name="id" id="edit_lokasi_id">

            <input type="text" name="lokasi" id="edit_lokasi_nama"
                class="w-full border rounded-lg px-3 py-2 text-sm" required>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()" class="px-4 py-2 border rounded-lg text-sm">Batal</button>
                <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm">Update</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL RESTORE -->
<div id="modalRestore"
class="fixed inset-0 hidden z-50 items-center justify-center">
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl p-6">
        <div class="flex justify-between items-center mb-5">
            <h2 class="text-xl font-bold text-emerald-600">
                Restore Master Data
            </h2>

            <button onclick="closeModal()"
                class="text-slate-500 hover:text-red-500 text-xl">
                ✕
            </button>
        </div>
        <div class="grid md:grid-cols-3 gap-6">

            <!-- KATEGORI -->
            <div>
                <h3 class="font-bold text-yellow-600 mb-3">
                    Kategori
                </h3>
                <div class="space-y-2">
                <?php while($k = mysqli_fetch_assoc($dataKategoriNonaktif)) : ?>
                    <div class="flex justify-between items-center bg-gray-50 px-3 py-2 rounded-lg">
                        <span class="text-sm">
                            <?= $k['nama_kategori'] ?>
                        </span>
                        <button
                            onclick="restoreData(
                                'kategori',
                                <?= $k['id_kategori'] ?>
                            )"
                            class="text-xs bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-1 rounded-lg">
                            Restore
                        </button>
                    </div>
                <?php endwhile; ?>
                </div>
            </div>

            <!-- SUMBER -->
            <div>
                <h3 class="font-bold text-blue-600 mb-3">
                    Sumber
                </h3>
                <div class="space-y-2">
                <?php while($s = mysqli_fetch_assoc($dataSumberNonaktif)) : ?>
                    <div class="flex justify-between items-center bg-gray-50 px-3 py-2 rounded-lg">
                        <span class="text-sm">
                            <?= $s['nama_sumber'] ?>
                        </span>
                        <button
                            onclick="restoreData(
                                'sumber',
                                <?= $s['id_sumber_pengadaan'] ?>
                            )"
                            class="text-xs bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-1 rounded-lg">
                            Restore
                        </button>
                    </div>
                <?php endwhile; ?>
                </div>
            </div>

            <!-- LOKASI -->
            <div>
                <h3 class="font-bold text-green-600 mb-3">
                    Lokasi
                </h3>
                <div class="space-y-2">
                <?php while($l = mysqli_fetch_assoc($dataLokasiNonaktif)) : ?>
                    <div class="flex justify-between items-center bg-gray-50 px-3 py-2 rounded-lg">
                        <span class="text-sm">
                            <?= $l['nama_lokasi'] ?>
                        </span>
                        <button
                            onclick="restoreData(
                                'lokasi',
                                <?= $l['id_lokasi'] ?>
                            )"
                            class="text-xs bg-emerald-500 hover:bg-emerald-600 text-white px-3 py-1 rounded-lg">
                            Restore
                        </button>
                    </div>
                <?php endwhile; ?>
                </div>
            </div>
        </div>
    </div>
</div>

</main>

<!-- SCRIPT -->
<!-- SWEETALERT -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Alert untuk Sumber Pengadaan -->
<?php if(isset($_GET['error']) && $_GET['error'] == 'sudah_ada') : ?>
<script>
Swal.fire({
    icon: 'warning',
    title: 'Data Sudah Ada',
    text: 'Nama sumber pengadaan sudah terdaftar.',
    confirmButtonColor: '#2563eb'
});
</script>
<?php endif; ?>
<?php if(isset($_GET['nonaktif'])) : ?>
<script>
Swal.fire({
    icon: 'question',
    title: 'Data Nonaktif Ditemukan',
    text: 'Aktifkan kembali data ini?',
    showCancelButton: true,
    confirmButtonText: 'Ya, Aktifkan',
    cancelButtonText: 'Batal',
    confirmButtonColor: '#16a34a',
    cancelButtonColor: '#dc2626'
}).then((result) => {
    if(result.isConfirmed){
        window.location.href='Configuration/aktifkan_sumber.php?id=<?= $_GET['nonaktif'] ?>';
    }
});
</script>

<!-- Tambahkan alert untuk Kategori -->
<?php endif; ?>
<?php if(isset($_GET['error']) && $_GET['error'] == 'kategori_sudah_ada') : ?>
<script>
Swal.fire({
    icon: 'warning',
    title: 'Data Sudah Ada',
    text: 'Nama kategori sudah terdaftar.',
    confirmButtonColor: '#eab308'
});
</script>
<?php endif; ?>
<?php if(isset($_GET['kategori_nonaktif'])) : ?>
<script>
Swal.fire({
    icon: 'question',
    title: 'Kategori Nonaktif Ditemukan',
    text: 'Aktifkan kembali kategori ini?',
    showCancelButton: true,
    confirmButtonText: 'Ya, Aktifkan',
    cancelButtonText: 'Batal',
    confirmButtonColor: '#16a34a',
    cancelButtonColor: '#dc2626'
}).then((result) => {
    if(result.isConfirmed){
        window.location.href='Configuration/aktifkan_kategori.php?id=<?= $_GET['kategori_nonaktif'] ?>';
    }
});
</script>
<?php endif; ?>

<!-- // Tambahkan alert untuk lokasi -->
<?php if(isset($_GET['error']) && $_GET['error'] == 'lokasi_sudah_ada') : ?>
<script>
Swal.fire({
    icon: 'warning',
    title: 'Data Sudah Ada',
    text: 'Nama lokasi sudah terdaftar.',
    confirmButtonColor: '#16a34a'
});
</script>
<?php endif; ?>
<?php if(isset($_GET['lokasi_nonaktif'])) : ?>
<script>
Swal.fire({
    icon: 'question',
    title: 'Lokasi Nonaktif Ditemukan',
    text: 'Aktifkan kembali lokasi ini?',
    showCancelButton: true,
    confirmButtonText: 'Ya, Aktifkan',
    cancelButtonText: 'Batal',
    confirmButtonColor: '#16a34a',
    cancelButtonColor: '#dc2626'
}).then((result) => {
    if(result.isConfirmed){
        window.location.href='Configuration/aktifkan_lokasi.php?id=<?= (int)$_GET['lokasi_nonaktif'] ?>';
    }
});
</script>

<?php endif; ?>

<style>
.swal2-popup{
    font-family: 'Lexend', sans-serif !important;
    border-radius: 20px !important;
}

.swal2-title{
    font-weight: 700 !important;
}

.swal2-html-container{
    font-family: 'Lexend', sans-serif !important;
}

.swal-confirm{
    border-radius: 12px !important;
    font-family: 'Lexend', sans-serif !important;
    font-weight: 600 !important;
    padding: 10px 22px !important;
}

.swal-cancel{
    border-radius: 12px !important;
    font-family: 'Lexend', sans-serif !important;
    font-weight: 600 !important;
    padding: 10px 22px !important;
}
</style>

<script>
function openModal(type){
    closeModal();

    document.getElementById("overlay").classList.remove("hidden");

    if(type === 'kategori'){
        show("modalKategori");
    }
    if(type === 'sumber'){
        show("modalSumber");
    }
    if(type === 'lokasi'){
        show("modalLokasi");
    }
}

function show(id){
    let modal = document.getElementById(id);
    modal.classList.remove("hidden");
    modal.classList.add("flex");
}

function closeModal(){
    document.getElementById("overlay").classList.add("hidden");

    document.querySelectorAll('[id^="modal"]').forEach(m => {
        m.classList.add("hidden");
        m.classList.remove("flex");
    });
}

// Ganti nama dari openEditKategori menjadi editKategori agar match dengan HTML
function editKategori(id, nama){
    openOverlay();
    show("modalEditKategori");

    document.getElementById("edit_kategori_id").value = id;
    document.getElementById("edit_kategori_nama").value = nama;
}

// Ganti nama dari openEditSumber menjadi editSumber
function editSumber(id, nama){
    openOverlay();
    show("modalEditSumber");

    document.getElementById("edit_sumber_id").value = id;
    document.getElementById("edit_sumber_nama").value = nama;
}

// Ganti nama dari openEditLokasi menjadi editLokasi
function editLokasi(id, nama){
    openOverlay();
    show("modalEditLokasi");

    document.getElementById("edit_lokasi_id").value = id;
    document.getElementById("edit_lokasi_nama").value = nama;
}

function openOverlay(){
    document.getElementById("overlay").classList.remove("hidden");
}

function deleteData(type, id){

    let url = "";

    if(type === "kategori"){
        url = "Configuration/delete_kategori.php?id=" + id;
    }

    if(type === "sumber"){
        url = "Configuration/delete_sumber.php?id=" + id;
    }

    if(type === "lokasi"){
        url = "Configuration/delete_lokasi.php?id=" + id;
    }

    Swal.fire({
        icon: 'warning',
        title: 'Yakin ingin menghapus?',
        text: 'Data akan dinonaktifkan dari sistem.',
        showCancelButton: true,
        confirmButtonColor: '#16a34a',
        cancelButtonColor: '#dc2626',
        confirmButtonText: 'Ya, Nonaktifkan!',
        cancelButtonText: 'Batal',
        background: '#ffffff',
        customClass: {
            confirmButton: 'swal-confirm',
            cancelButton: 'swal-cancel'
        }
    }).then((result) => {

        if(result.isConfirmed){
            window.location.href = url;
        }

    });
}

function openRestoreModal(){

    openOverlay();

    show("modalRestore");
}

function restoreData(type, id){

    let url = "";

    if(type === "kategori"){
        url = "Configuration/aktifkan_kategori.php?id=" + id;
    }

    if(type === "sumber"){
        url = "Configuration/aktifkan_sumber.php?id=" + id;
    }

    if(type === "lokasi"){
        url = "Configuration/aktifkan_lokasi.php?id=" + id;
    }

    Swal.fire({
        icon: 'question',
        title: 'Aktifkan kembali data?',
        text: 'Data akan kembali muncul di sistem.',
        showCancelButton: true,
        confirmButtonColor: '#16a34a',
        cancelButtonColor: '#dc2626',
        confirmButtonText: 'Ya, Aktifkan',
        cancelButtonText: 'Batal'
    }).then((result) => {

        if(result.isConfirmed){
            window.location.href = url;
        }

    });

}
</script>
