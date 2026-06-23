<?php
require_once __DIR__ . '/../Configuration/auth.php';
require_once __DIR__ . '/../Configuration/check_role.php';

checkRole(['admin','tata_usaha']);
include 'Configuration/config.php';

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
ORDER BY k.tanggal_kembali DESC
");
?>

<main class="mt-6 flex-1 bg-background-light dark:bg-background-dark min-h-screen">
    <div class="bg-white dark:bg-slate-900 rounded-xl border border-emerald-100 dark:border-slate-800 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-emerald-50 dark:border-slate-800 flex items-center justify-between">
                <h3 class="text-base font-bold text-[#111418] dark:text-white">Data Pengembalian</h3>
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
                            <th class="px-6 py-3 text-[10px] font-bold text-[#617589] uppercase">Photo Kondisi</th>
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
                        <?= date('d M Y', strtotime($row['tanggal_kembali'])) ?>
                        </td>
                        <td class="px-6 py-4">
                            <?php if(!empty($row['foto_kondisi'])): ?>
                                <img src="Uploads/Pengembalian/<?= $row['foto_kondisi'] ?>" 
                                     alt="Foto" 
                                     class="w-12 h-12 object-cover rounded-lg border border-slate-200 dark:border-slate-700 cursor-zoom-in"
                                     onclick="window.open(this.src)">
                            <?php else: ?>
                                <span class="text-[10px] italic text-slate-400">No Image</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4">
                            <form method="POST" action="Configuration/update_kondisi_barang.php">
                                <input type="hidden" name="id_pengembalian" value="<?= $row['id_pengembalian'] ?>">
                                <?php 
                                    // Ambil id_barang melalui join atau subquery jika belum ada di $row
                                    $id_peminjaman = $row['id_peminjaman'];
                                    $q_item = mysqli_query($conn, "SELECT id_barang FROM peminjaman WHERE id_peminjaman = '$id_peminjaman'");
                                    $d_item = mysqli_fetch_assoc($q_item);
                                ?>
                                <input type="hidden" name="id_barang" value="<?= $d_item['id_barang'] ?>">

                                <select name="kondisi" onchange="this.form.submit()"
                                    class="appearance-none px-3 py-1.5 text-xs font-bold rounded-full border focus:outline-none focus:ring-2 focus:ring-emerald-400
                                    <?= $row['kondisi_barang'] == 'Sangat Baik' ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : '' ?>
                                    <?= $row['kondisi_barang'] == 'Baik' ? 'bg-blue-100 text-blue-700 border-blue-200' : '' ?>
                                    <?= $row['kondisi_barang'] == 'Cukup' ? 'bg-amber-100 text-amber-700 border-amber-200' : '' ?>
                                    <?= $row['kondisi_barang'] == 'Rusak' ? 'bg-red-100 text-red-700 border-red-200' : '' ?>">
                                    <option value="Sangat Baik" <?= $row['kondisi_barang'] == 'Sangat Baik' ? 'selected' : '' ?>>Sangat Baik</option>
                                    <option value="Baik" <?= $row['kondisi_barang'] == 'Baik' ? 'selected' : '' ?>>Baik</option>
                                    <option value="Cukup" <?= $row['kondisi_barang'] == 'Cukup' ? 'selected' : '' ?>>Cukup</option>
                                    <option value="Rusak" <?= $row['kondisi_barang'] == 'Rusak' ? 'selected' : '' ?>>Rusak</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-6 py-4">
                            <form method="GET" action="Configuration/update_approvalb.php">
                                <input type="hidden" name="id" value="<?= $row['id_pengembalian'] ?>">

                                <div class="relative inline-block">
                                    <select name="status" onchange="this.form.submit()"
                                        class="appearance-none px-3 py-2 pr-8 text-xs font-bold rounded-full border
                                        focus:outline-none focus:ring-2 focus:ring-emerald-400
                                        <?= $row['approval'] == 'approved' ? 'bg-green-100 text-green-700 border-green-200' : '' ?>
                                        <?= $row['approval'] == 'rejected' ? 'bg-red-100 text-red-700 border-red-200' : '' ?>
                                        <?= $row['approval'] == 'pending' ? 'bg-amber-100 text-amber-700 border-amber-200' : '' ?>">
                                        <option value="pending" <?= $row['approval']=='pending'?'selected':'' ?>>Pending</option>
                                        <option value="approved" <?= $row['approval']=='approved'?'selected':'' ?>>Approved</option>
                                        <option value="rejected" <?= $row['approval']=='rejected'?'selected':'' ?>>Rejected</option>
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