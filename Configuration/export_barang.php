<?php

require '../Configuration/config.php';

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=data_barang_lengkap_" . date('d-m-Y') . ".xls");

?>

<table border="1">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th>No</th>
            <th>Barcode</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Lokasi</th> <th>Stok</th>
            <th>Kondisi</th>
            <th>Tahun</th>
        </tr>
    </thead>
    <tbody>

    <?php
    // Query dengan double JOIN ke tabel kategori dan tabel lokasi
    $sql = "SELECT barang.*, kategori.nama_kategori, lokasi.nama_lokasi 
            FROM barang 
            LEFT JOIN kategori ON barang.id_kategori = kategori.id_kategori 
            LEFT JOIN lokasi ON barang.id_lokasi = lokasi.id_lokasi 
            ORDER BY barang.id DESC";
            
    $query = mysqli_query($conn, $sql);

    $no = 1;

    while($data = mysqli_fetch_assoc($query)){
    ?>

    <tr>
        <td align="center"><?= $no++ ?></td>
        
        <td style="mso-number-format:'\@';"><?= $data['barcode'] ?></td>
        
        <td><?= $data['nama'] ?></td>
        <td><?= isset($data['nama_kategori']) ? $data['nama_kategori'] : '-' ?></td>
        
        <td><?= isset($data['nama_lokasi']) ? $data['nama_lokasi'] : '-' ?></td>
        
        <td align="center"><?= $data['stok'] ?></td>
        <td><?= $data['kondisi'] ?></td>
        <td align="center"><?= $data['tahun'] ?></td>
    </tr>

    <?php } ?>
    </tbody>
</table>