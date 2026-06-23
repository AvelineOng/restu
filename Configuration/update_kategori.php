<?php
include '../Configuration/config.php';

$id = $_POST['id'];
$kategori = $_POST['kategori'];

mysqli_query($conn, "UPDATE kategori SET nama_kategori='$kategori' WHERE id_kategori='$id'");

header("Location: ../index.php?page=master_data");