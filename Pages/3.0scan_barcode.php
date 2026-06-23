<?php
require_once __DIR__ . '/../Configuration/auth.php';
require_once __DIR__ . '/../Configuration/check_role.php';
require_once __DIR__ . '/../Configuration/config.php'; // 🔥 INI YANG KURANG

checkRole(['admin','tata_usaha']);

// ambil kategori
$queryKategori = mysqli_query($conn,"SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>

<main class="flex-1 bg-background-light dark:bg-background-dark min-h-screen">
    <div class="p-8 max-w-7xl mx-auto">
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-emerald-100 dark:border-slate-800 shadow-xl overflow-hidden flex flex-col md:flex-row min-h-[500px]">
            
            <div class="flex-1 p-8 bg-slate-50 dark:bg-slate-900/50 flex flex-col items-center justify-center border-b md:border-b-0 md:border-r border-emerald-50 dark:border-slate-800">
                <div class="w-full max-w-md space-y-6">
                    <div class="text-center -mt-5">
                        <span class="material-symbols-outlined text-4xl text-emerald-600 mb-2">videocam</span>
                        <h3 class="text-lg font-bold text-[#111418] dark:text-white">Kamera Scanner</h3>
                        <p class="text-sm text-[#617589] dark:text-slate-400">Posisikan barcode di dalam kotak pemindaian</p>
                    </div>

                    <div class="relative w-full aspect-square bg-black rounded-xl overflow-hidden border-4 border-emerald-100 dark:border-slate-700 shadow-inner">
    
                    <div id="reader" class="w-full h-full [&_video]:object-cover [&_video]:w-full [&_video]:h-full"></div>

    
                        
                        <div id="scanLoading" class="absolute inset-0 bg-black/60 hidden flex flex-col items-center justify-center z-10">
                            <div class="w-8 h-8 border-4 border-emerald-500 border-t-transparent animate-spin rounded-full"></div>
                            <p class="text-white text-[10px] mt-2 font-bold uppercase tracking-widest">Memproses...</p>
                        </div>

                        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 bg-black/50 backdrop-blur-md px-4 py-2 rounded-full flex items-center gap-2">
                            <span class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
                            <span class="text-[10px] text-white font-bold uppercase tracking-widest">Live Feed</span>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-[#617589] text-xl">keyboard</span>
                            <input 
                                id="barcodeInput"
                                class="w-full bg-white dark:bg-slate-800 border border-emerald-100 dark:border-slate-700 rounded-xl pl-10 pr-4 py-3 text-sm focus:ring-2 focus:ring-emerald-500/50 outline-none transition-all shadow-sm dark:text-white" 
                                placeholder="Masukkan nomor barcode ..." 
                                type="text text-transform: uppercase;"/>
                        </div>
                        <button id="btnCari"
                                class="w-full flex items-center justify-center gap-2 bg-emerald-600 text-white font-bold py-3 px-4 rounded-xl shadow-lg shadow-emerald-200 dark:shadow-none hover:bg-emerald-700 transition-all active:scale-95">
                            <span class="material-symbols-outlined">search</span>
                            <span>Cari Barang</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="w-full md:w-96 p-8 bg-white dark:bg-slate-900 flex flex-col">
                <div class="flex items-center gap-2 mb-6">
                    <span class="material-symbols-outlined text-emerald-600">info</span>
                    <h3 class="text-lg font-bold text-[#111418] dark:text-white">Hasil Scan</h3>
                </div>

                <div class="flex-1 flex flex-col items-center justify-center text-center space-y-4">
                    <div class="w-full space-y-5">
                        <div class="aspect-square w-40 mx-auto rounded-2xl bg-emerald-50 dark:bg-slate-800 flex items-center justify-center border-2 border-dashed border-emerald-200 dark:border-slate-700 overflow-hidden">
                            <img id="fotoBarang" 
                                 class="w-full h-full object-cover hidden" 
                                 src="" 
                                 alt="Foto Barang">
                            <span id="fotoPlaceholder" class="material-symbols-outlined text-4xl text-emerald-200">image</span>
                        </div>

                        <div class="space-y-1">
                            <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest">
                                ID: <span id="idBarang">-</span>
                            </p>
                            <h4 class="text-xl font-bold text-[#111418] dark:text-white">
                                <span id="namaBarang">Menunggu Scan...</span>
                            </h4>
                            <p class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider">
                                Kategori: <span id="kategoriBarang">-</span>
                            </p>
                            <div class="flex flex-wrap justify-center gap-4 mt-2">
                                <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest">
                                    Stok: <span id="stokBarang" class="text-emerald-600">-</span>
                                </p>
                                <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest">
                                    Lokasi: <span id="lokasiBarang" class="text-emerald-600">-</span>
                                </p>
                                <p class="text-[10px] font-bold text-slate-500 dark:text-slate-400 uppercase tracking-widest">
                                    Sumber Pengadaan: <span id="sumberPengadaan" class="text-emerald-600">-</span>
                                </p>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-slate-800/80 p-3 rounded-xl border border-emerald-100 dark:border-slate-700 text-left">
                            <p class="text-[9px] text-[#617589] font-bold uppercase mb-2">Kondisi Barang</p>
                            <div class="flex items-center gap-2">
                                <div class="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 dark:bg-emerald-950 text-emerald-600 dark:text-emerald-400 border border-emerald-100 dark:border-emerald-900">
                                    <span class="material-symbols-outlined text-sm font-bold">check_circle</span>
                                    <span class="text-[11px] font-bold" id="kondisiBarang">-</span>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2 flex flex-col gap-2">
                            <button id="btnEdit" disabled class="w-full py-3 bg-slate-100 dark:bg-slate-800 text-slate-400 font-bold rounded-xl text-sm border border-slate-200 dark:border-slate-700 cursor-not-allowed transition-colors">
                                Edit Data Barang
                            </button>
                            <button id="btnProses" disabled class="w-full py-3 bg-slate-100 dark:bg-slate-800 text-slate-400 font-bold rounded-xl text-sm cursor-not-allowed transition-opacity">
                                Proses Peminjaman
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-emerald-50 dark:border-slate-800 text-center">
                    <p id="lastScanTime" class="text-[10px] text-[#617589] dark:text-slate-500 italic">
                        Belum ada aktivitas scan.
                    </p>
                </div>
            </div>
        </div>

        <!-- MODAL EDIT BARANG -->
        <div id="modalEditBarang" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center p-4">
            <div class="bg-white w-full sm:max-w-md rounded-2xl shadow-2xl overflow-hidden">

                <div class="flex justify-between items-center px-6 py-4 border-b">
                    <h2 class="text-lg font-semibold">Edit Barang</h2>
                    <button onclick="closeEditModal()" class="text-slate-500 hover:text-red-500">
                        ✕
                    </button>
                </div>

                <div class="px-6 pb-6 pt-0">
                    <form method="POST" action="/restu/Configuration/update_barang2.php" class="space-y-4">

                        <input type="hidden" name="id" id="edit_id">

                        <div>
                            <label class="text-xs font-bold text-slate-500">Nama</label>
                            <input type="text" name="nama" id="edit_nama"
                                class="w-full mt-1 border rounded-lg px-3 py-2 text-sm" required>
                        </div>

                        <div>
                            <label class="text-xs font-bold text-slate-500">Kategori</label>

                            <select name="kategori" id="edit_kategori"
                            class="w-full mt-1 border rounded-lg px-3 py-2 text-sm" required>

                                <?php
                                $queryKategori2 = mysqli_query($conn,"
                                    SELECT * FROM kategori
                                    WHERE status = 'aktif'
                                    ORDER BY nama_kategori ASC
                                ");

                                while($k = mysqli_fetch_assoc($queryKategori2)) :
                                ?>
                                    <option value="<?= $k['id_kategori']; ?>">
                                        <?= $k['nama_kategori']; ?>
                                    </option>
                                <?php endwhile; ?>

                            </select>
                        </div>

                        <div>
                            <label class="text-xs font-bold text-slate-500">Stok</label>
                            <input type="number" name="stok" id="edit_stok"
                            class="w-full mt-1 border rounded-lg px-3 py-2 text-sm bg-gray-100"
                            readonly>
                        </div>

                        <div>
                            <label class="text-xs font-bold text-slate-500">Lokasi</label>

                            <select name="id_lokasi" id="edit_lokasi"
                            class="w-full mt-1 border rounded-lg px-3 py-2 text-sm" required>

                                <option value="">Pilih Lokasi</option>

                                <?php
                                $queryLokasi2 = mysqli_query($conn,"
                                    SELECT *
                                    FROM lokasi
                                    WHERE status = 'aktif'
                                    ORDER BY nama_lokasi ASC
                                ");

                                while($l = mysqli_fetch_assoc($queryLokasi2)) :
                                ?>
                                    <option value="<?= $l['id_lokasi']; ?>">
                                        <?= $l['nama_lokasi']; ?>
                                    </option>
                                <?php endwhile; ?>

                            </select>
                        </div>

                        <div>
                            <label class="text-xs font-bold text-slate-500">Sumber Pengadaan</label>

                            <select name="id_sumber_pengadaan" id="edit_sumber_pengadaan"
                            class="w-full mt-1 border rounded-lg px-3 py-2 text-sm" required>

                                <option value="">Pilih Sumber</option>

                                <?php
                                $querySumber = mysqli_query($conn,"
                                    SELECT *
                                    FROM sumber_pengadaan
                                    WHERE status = 'aktif'
                                    ORDER BY nama_sumber ASC
                                ");

                                while($s = mysqli_fetch_assoc($querySumber)) :
                                ?>
                                    <option value="<?= $s['id_sumber_pengadaan']; ?>">
                                        <?= $s['nama_sumber']; ?>
                                    </option>
                                <?php endwhile; ?>

                            </select>
                        </div>

                        <div>
                            <label class="text-xs font-bold text-slate-500">Kondisi</label>
                            <select name="kondisi" id="edit_kondisi"
                                class="w-full mt-1 border rounded-lg px-3 py-2 text-sm" required>
                                <option value="Sangat Baik">Sangat Baik</option>
                                <option value="Baik">Baik</option>
                                <option value="Cukup">Cukup</option>
                                <option value="Rusak">Rusak</option>
                            </select>
                        </div>

                        <div class="flex justify-end gap-3 pt-4">
                            <button type="button" onclick="closeEditModal()"
                                class="px-4 py-2 border rounded-lg">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-4 py-2 bg-emerald-600 text-white rounded-lg font-bold">
                                Update
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>

        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-emerald-100 dark:border-slate-800 shadow-sm flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-emerald-600 dark:text-emerald-400 text-2xl">history</span>
                </div>
                <div>
                    <p class="text-xs text-[#617589] font-bold uppercase tracking-wider mb-1">Status Scanner</p>
                    <p id="scannerStatus" class="text-sm font-bold text-emerald-600">Aktif & Ready</p>
                </div>
            </div>
            </div>
    </div>
</main>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    let lastScanned = null;
    let isProcessing = false;
    const html5QrCode = new Html5Qrcode("reader");

    // Konfigurasi Scanner
    const config = {
        fps: 20,
        qrbox: (viewfinderWidth, viewfinderHeight) => {
            // Gunakan 80% dari dimensi terkecil agar kotak putih tetap proporsional (kotak)
            let minEdge = Math.min(viewfinderWidth, viewfinderHeight);
            let qrboxSize = Math.floor(minEdge * 0.8);
            return { width: qrboxSize, height: qrboxSize };
        },
        // Memberi tahu library untuk mencoba mengambil resolusi yang lebih tinggi jika tersedia
        videoConstraints: {
            aspectRatio: 1.0 // Meminta input kamera sedekat mungkin dengan kotak
        }
    };

    // Start Camera
    Html5Qrcode.getCameras().then(devices => {
        if (devices && devices.length > 0) {
            // Gunakan kamera belakang jika tersedia, jika tidak pakai device pertama
            const backCamera = devices.find(device => device.label.toLowerCase().includes('back'));
            const cameraId = backCamera ? backCamera.id : devices[0].id;
            
            html5QrCode.start(cameraId, config, onScanSuccess)
                .catch(err => console.error("Gagal start camera:", err));
        } else {
            alert("Kamera tidak ditemukan!");
        }
    }).catch(err => {
        console.error("Error akses kamera:", err);
    });

    function onScanSuccess(decodedText) {
        if (isProcessing || decodedText === lastScanned) return;

        isProcessing = true;
        lastScanned = decodedText;
        
        // UI Feedback
        document.getElementById("scanLoading").classList.remove('hidden');
        document.getElementById("barcodeInput").value = decodedText;
        
        // Play Beep (Optional)
        new Audio("https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3").play().catch(()=>{});

        // Cari ke database
        cariBarang(decodedText);

        // Reset debounce setelah 3 detik
        setTimeout(() => {
            isProcessing = false;
            lastScanned = null; 
            document.getElementById("scanLoading").classList.add('hidden');
        }, 3000);
    }

    function cariBarang(barcode) {
    document.getElementById("namaBarang").innerText = "Mencari data...";

    fetch(`/restu/Configuration/get_barcode.php?barcode=${barcode}`)
        .then(res => res.json())
        .then(data => {

            if (data.status === "success") {
                updateUI(data);
                showNotification("Barang ditemukan!", "success");
            } else {
                resetUI();

                if (data.status === "inactive") {
                    document.getElementById("namaBarang").innerText = "Barang Nonaktif";
                    showNotification(data.message || "Barang sudah tidak aktif!", "error");
                } else {
                    document.getElementById("namaBarang").innerText = "Tidak Ditemukan";
                    showNotification(data.message || "Barang tidak ditemukan!", "error");
                }
            }
        })
        .catch(err => {
            console.error(err);

            resetUI();
            document.getElementById("namaBarang").innerText = "Server Error";
            showNotification("Gagal menghubungi server", "error");
        });
}

    function updateUI(item) {
        document.getElementById("namaBarang").innerText = item.nama;
        document.getElementById("kategoriBarang").innerText = item.kategori ?? "-";
        document.getElementById("stokBarang").innerText = item.stok + " Set";
        document.getElementById("lokasiBarang").innerText = item.lokasi ?? "-";
        document.getElementById("sumberPengadaan").innerText = item.sumber_pengadaan ?? "-";
        const kondisiText = document.getElementById("kondisiBarang");
        const kondisiWrapper = kondisiText.parentElement; // div bulatnya

        kondisiText.innerText = item.kondisi;

        // Reset class dulu
        kondisiWrapper.className = "flex items-center gap-1.5 px-2.5 py-1 rounded-full border";

        // Tambah warna sesuai kondisi
        if (item.kondisi === "Sangat Baik") {
            kondisiWrapper.classList.add("bg-green-200", "text-green-800", "border-green-300");
        }
        else if (item.kondisi === "Baik") {
            kondisiWrapper.classList.add("bg-green-100", "text-green-600", "border-green-200");
        }
        else if (item.kondisi === "Cukup") {
            kondisiWrapper.classList.add("bg-yellow-100", "text-yellow-700", "border-yellow-200");
        }
        else if (item.kondisi === "Rusak") {
            kondisiWrapper.classList.add("bg-red-100", "text-red-700", "border-red-200");
        }
        else {
            kondisiWrapper.classList.add("bg-gray-100", "text-gray-600", "border-gray-200");
        }
        document.getElementById("idBarang").innerText = item.id;
        document.getElementById("lastScanTime").innerText = "Terakhir scan: Baru saja";

        // Handle Foto
        const img = document.getElementById("fotoBarang");
        const placeholder = document.getElementById("fotoPlaceholder");
        if(item.foto) {
            img.src = "data:image/jpeg;base64," + item.foto;
            img.classList.remove('hidden');
            placeholder.classList.add('hidden');
        }

        // Aktifkan Tombol
        const btnEdit = document.getElementById("btnEdit");
        // Di dalam function updateUI(item)
        btnEdit.onclick = function () {
            document.getElementById("edit_id").value = item.id;
            document.getElementById("edit_nama").value = item.nama;
            document.getElementById("edit_kategori").value = item.id_kategori;
            document.getElementById("edit_stok").value = item.stok;
            
            document.getElementById("edit_lokasi").value = item.id_lokasi; 
            document.getElementById("edit_sumber_pengadaan").value = item.id_sumber_pengadaan;
            
            document.getElementById("edit_kondisi").value = item.kondisi;

            document.getElementById("modalEditBarang").classList.remove("hidden");
        };
        

        const btnProses = document.getElementById("btnProses");
        
        btnEdit.disabled = false;
        btnEdit.className = "w-full py-3 bg-emerald-50 dark:bg-emerald-900/20 text-emerald-700 dark:text-emerald-400 font-bold rounded-xl text-sm border border-emerald-100 dark:border-emerald-800/50 hover:bg-emerald-100 transition-colors";
        
        btnProses.disabled = false;
        btnProses.className = "w-full py-3 bg-emerald-600 text-white font-bold rounded-xl text-sm shadow-md hover:bg-emerald-700 transition-opacity";

        btnProses.onclick = function () {
            window.location.href = "/restu/index.php?page=peminjaman"
                + "&id=" + item.id
                + "&nama=" + encodeURIComponent(item.nama)
                + "&barcode=" + encodeURIComponent(item.barcode)
                + "&id_lokasi=" + item.id_lokasi
                + "&lokasi=" + encodeURIComponent(item.lokasi);
        };
    }

    function resetUI() {
        document.getElementById("idBarang").innerText = "-";
        document.getElementById("kategoriBarang").innerText = "-";
        document.getElementById("stokBarang").innerText = "-";
        document.getElementById("lokasiBarang").innerText = "-";
        document.getElementById("kondisiBarang").innerText = "-";
        document.getElementById("sumberPengadaan").innerText = "-";
        document.getElementById("fotoBarang").classList.add('hidden');
        document.getElementById("fotoPlaceholder").classList.remove('hidden');
        
        // Matikan Tombol
        document.getElementById("btnEdit").disabled = true;
        document.getElementById("btnProses").disabled = true;
        // Reset classes to gray (default)
    }

    function showNotification(message, type) {
        const notif = document.createElement("div");
        notif.className = `fixed bottom-5 right-5 px-6 py-3 rounded-xl text-white font-bold shadow-2xl z-50 transform transition-all duration-300 translate-y-20 ${type === 'success' ? 'bg-emerald-600' : 'bg-red-500'}`;
        notif.innerText = message;
        document.body.appendChild(notif);
        
        // Animate in
        setTimeout(() => notif.classList.remove('translate-y-20'), 100);
        // Remove
        setTimeout(() => {
            notif.classList.add('translate-y-20');
            setTimeout(() => notif.remove(), 300);
        }, 3000);
    }

    // Manual Search Click
    document.getElementById("btnCari").addEventListener("click", () => {
        const val = document.getElementById("barcodeInput").value.trim();
        if(val) cariBarang(val);
    });

    function closeEditModal(){
        document.getElementById("modalEditBarang").classList.add("hidden");
    }
</script>