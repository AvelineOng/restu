<?php
require_once __DIR__ . '/../Configuration/auth.php';
require_once __DIR__ . '/../Configuration/check_role.php';

checkRole(['guru']);
include 'Configuration/config.php';
$id_user_login = $_SESSION['id_users'];

// Menghitung Statistik Ringkas
$stats_query = mysqli_query($conn, "
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN pg.approval = 'approved' THEN 1 ELSE 0 END) as approved,
        SUM(CASE WHEN pg.approval = 'pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN pg.approval = 'rejected' THEN 1 ELSE 0 END) as rejected
    FROM pengembalian pg
    JOIN peminjaman p 
        ON pg.id_peminjaman = p.id_peminjaman
    WHERE p.id_users = '$id_user_login'
");
$stats = mysqli_fetch_assoc($stats_query);

$query_terlambat = mysqli_query($conn, "
SELECT 
    p.*,
    b.nama AS nama_barang,
    DATEDIFF(CURDATE(), p.batas_kembali) AS terlambat_hari
FROM peminjaman p
JOIN barang b ON p.id_barang = b.id
WHERE p.id_users = '$id_user_login'
AND p.status = 'Dipinjam'
AND p.approval = 'approved'
AND p.batas_kembali < CURDATE()
ORDER BY p.batas_kembali ASC
");
?>

<main class="mt-8 flex-1 bg-background-light dark:bg-background-dark min-h-screen p-6">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-emerald-100 dark:border-slate-800 shadow-sm transition-transform hover:scale-[1.02]">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Pengembalian</p>
            <h4 class="text-2xl font-black text-slate-800 dark:text-white mt-1"><?= $stats['total'] ?? 0 ?></h4>
        </div>
        <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-emerald-100 dark:border-slate-800 shadow-sm border-l-4 border-l-emerald-500">
            <p class="text-[10px] font-black text-emerald-500 uppercase tracking-widest">Approved</p>
            <h4 class="text-2xl font-black text-slate-800 dark:text-white mt-1"><?= $stats['approved'] ?? 0 ?></h4>
        </div>
        <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-emerald-100 dark:border-slate-800 shadow-sm border-l-4 border-l-amber-500">
            <p class="text-[10px] font-black text-amber-500 uppercase tracking-widest">Pending Review</p>
            <h4 class="text-2xl font-black text-slate-800 dark:text-white mt-1"><?= $stats['pending'] ?? 0 ?></h4>
        </div>
        <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-emerald-100 dark:border-slate-800 shadow-sm border-l-4 border-l-red-500">
            <p class="text-[10px] font-black text-red-500 uppercase tracking-widest">Rejected</p>
            <h4 class="text-2xl font-black text-slate-800 dark:text-white mt-1"><?= $stats['rejected'] ?? 0 ?></h4>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-emerald-100 dark:border-slate-800 shadow-md overflow-hidden">
        <div class="px-6 py-5 border-b border-emerald-50 dark:border-slate-800 flex items-center justify-between bg-emerald-50/20">
            <div>
                <h3 class="text-lg font-black text-slate-800 dark:text-white">Peringatan Keterlambatan</h3>
                <p class="text-xs text-slate-500 font-medium">Barang yang belum dikembalikan melewati batas waktu</p>
            </div>
            <button onclick="window.location.reload()" class="p-2 bg-white dark:bg-slate-800 rounded-lg border border-emerald-100 text-emerald-600 hover:bg-emerald-50 transition">
                <span class="material-symbols-outlined text-sm">refresh</span>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-800/50 border-b border-emerald-50 dark:border-slate-800">

                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                            Barang
                        </th>

                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                            Keperluan
                        </th>

                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                            Batas Kembali
                        </th>

                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                            Status
                        </th>

                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-50 dark:divide-slate-800">
                    <?php if(mysqli_num_rows($query_terlambat) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($query_terlambat)) { ?>
                        <tr class="hover:bg-red-50/30 dark:hover:bg-red-900/10 transition-colors">
                            <!-- BARANG -->
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="text-[10px] font-bold text-red-500">
                                        #<?= $row['id_peminjaman'] ?>
                                    </span>

                                    <span class="text-sm font-black text-slate-800 dark:text-white uppercase">
                                        <?= $row['nama_barang'] ?>
                                    </span>
                                </div>
                            </td>
                            <!-- KEPERLUAN -->
                            <td class="px-6 py-4">
                                <span class="text-sm text-slate-700 dark:text-slate-300">
                                    <?= $row['keperluan'] ?>
                                </span>
                            </td>
                            <!-- BATAS -->
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="text-xs font-bold text-red-600">
                                        <?= date('d M Y', strtotime($row['batas_kembali'])) ?>
                                    </span>

                                    <span class="text-[11px] text-red-500">
                                        Terlambat <?= $row['terlambat_hari'] ?> hari
                                    </span>
                                </div>
                            </td>
                            <!-- STATUS -->
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-lg bg-red-100 text-red-700 text-xs font-bold">
                                    BELUM DIKEMBALIKAN
                                </span>
                            </td>
                        </tr>
                        <?php } ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="4" class="px-6 py-10 text-center text-slate-400">
                            Tidak ada keterlambatan pengembalian
                        </td>
                    </tr>

                    <?php endif; ?>

                    </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 bg-slate-50 dark:bg-slate-800/30 text-[10px] font-bold text-slate-400 text-center uppercase tracking-[0.2em]">
            Sistem Inventaris PAUD - Manajemen Pengembalian
        </div>
    </div>
</main>