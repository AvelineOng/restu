<?php
require_once __DIR__ . '/../Configuration/auth.php';
require_once __DIR__ . '/../Configuration/check_role.php';

checkRole(['admin','tata_usaha', 'kepala_sekolah']);

include 'Configuration/config.php';

/* ======================================================
   FILTER
====================================================== */

$dari = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';
$filter_status = $_GET['status'] ?? '';
$filter_kondisi = $_GET['kondisi'] ?? '';
$filter_user = $_GET['user'] ?? '';
$filter_barang = $_GET['barang'] ?? '';

$where = "WHERE 1=1";

/* FILTER TANGGAL */
if (!empty($dari) && !empty($sampai)) {

    $where .= "
    AND DATE(p.tanggal_pinjam)
    BETWEEN '$dari' AND '$sampai'
    ";

}

/* FILTER USER */
if (!empty($filter_user)) {

    $where .= "
    AND p.nama_peminjam
    LIKE '%$filter_user%'
    ";

}

/* FILTER BARANG */
if (!empty($filter_barang)) {

    $where .= "
    AND b.nama
    LIKE '%$filter_barang%'
    ";

}

/* FILTER KONDISI */
if (!empty($filter_kondisi)) {

    $where .= "
    AND (
        k.kondisi_barang = '$filter_kondisi'
        OR p.kondisi = '$filter_kondisi'
    )
    ";

}

/* FILTER STATUS */
if ($filter_status == 'Dipinjam') {

    $where .= "
    AND p.status = 'Dipinjam'
    ";

} elseif ($filter_status == 'Dikembalikan') {

    $where .= "
    AND p.status = 'Dikembalikan'
    ";

} elseif ($filter_status == 'Terlambat') {

    $where .= "
    AND p.status = 'Dipinjam'
    AND p.approval = 'approved'
    AND p.batas_kembali < CURDATE()
    ";

} elseif ($filter_status == 'Belum Kembali') {

    $where .= "
    AND p.status = 'Dipinjam'
    AND p.approval = 'approved'
    ";

}

/* ======================================================
   STATISTIK
====================================================== */

