<?php
require_once __DIR__ . '/../Configuration/auth.php';
require_once __DIR__ . '/../Configuration/check_role.php';

checkRole(['kepala_sekolah']);
include 'Configuration/config.php';

// Menghitung Statistik Ringkas
$stats_query = mysqli_query($conn, "
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN approval = 'approved' THEN 1 ELSE 0 END) as approved,
        SUM(CASE WHEN approval = 'pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN approval = 'rejected' THEN 1 ELSE 0 END) as rejected
    FROM pengembalian
");
$stats = mysqli_fetch_assoc($stats_query);

$query = mysqli_query($conn, "
SELECT 
    k.*, 
    p.nama_peminjam,
    p.keperluan,
    p.tanggal_pinjam,
    b.nama AS nama_barang
FROM pengembalian k
JOIN peminjaman p ON k.id_peminjaman = p.id_peminjaman
JOIN barang b ON p.id_barang = b.id
WHERE k.approval = 'approved'
ORDER BY k.tanggal_kembali DESC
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
                <h3 class="text-lg font-black text-slate-800 dark:text-white">Log Pengembalian Barang</h3>
                <p class="text-xs text-slate-500 font-medium">Monitoring dan persetujuan barang yang telah dikembalikan</p>
            </div>
            <button onclick="window.location.reload()" class="p-2 bg-white dark:bg-slate-800 rounded-lg border border-emerald-100 text-emerald-600 hover:bg-emerald-50 transition">
                <span class="material-symbols-outlined text-sm">refresh</span>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 dark:bg-slate-800/50 border-b border-emerald-50 dark:border-slate-800">
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Info Peminjaman</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Peminjam & Keperluan</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Timeline</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Kondisi Akhir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-50 dark:divide-slate-800">
                    <?php while($row = mysqli_fetch_assoc($query)) { ?>
                    <tr class="hover:bg-emerald-50/30 dark:hover:bg-slate-800/30 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-[10px] font-bold text-emerald-600 dark:text-emerald-400">#<?= $row['id_peminjaman'] ?></span>
                                <span class="text-sm font-black text-slate-800 dark:text-white uppercase"><?= $row['nama_barang'] ?></span>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-slate-700 dark:text-slate-200"><?= $row['nama_peminjam'] ?></span>
                                <span class="text-xs text-slate-500 italic max-w-[200px] truncate" title="<?= $row['keperluan'] ?>"><?= $row['keperluan'] ?></span>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="flex flex-col text-right">
                                    <span class="text-[10px] font-bold text-slate-400 italic">Pinjam</span>
                                    <span class="text-xs font-bold text-slate-600 dark:text-slate-400"><?= date('d M Y', strtotime($row['tanggal_pinjam'])) ?></span>
                                </div>
                                <span class="text-emerald-300">→</span>
                                <div class="flex flex-col">
                                    <span class="text-[10px] font-bold text-emerald-500 italic">Kembali</span>
                                    <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400"><?= date('d M Y', strtotime($row['tanggal_kembali'])) ?></span>
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="inline-flex items-center gap-2 px-3 py-1 bg-slate-100 dark:bg-slate-800 rounded-lg border border-slate-200 dark:border-slate-700">
                                <span class="text-xs font-medium text-slate-700 dark:text-slate-300 italic">"<?= $row['kondisi_barang'] ?>"</span>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 bg-slate-50 dark:bg-slate-800/30 text-[10px] font-bold text-slate-400 text-center uppercase tracking-[0.2em]">
            Sistem Inventaris PAUD - Manajemen Pengembalian
        </div>
    </div>
</main>