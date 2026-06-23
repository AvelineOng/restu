<?php
require_once __DIR__ . '/../Configuration/get_barang.php';
require_once __DIR__ . '/../Configuration/get_kategori.php';
$queryKategori = mysqli_query($conn, "
    SELECT * FROM kategori
    WHERE status='aktif'
    ORDER BY nama_kategori ASC
");
$querySumberPengadaan = mysqli_query($conn,"
    SELECT * FROM sumber_pengadaan
    WHERE status='aktif'
    ORDER BY nama_sumber ASC
");
$queryLokasi = mysqli_query($conn,"
    SELECT * FROM lokasi
    WHERE status='aktif'
    ORDER BY nama_lokasi ASC
");
$queryRestoreBarang = mysqli_query($conn,"
    SELECT 
        barang.id,
        barang.nama,
        barang.barcode,
        kategori.nama_kategori
    FROM barang
    LEFT JOIN kategori 
        ON barang.id_kategori = kategori.id_kategori
    WHERE barang.status='nonaktif'
");
require_once __DIR__ . '/../Configuration/auth.php';
require_once __DIR__ . '/../Configuration/check_role.php';
checkRole(['admin','tata_usaha']);

$page = isset($_GET['page_num']) ? (int)$_GET['page_num'] : 1;
if($page < 1){
    $page = 1;
}
$limit = 5; // jumlah data per halaman

$start = ($page - 1) * $limit;
?>

<main class="flex-1 bg-background-light dark:bg-background-dark min-h-screen">
    <div class="p-8 max-w-7xl mx-auto space-y-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-3 grow max-w-md">
                <div class="relative grow">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#617589] text-xl">search</span>
                    <input id="searchInput" class="w-full bg-white dark:bg-slate-900 border border-emerald-100 dark:border-slate-800 rounded-lg pl-10 pr-4 py-2.5 text-sm focus:ring-2 focus:ring-primary/50 transition-all shadow-sm" placeholder="Cari nama barang, kategori, atau barcode..." type="text"/>
                </div>
                <div class="relative">
                    <button onclick="toggleFilter()" 
                    class="p-2.5 bg-white dark:bg-slate-900 border border-emerald-100 dark:border-slate-800 rounded-lg text-[#617589] hover:bg-emerald-50 transition-colors shadow-sm">
                        <span class="material-symbols-outlined">filter_list</span>
                    </button>
                    <div id="filterDropdown" 
                    class="hidden absolute right-0 mt-2 w-40 bg-white dark:bg-slate-900 border rounded-lg shadow-lg z-50">
                        <button onclick="sortTable('asc')" 
                        class="block w-full text-left px-4 py-2 text-sm hover:bg-emerald-50">
                            A - Z
                        </button>
                        <button onclick="sortTable('desc')" 
                        class="block w-full text-left px-4 py-2 text-sm hover:bg-emerald-50">
                            Z - A
                        </button>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="Configuration/export_barang.php"
                class="flex items-center gap-2 px-4 py-2.5 bg-white dark:bg-slate-900 border border-emerald-100 dark:border-slate-800 rounded-lg text-sm font-semibold text-[#111418] dark:text-white hover:bg-emerald-50 transition-colors shadow-sm">
                    <span class="material-symbols-outlined text-xl">file_download</span>
                    Export
                </a>
                <button id="btnTambahBarang"
                    class="flex items-center gap-2 px-4 py-2.5 bg-primary-dark text-white rounded-lg text-sm font-bold hover:opacity-90 transition-opacity shadow-sm shadow-emerald-200 dark:shadow-none">
                    <span class="material-symbols-outlined text-xl">add</span>
                    Tambah Barang
                </button>
                <!-- RESTORE -->
                <button id="btnRestoreBarang"
                    class="flex items-center gap-2 px-4 py-2.5 bg-yellow-500 text-white rounded-lg text-sm font-bold hover:bg-yellow-600 transition shadow-sm">
                    <span class="material-symbols-outlined text-xl">restore</span>
                    Restore
                </button>
            </div>
        </div>

        <!-- MODAL TAMBAH BARANG -->
        <div id="modalBarang" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center p-4">

            <div class="bg-white dark:bg-slate-900 w-full sm:max-w-md max-h-[85vh] rounded-2xl shadow-2xl overflow-hidden flex flex-col">

                <!-- Header -->
                <div class="flex justify-between items-center px-6 py-4 border-b">
                    <h2 class="text-lg font-semibold">
                        Tambah Barang
                    </h2>
                    <button id="closeModal" class="text-slate-500 hover:text-red-500">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <!-- Form -->
                <div class="px-6 py-4 overflow-y-auto">
                    <form id="formBarang" method="POST" action="Configuration/simpan_barang.php" enctype="multipart/form-data" class="space-y-4">
                        <div>
                            <label class="text-xs font-bold text-slate-500">Nama Barang <span class="text-red-500">*</span> </label>
                            <input type="text"
                                class="w-full mt-1 border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-dark"
                                name="nama" required>
                        </div>

                        <div>
                            <label class="text-xs font-bold text-slate-500">Kategori <span class="text-red-500">*</span> </label>
                            <div class="flex gap-2">
                                <select name="id_kategori" required
                                class="w-full mt-1 border border-slate-300 rounded-lg px-3 py-2 text-sm">
                                    <option value="">Pilih Kategori</option>
                                    
                                    <?php while($k = mysqli_fetch_assoc($queryKategori)) : ?>
                                        <option value="<?= $k['id_kategori']; ?>">
                                            <?= $k['nama_kategori']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                    
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="text-xs font-bold text-slate-500">Tahun <span class="text-red-500">*</span></label>
                            <select name="tahun" required class="w-full mt-1 border rounded-lg px-3 py-2 text-sm">
                                <option value="" disabled selected>-- Pilih Tahun --</option>
                                
                                <option value="Sebelum <?= date('Y') ?>">Sebelum <?= date('Y') ?></option>

                                <!-- Cari bagian ini dan ganti nama variabelnya -->
                                <?php 
                                $thn_mulai = date('Y'); // Ganti dari $start ke $thn_mulai
                                $thn_selesai = date('Y') + 5; // Ganti dari $end ke $thn_selesai
                                for($t = $thn_mulai; $t <= $thn_selesai; $t++): ?>
                                    <option value="<?= $t ?>"><?= $t ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div>
                            <label class="text-xs font-bold text-slate-500">Stok</label>
                            <input type="number" name="stok"
                            value="1"
                            min="1"
                            max="1"
                            readonly
                            class="w-full mt-1 border border-slate-300 rounded-lg px-3 py-2 text-sm bg-gray-100">
                        </div>

                        <div>
                            <label class="text-xs font-bold text-slate-500">Kondisi <span class="text-red-500">*</span></label>
                            <select name="kondisi" id="kondisi"
                                class="w-full mt-1 border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-dark bg-white"
                                required>

                                <option value="" disabled selected>Pilih Kondisi</option>
                                <option value="Sangat Baik">Sangat Baik</option>
                                <option value="Baik">Baik</option>
                                <option value="Cukup">Cukup</option>

                            </select>
                        </div>

                        <div>
                            <label class="text-xs font-bold text-slate-500">Sumber Pengadaan <span class="text-red-500">*</span></label>
                            <div class="flex gap-2">
                                <select name="id_sumber_pengadaan"
                                class="w-full mt-1 border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                                
                                    <option value="">Pilih Sumber Pengadaan</option>
                                    
                                    <?php while($s = mysqli_fetch_assoc($querySumberPengadaan)) : ?>
                                        <option value="<?= $s['id_sumber_pengadaan']; ?>">
                                            <?= $s['nama_sumber']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                    
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="text-xs font-bold text-slate-500">Lokasi <span class="text-red-500">*</span> </label>
                            <div class="flex gap-2">
                                <select name="id_lokasi"
                                class="w-full mt-1 border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary-dark" required>
                                
                                    <option value="">Pilih Lokasi</option>
                                    
                                    <?php while($l = mysqli_fetch_assoc($queryLokasi)) : ?>
                                        <option value="<?= $l['id_lokasi']; ?>">
                                            <?= $l['nama_lokasi']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                    
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="text-xs font-bold text-slate-500">Foto Barang <span class="text-red-500">*</span> </label>
                            <input type="file" 
                                name="foto" 
                                accept="image/*" 
                                capture="environment"
                                class="w-full mt-1 border border-slate-300 rounded-lg px-3 py-2 text-sm"
                                required>
                        </div>

                        <div>
                            <label class="text-xs font-bold text-slate-500">Barcode</label>
                            <input type="text" name="barcode" id="barcodeValue"
                                class="w-full mt-1 border border-slate-300 rounded-lg px-3 py-2 text-sm bg-gray-100"
                                readonly>
                        </div>

                        <div class="flex justify-center">
                            <div id="barcodePreview"></div>
                        </div>

                        <input type="hidden" name="barcode_image" id="barcodeImageInput">

                        <div class="flex justify-end gap-3 pt-4">
                            <button type="button" id="batalModal"
                                class="px-4 py-2 text-sm rounded-lg border border-slate-300 hover:bg-slate-100">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-4 py-2 text-sm rounded-lg bg-primary-dark text-white font-bold hover:opacity-90">
                                Simpan
                            </button>
                        </div>
                        
                    </form>
                    <?php if(isset($_GET['restore']) && $_GET['restore'] == 'success'): ?>
                    <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Barang berhasil direstore.',
                        confirmButtonColor: '#16a34a'
                    });
                    </script>
                    <?php endif; ?>

                    <?php if(isset($_GET['status'])): ?>

                        <script>
                        document.addEventListener("DOMContentLoaded", function() {

                            <?php if($_GET['status'] == 'success'): ?>
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: 'Data berhasil disimpan!',
                                    confirmButtonColor: '#10b981'
                                });
                            <?php elseif($_GET['status'] == 'duplicate'): ?>
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Barcode Duplikat!',
                                    text: 'Barcode sudah ada di database.',
                                    confirmButtonColor: '#f59e0b'
                                });
                            <?php elseif($_GET['status'] == 'error'): ?>
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: 'Terjadi kesalahan saat menyimpan data.',
                                    confirmButtonColor: '#ef4444'
                                });
                            <?php endif; ?>

                        });
                        </script>

                        <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- TABLE DATA BARANG -->
        <div class="bg-white dark:bg-slate-900 rounded-xl shadow border border-emerald-100 dark:border-slate-800 overflow-hidden">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-emerald-50 dark:bg-slate-800 text-xs uppercase text-slate-600 dark:text-slate-300">
                    <tr>
                        <th class="px-6 py-3">No.</th>
                        <th class="px-6 py-3">Nama</th>
                        <th class="px-6 py-3">Barang</th>
                        <th class="px-6 py-3">Kategori</th>
                        <th class="px-6 py-3">Tahun</th>
                        <th class="px-6 py-3">Stok</th>
                        <th class="px-6 py-3">Sumber</th>
                        <th class="px-6 py-3">Kondisi</th>
                        <th class="px-6 py-3">Lokasi</th>
                        <th class="px-6 py-3">Barcode</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody id="tableBody" class="divide-y divide-emerald-50 dark:divide-slate-800">
                
                    <?php $no = $start + 1; ?>
                    <?php while($row = mysqli_fetch_assoc($data)): ?>
                    

                    <tr class="data-row hover:bg-emerald-50/50 dark:hover:bg-slate-800/30 transition-colors">
                        <td class="px-6 py-4 text-sm"><?= $no++ ?></td>

                        <td class="px-6 py-4 text-sm"><?= $row['nama'] ?></td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">

                                <!-- FOTO BARANG -->
                                <div class="w-10 h-10 rounded-lg overflow-hidden border cursor-pointer hover:scale-110 transition"
                                    onclick="openImageModal('data:image/jpeg;base64,<?= base64_encode($row['foto']) ?>')">
                                    <img src="data:image/jpeg;base64,<?= base64_encode($row['foto']) ?>"
                                        class="w-full h-full object-cover">
                                </div>
                                <div class="flex flex-col">
                                    
                                    <span class="text-[10px] text-[#617589] font-mono">
                                        ID: <?= $row['id'] ?>
                                    </span>
                                </div>

                            </div>
                        </td>

                        <td class="px-6 py-4 text-sm"><?= $row['nama_kategori'] ?></td>
                        <td class="px-6 py-4 text-sm">
                            <?= $row['tahun'] ?>
                        </td>
                        <td class="px-6 py-4 font-semibold"><?= $row['stok'] ?></td>
                        <td class="px-6 py-4 text-sm">
                            <?= $row['nama_sumber'] ?>
                        </td>

                        <td class="px-6 py-4">
                            <?php
                                $kondisi = $row['kondisi'];

                                if ($kondisi == "Sangat Baik") {
                                    $color = "bg-green-200 text-green-800";
                                } elseif ($kondisi == "Baik") {
                                    $color = "bg-green-100 text-green-600";
                                } elseif ($kondisi == "Cukup") {
                                    $color = "bg-yellow-100 text-yellow-700";
                                } elseif ($kondisi == "Rusak") {
                                    $color = "bg-red-100 text-red-700";
                                } else {
                                    $color = "bg-gray-100 text-gray-600";
                                }
                            ?>
                                <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold uppercase <?= $color ?>">
                                    <?= $kondisi ?>
                                </span>
                        </td>

                        <td class="px-6 py-4 text-sm text-[#617589]">
                            <?= $row['nama_lokasi'] ?>
                        </td>

                        <td class="px-6 py-4">
                            <div class="bg-white p-1 rounded border inline-block cursor-pointer hover:scale-110 transition"
                                onclick="openBarcodeModal('<?= $row['barcode'] ?>','<?= $row['barcode_image'] ?>')">
                                <img src="data:image/png;base64,<?= $row['barcode_image'] ?>"
                                    class="h-8 w-8 ">
                            </div>
                        </td>

                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button 
                                    onclick="openEditModal(
                                        '<?= $row['id'] ?>',
                                        '<?= addslashes($row['nama']) ?>',
                                        '<?= $row['id_kategori'] ?>',
                                        '<?= $row['tahun'] ?>',
                                        '<?= $row['stok'] ?>',
                                        '<?= $row['kondisi'] ?>',
                                        '<?= $row['id_sumber_pengadaan'] ?>',
                                        '<?= $row['id_lokasi'] ?>'
                                    )"
                                    class="p-1.5 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 transition-colors"
                                    title="Edit">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                </button>
                                <button 
                                onclick="confirmDelete(<?= $row['id'] ?>)"
                                class="p-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition-colors"
                                title="Delete">
                                    <span class="material-symbols-outlined text-lg">delete</span>
                                </button>
                            </div>
                        </td>

                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <!-- MODAL RESTORE BARANG -->
            <div id="modalRestoreBarang"
            class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center p-4">
                <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden">
                    <!-- HEADER -->
                    <div class="flex justify-between items-center px-6 py-4 border-b">
                        <h2 class="text-lg font-bold text-yellow-600">
                            Restore Barang
                        </h2>
                        <button onclick="closeRestoreModal()"
                        class="text-slate-500 hover:text-red-500">
                            <span class="material-symbols-outlined">close</span>
                        </button>
                    </div>
                    <!-- CONTENT -->
                    <div class="max-h-[500px] overflow-y-auto">
                        <?php if(mysqli_num_rows($queryRestoreBarang) > 0): ?>
                            <table class="min-w-full text-sm">
                                <thead class="bg-yellow-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left">Nama Barang</th>
                                        <th class="px-4 py-3 text-left">Barcode</th>
                                        <th class="px-4 py-3 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php while($rb = mysqli_fetch_assoc($queryRestoreBarang)) : ?>
                                    <tr class="border-b">
                                        <td class="px-4 py-3">
                                            <?= $rb['nama'] ?>
                                        </td>
                                        <td class="px-4 py-3 font-mono text-sm">
                                            <?= $rb['barcode'] ?>
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <button
                                            onclick="restoreBarang(<?= $rb['id'] ?>)"
                                            class="px-3 py-1.5 bg-green-600 text-white rounded-lg text-xs hover:bg-green-700">

                                                Restore
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="p-6 text-center text-slate-500">
                                Tidak ada barang nonaktif.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- MODAL EDIT BARANG -->
            <div id="modalEditBarang" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center p-4">
                <div class="bg-white w-full sm:max-w-md max-h-[85vh] rounded-2xl shadow-2xl overflow-hidden flex flex-col">

                    <div class="flex justify-between items-center px-6 py-4 border-b">
                        <h2 class="text-lg font-semibold">Edit Barang</h2>
                        <button onclick="closeEditModal()" class="text-slate-500 hover:text-red-500">
                            <span class="material-symbols-outlined">close</span>
                        </button>
                    </div>

                    <div class="px-6 py-4 overflow-y-auto">
                        <form method="POST" action="Configuration/update_barang.php" enctype="multipart/form-data" class="space-y-4">

                            <input type="hidden" name="id" id="edit_id">

                            <div>
                                <label class="text-xs font-bold text-slate-500">Nama Barang<span class="text-red-500">*</span></label>
                                <input type="text" name="nama" id="edit_nama"
                                    class="w-full mt-1 border rounded-lg px-3 py-2 text-sm" required>
                            </div>

                            <div>
                                <label class="text-xs font-bold text-slate-500">Kategori<span class="text-red-500">*</span></label>
                                <select name="id_kategori" id="edit_kategori"
                                class="w-full mt-1 border rounded-lg px-3 py-2 text-sm" required>

                                <?php
                                $queryKategori2 = mysqli_query($conn,"SELECT * FROM kategori WHERE status = 'aktif' ORDER BY nama_kategori ASC");
                                while($k = mysqli_fetch_assoc($queryKategori2)) :
                                ?>
                                    <option value="<?= $k['id_kategori']; ?>">
                                        <?= $k['nama_kategori']; ?>
                                    </option>
                                <?php endwhile; ?>

                                </select>
                            </div>

                            <div>
                                <label class="text-xs font-bold text-slate-500">Tahun <span class="text-red-500">*</span></label>
                                <select name="tahun" id="edit_tahun" required class="w-full mt-1 border rounded-lg px-3 py-2 text-sm">
                                    <option value="" disabled>-- Pilih Tahun --</option>
                                    
                                    <option value="Sebelum <?= date('Y') ?>">Sebelum <?= date('Y') ?></option>

                                    <?php 
                                    $start = date('Y');
                                    $end = date('Y') + 5;
                                    for($t = $start; $t <= $end; $t++): ?>
                                        <option value="<?= $t ?>"><?= $t ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>

                            <div>
                                <label class="text-xs font-bold text-slate-500">Stok</label>
                                <input type="number" name="stok" id="edit_stok"
                                class="w-full mt-1 border rounded-lg px-3 py-2 text-sm bg-gray-100"
                                readonly>
                            </div>

                            <div>
                                <label class="text-xs font-bold text-slate-500">Kondisi</label>
                                <select name="kondisi" id="edit_kondisi"
                                    class="w-full mt-1 border rounded-lg px-3 py-2 text-sm" required>

                                    <option value="Sangat Baik">Sangat Baik</option>
                                    <option value="Baik">Baik</option>
                                    <option value="Cukup">Cukup</option>
                                </select>
                            </div>

                            <div>
                                <label class="text-xs font-bold text-slate-500">Sumber Pengadaan</label>
                                <div class="flex gap-2">
                                    <select name="id_sumber_pengadaan" id="edit_sumber"class="w-full mt-1 border rounded-lg px-3 py-2 text-sm">

                                    <option value="">Pilih Sumber</option>

                                    <?php
                                    $querySumberPengadaan2 = mysqli_query($conn,"SELECT * FROM sumber_pengadaan WHERE status = 'aktif' ORDER BY nama_sumber ASC");
                                    while($s = mysqli_fetch_assoc($querySumberPengadaan2)) :
                                    ?>
                                        <option value="<?= $s['id_sumber_pengadaan']; ?>">
                                            <?= $s['nama_sumber']; ?>
                                        </option>
                                    <?php endwhile; ?>

                                    </select>


                                </div>
                            </div>

                            <div>
                                <label class="text-xs font-bold text-slate-500">Lokasi</label>
                                <select name="id_lokasi" id="edit_lokasi"
                                class="w-full mt-1 border rounded-lg px-3 py-2 text-sm" required>

                                <option value="">Pilih Lokasi</option>

                                <?php
                                $queryLokasi2 = mysqli_query($conn,"SELECT * FROM lokasi WHERE status = 'aktif' ORDER BY nama_lokasi ASC");
                                while($l = mysqli_fetch_assoc($queryLokasi2)) :
                                ?>
                                    <option value="<?= $l['id_lokasi']; ?>">
                                        <?= $l['nama_lokasi']; ?>
                                    </option>
                                <?php endwhile; ?>

                                </select>
                            </div>

                            <div>
                                <label class="text-xs font-bold text-slate-500">Ganti Foto (Opsional)</label>
                                <input type="file" name="foto" class="w-full mt-1 border rounded-lg px-3 py-2 text-sm">
                            </div>

                            <div class="flex justify-end gap-3 pt-4">
                                <button type="button" onclick="closeEditModal()"
                                    class="px-4 py-2 text-sm rounded-lg border">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="px-4 py-2 text-sm rounded-lg bg-primary-dark text-white font-bold">
                                    Update
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

            <!-- MODAL BARCODE PREVIEW -->
            <div id="barcodeModal" class="fixed inset-0 bg-black/60 hidden z-50 flex items-center justify-center p-4">
                <div class="bg-white w-full max-w-md rounded-2xl p-6 text-center space-y-4 relative">

                    <button onclick="closeBarcodeModal()"
                        class="absolute top-3 right-3 text-gray-500 hover:text-red-500">
                        ✕
                    </button>

                    <h3 class="text-lg font-bold">Preview Barcode</h3>

                    <div id="barcodeImageContainer" class="flex justify-center"></div>

                    <p id="barcodeNumber" class="font-mono text-sm"></p>

                    <div class="flex gap-3 justify-center pt-4">
                        <button onclick="downloadBarcode()"
                            class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm">
                            Simpan
                        </button>

                        <button onclick="shareBarcode()"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm">
                            Share
                        </button>
                    </div>
                </div>
            </div>


            <div class="px-6 py-4 border-t border-emerald-50 dark:border-slate-800 flex items-center justify-between bg-white dark:bg-slate-900">
                                
                <div class="flex items-center gap-2">

                    <!-- Tombol Prev -->
                    <a href="?page=data_barang&page_num=<?= max($page-1,1) ?>"
                    class="p-1.5 rounded-lg border border-emerald-100 
                    <?= $page <= 1 ? 'opacity-50 pointer-events-none' : '' ?>">
                        <span class="material-symbols-outlined text-lg">chevron_left</span>
                    </a>

                    <!-- Nomor Halaman -->
                    <?php for($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?page=data_barang&page_num=<?= $i ?>"
                        class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-bold
                        <?= $page == $i ? 'bg-primary-dark text-white' : 'text-[#617589] hover:bg-emerald-50' ?>">
                        <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <!-- Tombol Next -->
                    <a href="?page=data_barang&page_num=<?= min($page+1,$totalPages) ?>"
                    class="p-1.5 rounded-lg border border-emerald-100 
                    <?= $page >= $totalPages ? 'opacity-50 pointer-events-none' : '' ?>">
                        <span class="material-symbols-outlined text-lg">chevron_right</span>
                    </a>

                </div>
            </div>
        </div>

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const btnTambah = document.getElementById("btnTambahBarang");
const modal = document.getElementById("modalBarang");
const closeModal = document.getElementById("closeModal");
const batalModal = document.getElementById("batalModal");
const kategoriInput = document.getElementById("kategori");
const kodeBarangInput = document.getElementById("kodeBarang");

// Simpan nomor terakhir tiap kategori
let kategoriCounter = {};

function tutupModal() {
    modal.classList.add("hidden");
    modal.classList.remove("flex");
}

closeModal.addEventListener("click", tutupModal);
batalModal.addEventListener("click", tutupModal);

// GENERATE BARCODE
const barcodeInput = document.getElementById("barcodeValue");

function generateBarcode() {

    let barcode = "BRG" + Date.now().toString().slice(-8);

    barcodeInput.value = barcode;

    // Kosongkan dulu preview
    document.getElementById("barcodePreview").innerHTML = "";

    new QRCode(document.getElementById("barcodePreview"), {
        text: barcode,
        width: 200,
        height: 200,
        colorDark: "#000000",
        colorLight: "#ffffff",
        correctLevel: QRCode.CorrectLevel.H
    });
}

btnTambah.addEventListener("click", () => {
    modal.classList.remove("hidden");
    modal.classList.add("flex");

    generateBarcode();
});

//Convert Barcode SVG ke Base64
document.getElementById("formBarang").addEventListener("submit", function() {

    const canvas = document.querySelector("#barcodePreview canvas");

    if(canvas){
        const base64 = canvas.toDataURL("image/png").split(',')[1];
        document.getElementById("barcodeImageInput").value = base64;
    }
});

//pop up berhasil
if (window.history.replaceState) {
    const url = new URL(window.location);
    url.searchParams.delete("status");
    window.history.replaceState({}, document.title, url);
}


// SCRIPT POP UP BARCODE PREVIEW
let currentBarcode = "";
let currentBarcodeImage = "";

function openBarcodeModal(barcode, imageBase64) {

    currentBarcode = barcode;
    currentBarcodeImage = imageBase64;

    document.getElementById("barcodeImageContainer").innerHTML =
    `<img src="data:image/png;base64,${imageBase64}" class="w-52">`;

    document.getElementById("barcodeNumber").innerText = barcode;

    document.getElementById("barcodeModal").classList.remove("hidden");
}

function closeBarcodeModal() {
    document.getElementById("barcodeModal").classList.add("hidden");
}

function downloadBarcode() {

    const qrImage = new Image();
    qrImage.src = "data:image/png;base64," + currentBarcodeImage;

    qrImage.onload = function () {

        const canvas = document.createElement("canvas");
        const ctx = canvas.getContext("2d");

        const padding = 40;
        const textHeight = 60;

        canvas.width = qrImage.width + padding;
        canvas.height = qrImage.height + textHeight;

        // Background putih
        ctx.fillStyle = "#ffffff";
        ctx.fillRect(0, 0, canvas.width, canvas.height);

        // Gambar QR di tengah
        ctx.drawImage(qrImage, padding / 2, 20);

        // Tambahkan teks barcode
        ctx.fillStyle = "#000000";
        ctx.font = "bold 28px Arial";   // 🔥 lebih tebal & besar
        ctx.textAlign = "center";
        ctx.fillText(
            currentBarcode,
            canvas.width / 2,
            qrImage.height + 45
        );

        // Convert ke PNG
        const link = document.createElement("a");
        link.href = canvas.toDataURL("image/png");
        link.download = "barcode_" + currentBarcode + ".png";
        link.click();
    };
}

async function shareBarcode() {

    if (navigator.share) {

        const blob = await fetch("data:image/png;base64," + currentBarcodeImage)
            .then(res => res.blob());

        const file = new File([blob], "qrcode.png", { type: blob.type });

        navigator.share({
            title: "Barcode Barang",
            text: "Kode: " + currentBarcode,
            files: [file]
        });

    } else {
        alert("Browser tidak mendukung fitur share.");
    }
}

function openEditModal(id, nama, id_kategori, tahun, stok, kondisi, id_sumber, id_lokasi) {
    const modalEdit = document.getElementById("modalEditBarang");
    
    document.getElementById("edit_id").value = id;
    document.getElementById("edit_nama").value = nama;
    document.getElementById("edit_kategori").value = id_kategori;
    document.getElementById("edit_stok").value = stok;
    document.getElementById("edit_kondisi").value = kondisi;
    document.getElementById("edit_sumber").value = id_sumber;
    document.getElementById("edit_lokasi").value = id_lokasi;

    // Otomatis memilih option yang sesuai, baik itu angka (2024) maupun teks (Sebelum 2024)
    const selectTahun = modalEdit.querySelector('select[name="tahun"]');
    selectTahun.value = tahun;

    modalEdit.classList.remove("hidden");
    modalEdit.classList.add("flex");
}

function closeEditModal() {
    const modalEdit = document.getElementById("modalEditBarang");
    modalEdit.classList.add("hidden");
    modalEdit.classList.remove("flex");
}

function closeEditModal() {
    const modalEdit = document.getElementById('modalEditBarang');
    modalEdit.classList.add('hidden');
    modalEdit.classList.remove('flex');
}

//Delete Barang
function confirmDelete(id) {

    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: "Nonaktifkan barang dari sistem",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {

        if (result.isConfirmed) {
            window.location.href = "Configuration/delete_barang.php?id=" + id;
        }

    });
}

