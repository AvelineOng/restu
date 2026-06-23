<?php
require_once __DIR__ . '/../Configuration/auth.php';
require_once __DIR__ . '/../Configuration/check_role.php';

checkRole(['admin','tata_usaha']);
include 'Configuration/config.php';

$query = mysqli_query($conn, "
SELECT p.*, b.nama AS nama_barang
FROM peminjaman p
JOIN barang b ON p.id_barang = b.id
ORDER BY p.tanggal_pinjam DESC
");
?>

<main class="mt-6 flex-1 bg-background-light dark:bg-background-dark min-h-screen">
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-emerald-100 dark:border-slate-800 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-emerald-50 dark:border-slate-800 flex items-center justify-between">
                <h3 class="text-base font-bold text-[#111418] dark:text-white">Data Peminjaman</h3>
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
                        <td class="px-6 py-4 text-sm text-[#111418] dark:text-white">
                            <details>
                                <summary class="cursor-pointer truncate max-w-[250px]">
                                    <?= $row['keperluan'] ?>
                                </summary>

                                <div class="mt-2 text-xs text-slate-500 whitespace-normal">
                                    <?= $row['keperluan'] ?>
                                </div>
                            </details>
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
                            <form method="GET" action="Configuration/update_approval.php">
                                <input type="hidden" name="id" value="<?= $row['id_peminjaman'] ?>">

                                <div class="relative inline-block">
                                    <select name="status" onchange="this.form.submit()"
                                        <?php 
                                        // Kalau TU dan sudah bukan pending → disable
                                        if ($role == 'tata_usaha' && $row['approval'] != 'pending') {
                                            echo 'disabled';
                                        }
                                        ?>
                                        class="appearance-none px-3 py-2 pr-8 text-xs font-bold rounded-full border
                                        focus:outline-none focus:ring-2 focus:ring-emerald-400
                                        <?= $row['approval'] == 'approved' ? 'bg-green-100 text-green-700 border-green-200' : '' ?>
                                        <?= $row['approval'] == 'rejected' ? 'bg-red-100 text-red-700 border-red-200' : '' ?>
                                        <?= $row['approval'] == 'pending' ? 'bg-amber-100 text-amber-700 border-amber-200' : '' ?>">
                                        <option value="pending" <?= $row['approval'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="approved" <?= $row['approval'] == 'approved' ? 'selected' : '' ?>>Approved</option>
                                        <option value="rejected" <?= $row['approval'] == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                                    </select>
                                </div>
                            </form>
                        </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
</main>