$stats_query = mysqli_query($conn, "
SELECT 
    COUNT(*) as total,

    SUM(
        CASE
            WHEN p.status = 'Dikembalikan'
            THEN 1 ELSE 0
        END
    ) as dikembalikan,

    SUM(
        CASE
            WHEN p.status = 'Dipinjam'
            AND p.approval = 'approved'
            THEN 1 ELSE 0
        END
    ) as dipinjam,

    SUM(
        CASE
            WHEN p.status = 'Dipinjam'
            AND p.approval = 'approved'
            AND p.batas_kembali < CURDATE()
            THEN 1 ELSE 0
        END
    ) as terlambat

FROM peminjaman p

JOIN barang b
ON p.id_barang = b.id

LEFT JOIN pengembalian k
ON k.id_peminjaman = p.id_peminjaman

$where
");

$stats = mysqli_fetch_assoc($stats_query);

/* ======================================================
   TOP USER
====================================================== */

$top_user_query = mysqli_query($conn, "
SELECT 
    p.nama_peminjam,
    COUNT(*) as total_pinjam

FROM peminjaman p

GROUP BY p.nama_peminjam

ORDER BY total_pinjam DESC

LIMIT 5
");

/* ======================================================
   BARANG PALING SERING DIPINJAM
====================================================== */

$barang_populer_query = mysqli_query($conn, "
SELECT 
    b.nama,
    COUNT(*) as total

FROM peminjaman p

JOIN barang b
ON p.id_barang = b.id

GROUP BY p.id_barang

ORDER BY total DESC

LIMIT 5
");

/* ======================================================
   CHART
====================================================== */

$tren_query = mysqli_query($conn, "
SELECT 
    DATE(tanggal_pinjam) as tgl,
    COUNT(*) as jml

FROM peminjaman

WHERE tanggal_pinjam >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)

GROUP BY DATE(tanggal_pinjam)

ORDER BY tgl ASC
");

$tgl_labels = [];
$tgl_data = [];

while($t = mysqli_fetch_assoc($tren_query)) {

    $tgl_labels[] = date('d M', strtotime($t['tgl']));
    $tgl_data[] = $t['jml'];

}

/* ======================================================
   QUERY TABEL
====================================================== */

$query = mysqli_query($conn, "
SELECT 
    p.*,
    b.nama AS nama_barang,

    k.tanggal_kembali,
    k.kondisi_barang,

    DATEDIFF(CURDATE(), p.batas_kembali) as telat_hari

FROM peminjaman p

JOIN barang b
ON p.id_barang = b.id

LEFT JOIN pengembalian k
ON k.id_peminjaman = p.id_peminjaman

$where

ORDER BY p.tanggal_pinjam DESC
");
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<main class="mt-6 flex-1 bg-background-light min-h-screen p-6">

    <!-- ======================================================
         CARD STATISTIK
    ======================================================= -->

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

        <div class="bg-white p-6 rounded-2xl border shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase">
                Total Transaksi
            </p>

            <h2 class="text-3xl font-black mt-2">
                <?= $stats['total'] ?? 0 ?>
            </h2>
        </div>

        <div class="bg-white p-6 rounded-2xl border shadow-sm border-l-4 border-l-green-500">
            <p class="text-xs font-bold text-slate-400 uppercase">
                Dikembalikan
            </p>

            <h2 class="text-3xl font-black text-green-600 mt-2">
                <?= $stats['dikembalikan'] ?? 0 ?>
            </h2>
        </div>

        <div class="bg-white p-6 rounded-2xl border shadow-sm border-l-4 border-l-amber-500">
            <p class="text-xs font-bold text-slate-400 uppercase">
                Masih Dipinjam
            </p>

            <h2 class="text-3xl font-black text-amber-600 mt-2">
                <?= $stats['dipinjam'] ?? 0 ?>
            </h2>
        </div>

        <div class="bg-white p-6 rounded-2xl border shadow-sm border-l-4 border-l-red-500">
            <p class="text-xs font-bold text-slate-400 uppercase">
                Terlambat
            </p>

            <h2 class="text-3xl font-black text-red-600 mt-2">
                <?= $stats['terlambat'] ?? 0 ?>
            </h2>
        </div>

    </div>

    <!-- ======================================================
        CHART
    ====================================================== -->

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

        <!-- CHART STATUS -->
        <div class="bg-white p-6 rounded-2xl border shadow-sm">

            <h4 class="font-bold mb-4">
                Distribusi Status
            </h4>

            <!-- Tambahkan wrapper -->
            <div class="h-[250px] flex justify-center items-center">
                <canvas id="statusChart"></canvas>
            </div>

        </div>

        <!-- CHART TREN -->
        <div class="bg-white p-6 rounded-2xl border shadow-sm">

            <h4 class="font-bold mb-4">
                Aktivitas Peminjaman
            </h4>

            <div class="h-[250px]">
                <canvas id="trenChart"></canvas>
            </div>

        </div>

    </div>

    <!-- ======================================================
         TOP USER & BARANG
    ======================================================= -->

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

        <div class="bg-white p-6 rounded-2xl border shadow-sm">

            <h4 class="font-bold mb-4">
                Pengguna Teraktif
            </h4>

            <div class="space-y-3">

                <?php while($u = mysqli_fetch_assoc($top_user_query)) { ?>

                    <div class="flex justify-between border-b pb-2">

                        <span class="font-medium">
                            <?= $u['nama_peminjam'] ?>
                        </span>

                        <span class="font-bold text-emerald-600">
                            <?= $u['total_pinjam'] ?>x
                        </span>

                    </div>

                <?php } ?>

            </div>

        </div>

        <div class="bg-white p-6 rounded-2xl border shadow-sm">

            <h4 class="font-bold mb-4">
                Barang Paling Sering Dipinjam
            </h4>

            <div class="space-y-3">

                <?php while($b = mysqli_fetch_assoc($barang_populer_query)) { ?>

                    <div class="flex justify-between border-b pb-2">

                        <span class="font-medium">
                            <?= $b['nama'] ?>
                        </span>

                        <span class="font-bold text-amber-600">
                            <?= $b['total'] ?>x
                        </span>

                    </div>

                <?php } ?>

            </div>

        </div>

    </div>

    <!-- ======================================================
         FILTER
    ======================================================= -->

    <div class="bg-white rounded-2xl border shadow-sm mb-8">

        <div class="p-6 border-b">

            <form method="GET"
            class="grid grid-cols-1 md:grid-cols-6 gap-4">

                <input type="hidden" name="page" value="laporan">

                <div>
                    <label class="text-xs font-bold text-slate-400">
                        Dari
                    </label>

                    <input 
                    type="date"
                    id="dari"
                    name="dari"
                    value="<?= $dari ?>"
                    class="w-full mt-1 border rounded-xl px-4 py-2 text-sm">
                </div>

                <div>
                    <label class="text-xs font-bold text-slate-400">
                        Sampai
                    </label>

                    <input 
                    type="date"
                    id="sampai"
                    name="sampai"
                    value="<?= $sampai ?>"
                    class="w-full mt-1 border rounded-xl px-4 py-2 text-sm">
                </div>

                <div>
                    <label class="text-xs font-bold text-slate-400">
                        Status
                    </label>

                    <select name="status"
                    class="w-full mt-1 border rounded-xl px-4 py-2 text-sm">

                        <option value="">Semua</option>
                        <option value="Dipinjam">Dipinjam</option>
                        <option value="Dikembalikan">Dikembalikan</option>
                        <option value="Belum Kembali">Belum Kembali</option>
                        <option value="Terlambat">Terlambat</option>

                    </select>
                </div>

                <div>
                    <label class="text-xs font-bold text-slate-400">
                        Kondisi
                    </label>

                    <select name="kondisi"
                    class="w-full mt-1 border rounded-xl px-4 py-2 text-sm">

                        <option value="">Semua</option>
                        <option value="Sangat Baik">Sangat Baik</option>
                        <option value="Baik">Baik</option>
                        <option value="Cukup">Cukup</option>
                        <option value="Rusak">Rusak</option>

                    </select>
                </div>

                <div>
                    <label class="text-xs font-bold text-slate-400">
                        Peminjam
                    </label>

                    <input type="text"
                    name="user"
                    value="<?= $filter_user ?>"
                    placeholder="Cari peminjam..."
                    class="w-full mt-1 border rounded-xl px-4 py-2 text-sm">
                </div>

                <div>
                    <label class="text-xs font-bold text-slate-400">
                        Barang
                    </label>

                    <input type="text"
                    name="barang"
                    value="<?= $filter_barang ?>"
                    placeholder="Cari barang..."
                    class="w-full mt-1 border rounded-xl px-4 py-2 text-sm">
                </div>

                <div class="md:col-span-6 flex gap-3">

                    <button type="submit"
                    class="px-5 py-2 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl text-sm font-bold">

                        Filter

                    </button>

                    <a href="index.php?page=laporan"
                    class="px-5 py-2 bg-slate-200 rounded-xl text-sm font-bold">

                        Reset

                    </a>

                    <a href="Configuration/laporan_print.php"
                    target="_blank"
                    class="ml-auto px-5 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-xl text-sm font-bold">

                        Print Laporan

                    </a>

                </div>

            </form>

        </div>

    </div>

    <!-- ======================================================
         TABLE
    ======================================================= -->

    <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-emerald-50">

                    <tr>

                        <th class="px-6 py-4 text-left">ID</th>
                        <th class="px-6 py-4 text-left">Barang</th>
                        <th class="px-6 py-4 text-left">Peminjam</th>
                        <th class="px-6 py-4 text-left">Tanggal</th>
                        <th class="px-6 py-4 text-left">Batas</th>
                        <th class="px-6 py-4 text-left">Status</th>
                        <th class="px-6 py-4 text-left">Keterlambatan</th>

                    </tr>

                </thead>

                <tbody>

                <?php while($row = mysqli_fetch_assoc($query)) { ?>

                    <tr class="border-b hover:bg-emerald-50">

                        <td class="px-6 py-4">
                            <?= $row['id_peminjaman'] ?>
                        </td>

                        <td class="px-6 py-4">

                            <div class="flex flex-col">

                                <span class="font-semibold">
                                    <?= $row['nama_barang'] ?>
                                </span>

                                <span class="text-xs text-slate-400">
                                    ID Barang:
                                    <?= $row['id_barang'] ?>
                                </span>

                            </div>

                        </td>

                        <td class="px-6 py-4">
                            <?= $row['nama_peminjam'] ?>
                        </td>

                        <td class="px-6 py-4">
                            <?= date('d M Y', strtotime($row['tanggal_pinjam'])) ?>
                        </td>

                        <td class="px-6 py-4">
                            <?= date('d M Y', strtotime($row['batas_kembali'])) ?>
                        </td>

                        <td class="px-6 py-4">

                            <?php if($row['status'] == 'Dipinjam') { ?>

                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700">
                                    Dipinjam
                                </span>

                            <?php } else { ?>

                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                    Dikembalikan
                                </span>

                            <?php } ?>

                        </td>

                        <td class="px-6 py-4">

                            <?php if(
                                $row['status'] == 'Dipinjam'
                                && $row['telat_hari'] > 0
                            ) { ?>

                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">

                                    Telat <?= $row['telat_hari'] ?> Hari

                                </span>

                            <?php } else { ?>

                                <span class="text-slate-400 text-xs">
                                    -
                                </span>

                            <?php } ?>

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

/* ======================================================
   CHART STATUS
====================================================== */

new Chart(document.getElementById('statusChart'), {

    type: 'doughnut',

    data: {

        labels: [
            'Dikembalikan',
            'Dipinjam',
            'Terlambat'
        ],

        datasets: [{

            data: [
                <?= (int)$stats['dikembalikan'] ?>,
                <?= (int)$stats['dipinjam'] ?>,
                <?= (int)$stats['terlambat'] ?>
            ],

            backgroundColor: [
                '#10b981',
                '#f59e0b',
                '#ef4444'
            ],

            borderWidth: 0

        }]

    }

});

/* ======================================================
   CHART TREN
====================================================== */

new Chart(document.getElementById('trenChart'), {

    type: 'line',

    data: {

        labels: <?= json_encode($tgl_labels) ?>,

        datasets: [{

            label: 'Peminjaman',

            data: <?= json_encode($tgl_data) ?>,

            borderColor: '#10b981',

            backgroundColor: 'rgba(16,185,129,0.1)',

            fill: true,

            tension: 0.4

        }]

    }

});

const dariInput = document.getElementById('dari');
const sampaiInput = document.getElementById('sampai');

/* Saat tanggal dari berubah */
dariInput.addEventListener('change', function() {

    // tanggal minimum sampai = tanggal dari
    sampaiInput.min = this.value;

    // kalau sampai lebih kecil → reset
    if(sampaiInput.value < this.value){

        sampaiInput.value = '';

    }

});

</script>