<?php if(isset($_GET['status'])): ?>

document.addEventListener("DOMContentLoaded", function() {

    <?php if($_GET['status'] == 'deleted'): ?>
        Swal.fire({
            icon: 'success',
            title: 'Terhapus!',
            text: 'Data barang berhasil dihapus.',
            confirmButtonColor: '#10b981'
        });
    <?php endif; ?>

});
<?php endif; ?>

//Search Filter
document.getElementById("searchInput").addEventListener("keyup", function() {

    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll(".data-row");

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();

        if(text.includes(keyword)){
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });

});

// buka tutup dropdown
function toggleFilter(){
    document.getElementById("filterDropdown").classList.toggle("hidden");
}

// SORT FUNCTION
function sortTable(order){

    let tbody = document.getElementById("tableBody");
    let rows = Array.from(tbody.querySelectorAll(".data-row"));

    rows.sort((a, b) => {

        let namaA = a.children[0].innerText.toLowerCase();
        let namaB = b.children[0].innerText.toLowerCase();

        return order === 'asc' 
            ? namaA.localeCompare(namaB)
            : namaB.localeCompare(namaA);

    });

    tbody.innerHTML = "";
    rows.forEach(row => tbody.appendChild(row));

    document.getElementById("filterDropdown").classList.add("hidden");
}

