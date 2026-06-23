<?php

include '../Configuration/config.php';

if(isset($_GET['id'])){

    $id = $_GET['id'];

    mysqli_query($conn, "
        UPDATE kategori
        SET status = 'aktif'
        WHERE id_kategori = '$id'
    ");

}

header("Location: ../index.php?page=master_data");
exit;

?>