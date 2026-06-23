<?php
include '../Configuration/config.php';

$id = $_GET['id'];

mysqli_query($conn, "
    UPDATE kategori
    SET status='nonaktif'
    WHERE id_kategori='$id'
");

header("Location: ../index.php?page=master_data");
exit;
?>