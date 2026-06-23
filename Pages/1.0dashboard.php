<?php
require_once __DIR__ . '/../Configuration/auth.php';
require_once __DIR__ . '/../Configuration/check_role.php';

checkRole(['admin','tata_usaha']);

include __DIR__ . '/../Configuration/config.php';

// =======================
// TOTAL BARANG
// =======================
$q_barang = mysqli_query($conn, "SELECT COUNT(*) as total FROM barang");
$total_barang = mysqli_fetch_assoc($q_barang)['total'];

// =======================
// TOTAL DIPINJAM (VERSI SIMPEL & AKURAT)
// =======================
$q_pinjam = mysqli_query($conn, "
    SELECT COUNT(*) as total 
    FROM peminjaman 
    WHERE approval = 'approved' 
    AND status = 'Dipinjam'
");
$result_pinjam = mysqli_fetch_assoc($q_pinjam);
$total_dipinjam = $result_pinjam['total'] ?? 0;
// =======================
// BARANG RUSAK
// =======================
$q_rusak = mysqli_query($conn, "
SELECT COUNT(*) as total 
FROM barang 
WHERE kondisi IN ('Rusak')
");
$total_rusak = mysqli_fetch_assoc($q_rusak)['total'];

// =======================
// RIWAYAT TERBARU
// =======================
$q_riwayat = mysqli_query($conn, "
SELECT 
    p.*,
    b.nama as nama_barang,
    k.tanggal_kembali
FROM peminjaman p
JOIN barang b ON p.id_barang = b.id
LEFT JOIN pengembalian k ON k.id_peminjaman = p.id_peminjaman
ORDER BY p.tanggal_pinjam DESC
LIMIT 5
");

// =======================
// DATA TERLAMBAT
// =======================
$query_terlambat = mysqli_query($conn, "
SELECT 
    p.*, 
    b.nama AS nama_barang,
    DATEDIFF(CURDATE(), p.batas_kembali) AS terlambat_hari
FROM peminjaman p
JOIN barang b ON p.id_barang = b.id
WHERE p.status = 'Dipinjam'
AND p.approval = 'approved'
AND p.batas_kembali < CURDATE()
ORDER BY p.batas_kembali ASC 
LIMIT 5
");

// =======================
// DATA CHART 7 HARI
// =======================
$data_chart = [];
$label_chart = [];

for ($i = 6; $i >= 0; $i--) {
    $tanggal = date('Y-m-d', strtotime("-$i days"));

    $q = mysqli_query($conn, "
        SELECT COUNT(*) as total 
        FROM peminjaman 
        WHERE DATE(tanggal_pinjam) = '$tanggal'
        AND approval = 'approved'
    ");

    $result = mysqli_fetch_assoc($q);

    $data_chart[] = $result['total'];
    $label_chart[] = date('D', strtotime($tanggal)); // Sen, Sel, dll
}

?>

<main class="flex-1 bg-background-light dark:bg-background-dark min-h-screen">
        
    <div class="p-8 max-w-7xl mx-auto space-y-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-slate-900 rounded-xl p-6 border border-emerald-100 dark:border-slate-800 shadow-sm flex flex-col gap-2">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[#617589] dark:text-slate-400 text-sm font-medium uppercase tracking-wide">Total Items</span>
                <div class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary-dark">inventory_2</span>
                </div>
            </div>
        <p class="text-[#111418] dark:text-white text-3xl font-bold leading-tight"><?= $total_barang ?></p>
        <div class="flex items-center gap-1 mt-1">
            <span class="text-[#617589] dark:text-slate-400 text-xs">Total Barang Paud Restu</span>
        </div>
        </div>
            <div class="bg-white dark:bg-slate-900 rounded-xl p-6 border border-emerald-100 dark:border-slate-800 shadow-sm flex flex-col gap-2">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[#617589] dark:text-slate-400 text-sm font-medium uppercase tracking-wide">Dipinjam</span>
                    <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center">
                        <span class="material-symbols-outlined text-amber-600">pan_tool</span>
                    </div>
                </div>
            <p class="text-[#111418] dark:text-white text-3xl font-bold leading-tight"><?= $total_dipinjam ?></p>
            <div class="flex items-center gap-1 mt-1">
                <span class="text-[#617589] dark:text-slate-400 text-xs">Aktif hari ini</span>
            </div>
            </div>
            <div class="bg-white dark:bg-slate-900 rounded-xl p-6 border border-emerald-100 dark:border-slate-800 shadow-sm flex flex-col gap-2">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[#617589] dark:text-slate-400 text-sm font-medium uppercase tracking-wide">Rusak / Perlu Diganti</span>
                    <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center">
                        <span class="material-symbols-outlined text-red-600">report_problem</span>
                    </div>
                </div>
                <p class="text-[#111418] dark:text-white text-3xl font-bold leading-tight"><?= $total_rusak ?></p>
                <div class="flex items-center gap-1 mt-1">
                    <span class="text-[#617589] dark:text-slate-400 text-xs">Tindakan segera</span>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-xl p-6 border border-emerald-100 dark:border-slate-800 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-[#111418] dark:text-white">Aktivitas Peminjaman</h3>
                        <p class="text-sm text-[#617589] dark:text-slate-400">7 hari terakhir</p>
                    </div>
                </div>
                <div class="h-64 flex flex-col items-center  justify-end">
                        <canvas id="chartPeminjaman"></canvas>
                </div>
            </div>
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-emerald-100 dark:border-slate-800 shadow-sm flex flex-col h-full">
                <div class="p-6 border-b border-[#f0f2f4] dark:border-slate-800">
                    <h3 class="text-lg font-bold text-[#111418] dark:text-white">Keterlambatan</h3>
                    <p class="text-sm text-[#617589] dark:text-slate-400">Pemberitahuan pengembalian</p>
                </div>
                <?php while($row = mysqli_fetch_assoc($query_terlambat)) { ?>
                <div class="flex items-start gap-3 p-3 rounded-lg bg-red-50/50 dark:bg-red-500/10 border border-red-100 dark:border-red-900/30">
                    
                    <div class="w-8 h-8 rounded-full bg-red-100 dark:bg-red-900/50 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-red-600 text-sm">priority_high</span>
                    </div>

                    <div class="flex flex-col gap-0.5">
                        <p class="text-xs font-bold text-[#111418] dark:text-white">
                            <?= $row['nama_peminjam'] ?> - <?= $row['nama_barang'] ?>
                        </p>

                        <p class="text-[11px] text-[#617589] dark:text-slate-400">
                            Terlambat <?= $row['terlambat_hari'] ?> hari
                        </p>

                        <!-- <button class="mt-2 text-primary-dark text-[11px] font-bold hover:underline w-fit">
                            Ingatkan Guru
                        </button> -->
                    </div>

                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const chartLabels = <?= json_encode($label_chart); ?>;
const chartData = <?= json_encode($data_chart); ?>;

const ctx = document.getElementById('chartPeminjaman').getContext('2d');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: chartLabels,
        datasets: [{
            label: 'Peminjaman',
            data: chartData,
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

</script>


