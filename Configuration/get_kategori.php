<?php
include "Configuration/config.php";

$queryKategori = mysqli_query($conn,"SELECT * FROM kategori ORDER BY nama_kategori ASC");
?>