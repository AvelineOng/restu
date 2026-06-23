<?php
require_once __DIR__ . '/auth.php'; 
include __DIR__ . '/config.php';   

// FILTER
$dari = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';

$where = "WHERE 1=1";

if (!empty($dari) && !empty($sampai)) {
    $where .= " AND DATE(p.tanggal_pinjam) BETWEEN '$dari' AND '$sampai'";
}

// QUERY
$query = mysqli_query($conn, "
SELECT 
    p.*,
    b.nama AS nama_barang,
    k.tanggal_kembali,
    k.kondisi_barang
FROM peminjaman p
JOIN barang b ON p.id_barang = b.id
LEFT JOIN pengembalian k ON k.id_peminjaman = p.id_peminjaman
$where
ORDER BY p.tanggal_pinjam DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan - KB-BA TPA RESTU 2</title>
    <style>
        /* Style Logo Bulat */
        .logo {
            width: 80px;  /* Tentukan lebar */
            height: 80px; /* Tentukan tinggi yang SAMA dengan lebar agar kotak */
            object-fit: cover; /* Memastikan gambar terpotong rapi di dalam lingkaran */
            border-radius: 50%; /* Membuat gambar menjadi bulat sempurna */
            border: 2px solid #ccc; /* Opsional: Menambahkan garis tepi tipis */
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        /* Style Header / Kop Surat */
        .header-table {
            width: 100%;
            border: none;
            margin-bottom: 10px;
        }
        .header-table td {
            border: none;
            padding: 0;
        }
        .logo {
            width: 80px; /* Sesuaikan ukuran logo */
            height: auto;
        }
        .header-text {
            text-align: center;
        }
        .header-text h1 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header-text p {
            margin: 5px 0;
            font-size: 12px;
            line-height: 1.4;
        }
        hr.double-line {
            border: 0;
            border-top: 3px double #000;
            margin-top: 10px;
            margin-bottom: 20px;
        }

        /* Style Tabel Data */
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table th, .data-table td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        .data-table th {
            background-color: #f2f2f2;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body onload="window.print()">

    <!-- HEADER / KOP SURAT -->
    <table class="header-table">
        <tr>
            <td width="15%">
                <img src="../Registrasi/logo_paud.jpeg" alt="Logo PAUD" class="logo">
            </td>
            <td class="header-text" width="85%">
                <h1>KB-BA TPA RESTU 2</h1>
                <p>Jl. Pandeglang No.7, Penanggungan, Kec. Klojen,<br>
                Kota Malang, Jawa Timur 65113</p>
            </td>
        </tr>
    </table>
    
    <hr class="double-line">

    <h2 class="text-center">LAPORAN PEMINJAMAN BARANG</h2>
    <?php if(!empty($dari) && !empty($sampai)): ?>
        <p class="text-center">Periode: <?= date('d/m/Y', strtotime($dari)) ?> s/d <?= date('d/m/Y', strtotime($sampai)) ?></p>
    <?php endif; ?>

    <!-- TABEL DATA -->
    <table class="data-table">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Peminjam</th>
            <th>Tanggal Pinjam</th>
            <th>Batas Kembali</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    <?php 
    $no = 1;
    while($row = mysqli_fetch_assoc($query)) { 
        if($row['tanggal_kembali']){
            $status = "Dikembalikan";
        } else {
            $telat = strtotime($row['batas_kembali']) < time();
            $status = $telat ? "Terlambat" : "Dipinjam";
        }
    ?>
        <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td><?= $row['nama_barang'] ?></td>
            <td><?= $row['nama_peminjam'] ?></td>
            <td class="text-center"><?= date('d-m-Y', strtotime($row['tanggal_pinjam'])) ?></td>
            <td class="text-center"><?= date('d-m-Y', strtotime($row['batas_kembali'])) ?></td>
            <td class="text-center">
                <?= $row['tanggal_kembali'] 
                    ? date('d-m-Y', strtotime($row['tanggal_kembali'])) 
                    : '-' ?>
            </td>
            <td class="text-center"><strong><?= $status ?></strong></td>
        </tr>
    <?php } ?>
    </tbody>
</table>

</body>
</html>