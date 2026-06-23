<?php
require_once __DIR__ . '/../Configuration/auth.php';
require_once __DIR__ . '/../Configuration/check_role.php';

checkRole(['admin','tata_usaha', 'guru', 'kepala_sekolah']);

include 'Configuration/config.php';


if ($role == 'admin' || $role == 'tata_usaha') {
    $query = mysqli_query($conn, "
    SELECT p.*, b.nama AS nama_barang
    FROM peminjaman p
    JOIN barang b ON p.id_barang = b.id
    ORDER BY p.tanggal_pinjam DESC
    ");
} else {
    $query = mysqli_query($conn, "
    SELECT p.*, b.nama AS nama_barang
    FROM peminjaman p
    JOIN barang b ON p.id_barang = b.id
    WHERE p.id_users = '$id_users'
    ORDER BY p.tanggal_pinjam DESC
    ");
}

?>

<main class="flex-1 bg-background-light dark:bg-background-dark min-h-screen">
    <div class="p-8 max-w-7xl mx-auto">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white dark:bg-slate-900 rounded-xl p-6 border border-emerald-100 dark:border-slate-800 shadow-sm flex flex-col gap-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-[#111418] dark:text-white flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary-dark">barcode_scanner</span>
                                                Scan Barcode Barang
                    </h3>
                </div>
                <div class="relative aspect-video bg-slate-100 dark:bg-slate-800 rounded-xl overflow-hidden border-2 border-dashed border-emerald-200">

                    <!-- INI CONTAINER SCANNER -->
                    <div id="reader" class="w-full h-full"></div>

                    <!-- FRAME SCANNER -->
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none z-10">
                        
                    </div>
                </div>
                <div class="mt-1 flex gap-1">
                    <input 
                        type="text"
                        id="manualBarcode"
                        placeholder="Masukkan barcode manual..."
                        class="flex-1 border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500"
                    >
                    <button 
                        onclick="cariManual()"
                        class="px-4 py-2 bg-emerald-600 text-white rounded-lg font-bold hover:bg-emerald-700">
                        Cari
                    </button>
                </div>
                <div class="p-4 bg-emerald-50 dark:bg-slate-800/50 rounded-lg border border-emerald-100 dark:border-slate-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-white dark:bg-slate-900 flex items-center justify-center border border-emerald-200 dark:border-slate-700">
                            <span class="material-symbols-outlined text-emerald-600">inventory_2</span>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest">
                                ID: <span id="idBarang">-</span>
                            </p>
                            <p class="text-xs text-[#617589] dark:text-slate-400 font-medium uppercase tracking-wider">Barang Terdeteksi</p>
                            <p class="text-sm font-bold text-[#111418] dark:text-white">
                                <span id="namaBarang">Menunggu pemindaian...</span>
                            </p>
                            <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest">
                                Lokasi: <span id="lokasiBarang">-</span>
                            </p>
                            <p class="text-xs text-slate-500">
                                Barcode: <span id="barcodeBarang">-</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-xl p-6 border border-emerald-100 dark:border-slate-800 shadow-sm flex flex-col gap-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-[#111418] dark:text-white flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary-dark">assignment</span>
                        Detail Peminjaman
                    </h3>
                </div>
                <form action="Configuration/simpan_peminjaman.php" method="POST" class="space-y-5" onsubmit="return validasiKeperluan()">
                    <input type="hidden" name="id_barang" id="hiddenIdBarang">
                    <!-- Nama Peminjam -->
                    <input type="hidden" name="id_users" value="<?= $id_users ?>">
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-[#111418] dark:text-slate-200">
                            Nama Peminjam
                        </label>
                        <input 
                            type="text"
                            name="nama_peminjam"
                            value="<?= $nama ?>"
                            readonly
                            class="w-full bg-gray-100 border-none rounded-lg py-2.5 px-4 text-sm"
                        >
                    </div>
                    <!-- Keperluan -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-[#111418] dark:text-slate-200">
                            Keperluan
                        </label>
                        <input 
                            type="text"
                            name="keperluan"
                            placeholder="Contoh: Media pembelajaran di luar kelas..."
                            class="w-full bg-[#f0f2f4] dark:bg-slate-800 border-none rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-primary/50"
                        />
                    </div>
                    <!-- Tanggal Kembali -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-[#111418] dark:text-slate-200">
                            Tanggal untuk Batas Kembali
                        </label>
                        <input 
                            type="date"
                            name="batas_kembali"
                            min="<?= date('Y-m-d') ?>" 
                            class="w-full bg-[#f0f2f4] dark:bg-slate-800 border-none rounded-lg py-2.5 px-4 text-sm focus:ring-2 focus:ring-primary/50"
                            required
                        >
                    </div>
                    <!-- Tombol -->
                    <div class="pt-4 flex gap-3">
                        <button 
                            class="flex-1 bg-primary-dark text-white font-bold py-3 rounded-lg shadow-sm hover:opacity-90 transition-opacity flex items-center justify-center gap-2" 
                            type="submit">
                            <span class="material-symbols-outlined">check_circle</span>
                            Simpan Peminjaman
                        </button>
                        <button 
                            class="px-6 py-3 bg-[#f0f2f4] dark:bg-slate-800 text-[#617589] dark:text-slate-300 font-bold rounded-lg hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-900/20 dark:hover:text-red-400 transition-colors" 
                            type="reset">
                            Reset
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="mt-6 bg-white dark:bg-slate-900 rounded-xl border border-emerald-100 dark:border-slate-800 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-emerald-50 dark:border-slate-800 flex items-center justify-between">
                <h3 class="text-base font-bold text-[#111418] dark:text-white">Peminjaman</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left table-fixed">
                    <thead class="bg-emerald-50/30 dark:bg-slate-800/50 border-b border-emerald-50 dark:border-slate-800">
                        <tr>
                            <th class="px-6 py-3 text-[10px] font-bold text-[#617589] uppercase">ID Peminjaman</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-[#617589] uppercase">Nama Barang</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-[#617589] uppercase">Peminjam</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-[#617589] uppercase">Keperluan</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-[#617589] uppercase">Tanggal Pinjam</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-[#617589] uppercase">Batas Kembali</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-[#617589] uppercase">Status</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-[#617589] uppercase">Approval</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-emerald-50 dark:divide-slate-800">
                        <?php while($row = mysqli_fetch_assoc($query)) { ?>
                        <tr class="hover:bg-emerald-50/50 dark:hover:bg-slate-800/30 transition-colors">
                        <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                        <span class="text-sm font-medium text-[#111418] dark:text-white">
                        <?= $row['id_peminjaman'] ?>
                        </span>
                        </div>
                        </td>
                        <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                        <span class="text-sm font-medium text-green-400">
                        <?= $row['id_barang'] ?>
                        </span>
                        <span class="text-sm font-medium text-[#111418] dark:text-white">
                        <?= $row['nama_barang'] ?>
                        </span>
                        </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-[#111418] dark:text-white">
                        <?= $row['nama_peminjam'] ?>
                        </td>
                        <td class="px-6 py-4 text-sm text-[#111418] dark:text-white max-w-[250px] truncate">
                        <?= $row['keperluan'] ?>
                        </td>
                        <td class="px-6 py-4 text-sm text-amber-600 font-medium">
                        <?= date('d M Y', strtotime($row['tanggal_pinjam'])) ?>
                        </td>
                        <td class="px-6 py-4 text-sm text-amber-600 font-medium">
                        <?= date('d M Y', strtotime($row['batas_kembali'])) ?>
                        </td>
                        <td class="px-6 py-4">
                        <?php if($row['status'] == 'Dipinjam'){ ?>
                            <span class="px-3 py-1 text-xs font-bold text-amber-700 bg-amber-100 rounded-full">
                                Dipinjam
                            </span>
                        <?php } else { ?>
                            <span class="px-3 py-1 text-xs font-bold text-green-700 bg-green-100 rounded-full">
                                Dikembalikan
                            </span>
                        <?php } ?>
                        </td>
                        <td class="px-6 py-4">
                        <?php if($row['approval'] == 'pending'){ ?>
                            <span class="px-3 py-1 text-xs font-bold text-yellow-700 bg-yellow-100 rounded-full">
                                Pending
                            </span>
                        <?php } elseif($row['approval'] == 'approved'){ ?>
                            <span class="px-3 py-1 text-xs font-bold text-green-700 bg-green-100 rounded-full">
                                Approved
                            </span>
                        <?php } else { ?>
                            <span class="px-3 py-1 text-xs font-bold text-red-700 bg-red-100 rounded-full">
                                Rejected
                            </span>
                        <?php } ?>
                        </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
// ===============================
// Ambil parameter dari URL
// ===============================
function getUrlParameter(name) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(name);
}

// ===============================
// Saat halaman siap
// ===============================
window.addEventListener('DOMContentLoaded', () => {

    const idDariUrl = getUrlParameter('id');
    const namaDariUrl = getUrlParameter('nama');
    const barcodeDariUrl = getUrlParameter('barcode');
    const lokasiDariUrl = getUrlParameter('lokasi'); // Pastikan fungsi getUrlParameter sudah ada

    // Jika ada data dari halaman sebelumnya
    if (namaDariUrl && barcodeDariUrl) {
        document.getElementById("idBarang").innerText = decodeURIComponent(idDariUrl);
        document.getElementById("namaBarang").innerText = decodeURIComponent(namaDariUrl);
        document.getElementById("barcodeBarang").innerText = decodeURIComponent(barcodeDariUrl);
        document.getElementById("lokasiBarang").innerText = lokasiDariUrl ? decodeURIComponent(lokasiDariUrl) : "-";
        document.getElementById("hiddenIdBarang").value = decodeURIComponent(idDariUrl);
    }

    // ===============================
    // INPUT MANUAL BARCODE
    // ===============================
    const inputManual = document.getElementById("manualBarcode");

    if (inputManual) {

        // Auto focus biar langsung bisa ketik
        inputManual.focus();

        // Tekan ENTER langsung cari
        inputManual.addEventListener("keypress", function(e) {
            if (e.key === "Enter") {
                e.preventDefault();
                cariManual();
            }
        });
    }

    // ===============================
    // VALIDASI KEPERLUAN
    // ===============================
    const keperluanInput = document.querySelector("textarea[name='keperluan']");

    if (keperluanInput) {
        keperluanInput.addEventListener("input", function() {
            this.value = this.value.replace(/^\s+/, '');
        });
    }

});


// ===============================
// SCANNER SUCCESS
// ===============================
function onScanSuccess(decodedText) {

    // bunyi beep
    new Audio("https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3")
        .play()
        .catch(() => {});

    fetch("/restu/Configuration/getb_peminjaman.php?barcode=" + decodedText)
        .then(response => response.json())
        .then(data => {
            if (data.status === "stok_habis") {
                    alert(data.message);
                    return;
                } else if (data.status === "success") {

                document.getElementById("idBarang").innerText = data.id;
                document.getElementById("lokasiBarang").innerText = data.lokasi;
                document.getElementById("namaBarang").innerText = data.nama;
                document.getElementById("barcodeBarang").innerText = data.barcode;
                document.getElementById("hiddenIdBarang").value = data.id;

            } else {
                if (data.status === "inactive") {
                    alert(data.message);
                } else {
                    alert("Barang tidak ditemukan!");
                }
            }
        })
        .catch(() => {
            alert("Gagal ambil data!");
        });
}


// ===============================
// CARI MANUAL
// ===============================
function cariManual() {

    const input = document.getElementById("manualBarcode");
    const barcode = input.value.trim();

    if (!barcode) {
        alert("Masukkan barcode dulu!");
        return;
    }

    fetch("/restu/Configuration/getb_peminjaman.php?barcode=" + barcode)
        .then(response => response.json())
        .then(data => {
            if (data.status === "stok_habis") {
                alert(data.message);
                return;
            } else if (data.status === "success") {

                document.getElementById("idBarang").innerText = data.id;
                document.getElementById("lokasiBarang").innerText = data.lokasi;
                document.getElementById("namaBarang").innerText = data.nama;
                document.getElementById("barcodeBarang").innerText = data.barcode;
                document.getElementById("hiddenIdBarang").value = data.id;

                // 🔥 clear input biar siap scan lagi
                input.value = "";
                input.focus();

            } else {
                if (data.status === "inactive") {
                    alert(data.message);
                } else {
                    alert("Barang tidak ditemukan!");
                }
            }
        })
        .catch(() => {
            alert("Gagal ambil data!");
        });
}


// ===============================
// VALIDASI FORM
// ===============================
function validasiKeperluan() {

    const idBarang = document.getElementById("hiddenIdBarang").value;
    const keperluan = document.querySelector("input[name='keperluan']").value;

    // VALIDASI BARANG BELUM DISCAN
    if (!idBarang) {
        alert("Barang belum terdeteksi, scan barang terlebih dahulu!");
        return false;
    }

    // VALIDASI SPASI DIAWAL
    if (keperluan.startsWith(" ")) {
        alert("Keperluan tidak boleh diawali spasi!");
        return false;
    }

    return true;
}


// ===============================
// START SCANNER
// ===============================
let html5QrCode = new Html5Qrcode("reader");

html5QrCode.start(
    { facingMode: "environment" }, // kamera belakang
    {
        fps: 10,
        qrbox: 250
    },
    onScanSuccess
).catch(err => {
    console.error("Gagal akses kamera:", err);
});


</script>