<?php
include '../Configuration/config.php';

$id = $_POST['id'];
$lokasi = $_POST['lokasi'];

mysqli_query($conn, "UPDATE lokasi SET nama_lokasi='$lokasi' WHERE id_lokasi='$id'");

header("Location: ../index.php?page=master_data");