<?php

include '../Configuration/config.php';

$id = $_GET['id'];

mysqli_query($conn,"
    UPDATE sumber_pengadaan
    SET status='aktif'
    WHERE id_sumber_pengadaan='$id'
");

header("Location: ../index.php?page=master_data&aktif=sumber");
exit;

?>