// klik luar → tutup dropdown
document.addEventListener("click", function(e){
    let dropdown = document.getElementById("filterDropdown");

    if(!e.target.closest(".relative")){
        dropdown.classList.add("hidden");
    }
});

function openImageModal(imageSrc) {
    Swal.fire({
        imageUrl: imageSrc,
        imageAlt: 'Foto Barang',
        showConfirmButton: false,
        showCloseButton: true,
        background: 'transparent', // Supaya fokus ke gambar
        customClass: {
            image: 'max-w-full rounded-lg shadow-2xl'
        }
    });
}
// ================= RESTORE BARANG =================

const btnRestoreBarang = document.getElementById("btnRestoreBarang");
const modalRestoreBarang = document.getElementById("modalRestoreBarang");

// buka modal
btnRestoreBarang.addEventListener("click", () => {

    modalRestoreBarang.classList.remove("hidden");

});

// tutup modal
function closeRestoreModal(){

    modalRestoreBarang.classList.add("hidden");

}

// restore barang
function restoreBarang(id){

    Swal.fire({
        title: 'Aktifkan kembali barang?',
        text: 'Barang akan muncul kembali ke sistem.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#16a34a',
        cancelButtonColor: '#dc2626',
        confirmButtonText: 'Ya, Restore!',
        cancelButtonText: 'Batal'
    }).then((result) => {

        if(result.isConfirmed){

            window.location.href =
            "Configuration/restore_barang.php?id=" + id;

        }

    });

}

</script>

</main>