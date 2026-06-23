<?php
include '../Configuration/config.php';

$id = $_GET['id'];

mysqli_query($conn, "
    UPDATE lokasi
    SET status='nonaktif'
    WHERE id_lokasi='$id'
");

header("Location: ../index.php?page=master_data");
exit;
?>