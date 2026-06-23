<?php
require_once __DIR__ . '/../Configuration/auth.php';
require_once __DIR__ . '/../Configuration/check_role.php';
require_once __DIR__ . '/../Configuration/config.php';
checkRole(['admin','tata_usaha', 'guru', 'kepala_sekolah']);

// Ambil data dari session
$role_user = $_SESSION['role'] ?? '';
// Pastikan di file login, ID User disimpan ke session 'id_users'
$id_user_login = $_SESSION['id_users'] ?? ''; 

if (in_array($role_user, ['guru', 'kepala_sekolah'])) {
    $filter_guru = " AND p.id_users = '$id_user_login' ";
} else {
    $filter_guru = "";
}

$query_sql = "
    SELECT 
        k.*, 
        p.nama_peminjam,
        p.keperluan,
        p.tanggal_pinjam,
        b.nama AS nama_barang
    FROM pengembalian k
    JOIN peminjaman p ON k.id_peminjaman = p.id_peminjaman
    JOIN barang b ON p.id_barang = b.id
    WHERE 1=1 $filter_guru 
    ORDER BY k.tanggal_kembali DESC
";

$query = mysqli_query($conn, $query_sql);
?>

<main class="flex-1 min-h-screen overflow-y-auto bg-background-light dark:bg-background-dark">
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
                    <span class="material-symbols-outlined text-primary-dark">assignment_returned</span>
                                            Detail Pengembalian
                </h3>
            </div>
            <form method="POST" action="Configuration/proses_pengembalian.php" class="space-y-5" enctype="multipart/form-data" onsubmit="return validasiPengembalian()">
                <input type="hidden" id="hiddenIdBarang" name="id_barang">
                <div class="space-y-2">
                    <label class="text-sm font-bold text-[#111418] dark:text-slate-200">ID Peminjaman</label>
                    <input id="idPeminjaman" name="id_peminjaman"
                    class="w-full bg-[#f0f2f4] dark:bg-slate-800 border-none rounded-lg py-2.5 px-4 text-sm"
                    readonly>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-[#111418] dark:text-slate-200">Nama Peminjam</label>
                    <input id="namaPeminjam"
                    class="w-full bg-[#f0f2f4] dark:bg-slate-800 border-none rounded-lg py-2.5 px-4 text-sm"
                    readonly>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-[#111418] dark:text-slate-200">Kondisi Barang Saat Ini</label>
                    <div class="relative">
                        <input id="kondisiBarangInput" name="kondisi_barang" 
                            class="w-full bg-[#f0f2f4] dark:bg-slate-800 border-none rounded-lg py-2.5 px-4 text-sm" 
                            readonly placeholder="Otomatis terisi...">
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-bold text-[#111418] dark:text-slate-200">Upload Foto Kondisi Barang</label>
                    <div class="relative">
                        <input type="file" name="foto_kondisi" accept="image/*" capture="environment" required
                            class="w-full bg-[#f0f2f4] dark:bg-slate-800 border-2 border-dashed border-emerald-200 dark:border-slate-700 rounded-lg py-2 px-4 text-sm file:mr-4 file:py-1 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                    </div>
                    <p class="text-[10px] text-slate-500">*Ambil foto langsung atau pilih dari galeri</p>
                </div>
                                
                <div class="pt-4 flex gap-3">
                    <button class="flex-1 bg-primary-dark text-white font-bold py-3 rounded-lg shadow-sm hover:opacity-90 transition-opacity flex items-center justify-center gap-2" type="submit">
                        <span class="material-symbols-outlined">check_circle</span>
                                                    Konfirmasi Pengembalian
                    </button>
                    <button class="px-6 py-3 bg-[#f0f2f4] dark:bg-slate-800 text-[#617589] dark:text-slate-300 font-bold rounded-lg hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-900/20 dark:hover:text-red-400 transition-colors" type="reset">
                                                    Reset
                    </button>
                </div>
            </form>
        </div>
    </div>
    <div class="mt-6 bg-white dark:bg-slate-900 rounded-xl border border-emerald-100 dark:border-slate-800 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-emerald-50 dark:border-slate-800 flex items-center justify-between">
                <h3 class="text-base font-bold text-[#111418] dark:text-white">Pengembalian</h3>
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
                            <th class="px-6 py-3 text-[10px] font-bold text-[#617589] uppercase">Tanggal Kembali</th>
                            <th class="px-6 py-3 text-[10px] font-bold text-[#617589] uppercase">Kondisi</th>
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
                        <?= date('d M Y', strtotime($row['tanggal_kembali'])) ?>
                        </td>
                        <td class="px-6 py-4 text-sm text-[#111418] dark:text-white max-w-[250px] truncate">
                        <?= $row['kondisi_barang'] ?>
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

<script src="https://unpkg.com/html5-qrcode"></script>

<script>
// Variabel kontrol agar tidak scan berkali-kali dalam satu waktu
let isProcessing = false;

// 1. Fungsi Utama untuk mengisi semua field form (Hasil Scan & Manual)
function isiFormPeminjaman(data) {
    if (data.status === "success") {
        // Update Info Display (Teks)
        document.getElementById("idBarang").innerText = data.id;
        document.getElementById("namaBarang").innerText = data.nama;
        document.getElementById("lokasiBarang").innerText = data.lokasi;
        document.getElementById("barcodeBarang").innerText = data.barcode;

        // Update Form Input (Value)
        document.getElementById("hiddenIdBarang").value = data.id;
        document.getElementById("idPeminjaman").value = data.id_peminjaman;
        document.getElementById("namaPeminjam").value = data.nama_peminjam;

        // --- UPDATE DI SINI ---
        // Mengisi input kondisi barang yang baru saja diubah jadi input readonly
        const inputKondisi = document.getElementById("kondisiBarangInput");
        if (inputKondisi) {
            inputKondisi.value = data.kondisi || "Tidak diketahui";
        }
    } else {
        alert(data.message || "Data tidak ditemukan atau barang belum dipinjam!");
    }
}
// 2. Handler saat scan Barcode Berhasil
function onScanSuccess(decodedText) {
    if (isProcessing) return; // Cegah double scan
    isProcessing = true;

    // Putar suara beep
    new Audio("https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3").play().catch(()=>{});

    fetch("/restu/Configuration/getb_pengembalian.php?barcode=" + decodedText)
        .then(response => response.json())
        .then(data => {
            console.log("Scan Data:", data);
            isiFormPeminjaman(data);
            
            // Beri jeda 3 detik sebelum scanner bisa memproses barcode lagi
            setTimeout(() => { isProcessing = false; }, 3000);
        })
        .catch(err => {
            console.error("Gagal ambil data:", err);
            isProcessing = false;
        });
}

// 3. Handler untuk Input Manual
function cariManual() {
    const input = document.getElementById("manualBarcode");
    const barcode = input.value.trim();

    if (!barcode) {
        alert("Masukkan barcode dulu!");
        return;
    }

    // Gunakan getb_pengembalian.php (bukan getb_peminjaman) karena ini halaman pengembalian
    fetch("/restu/Configuration/getb_pengembalian.php?barcode=" + barcode)
        .then(response => response.json())
        .then(data => {
            isiFormPeminjaman(data);
            if (data.status === "success") {
                input.value = ""; // Bersihkan input
                input.focus();
            }
        })
        .catch(() => {
            alert("Gagal ambil data!");
        });
}

// 4. Inisialisasi Kamera Scanner
let html5QrCode = new Html5Qrcode("reader");
html5QrCode.start(
    { facingMode: "environment" }, 
    {
        fps: 10,
        qrbox: 250
    },
    onScanSuccess
).catch(err => {
    console.error("Gagal akses kamera:", err);
});

// Fungsi tambahan jika kamu butuh parameter dari URL
function getUrlParameter(name) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(name);
}

//Validasi pengembalian sebelum submit
function validasiPengembalian() {
    const idPeminjaman = document.getElementById("idPeminjaman").value;
    if (!idPeminjaman) {
        alert("Barang belum terdeteksi, scan barcode barang terlebih dahulu!");
        return false;
    }
    return true;
}
</script>


</main>