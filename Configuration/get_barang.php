<?php
include "Configuration/config.php";

$limit = 5; 

$page = isset($_GET['page_num']) ? (int)$_GET['page_num'] : 1;

if($page < 1){
    $page = 1;
}

$start = ($page - 1) * $limit;

// ================= HITUNG TOTAL DATA =================
$totalQuery = mysqli_query($conn, "
    SELECT COUNT(*) as total
    FROM barang

    LEFT JOIN kategori 
        ON barang.id_kategori = kategori.id_kategori

    LEFT JOIN sumber_pengadaan 
        ON barang.id_sumber_pengadaan = sumber_pengadaan.id_sumber_pengadaan

    LEFT JOIN lokasi 
        ON barang.id_lokasi = lokasi.id_lokasi

    WHERE 
        barang.status = 'aktif'
        AND kategori.status = 'aktif'
        AND sumber_pengadaan.status = 'aktif'
        AND lokasi.status = 'aktif'

        AND barang.kondisi IN (
            'Sangat Baik',
            'Baik',
            'Cukup'
        )
");

$totalData = mysqli_fetch_assoc($totalQuery)['total'];
$totalPages = ceil($totalData / $limit);

// ================= AMBIL DATA =================
$data = mysqli_query($conn, "
    SELECT 
        barang.*,
        kategori.nama_kategori,
        sumber_pengadaan.nama_sumber,
        lokasi.nama_lokasi

    FROM barang

    LEFT JOIN kategori 
        ON barang.id_kategori = kategori.id_kategori

    LEFT JOIN sumber_pengadaan 
        ON barang.id_sumber_pengadaan = sumber_pengadaan.id_sumber_pengadaan

    LEFT JOIN lokasi 
        ON barang.id_lokasi = lokasi.id_lokasi

    WHERE 
        barang.status = 'aktif'
        AND kategori.status = 'aktif'
        AND sumber_pengadaan.status = 'aktif'
        AND lokasi.status = 'aktif'

        AND barang.kondisi IN (
            'Sangat Baik',
            'Baik',
            'Cukup'
        )

    ORDER BY barang.id DESC

    LIMIT $start, $limit
");
?>