<?php
include 'config.php';

$id = $_GET['id'];

mysqli_query($conn,"
    UPDATE barang
    SET status='aktif'
    WHERE id='$id'
");

header("Location: ../index.php?page=data_barang&restore=success");
exit;
?>