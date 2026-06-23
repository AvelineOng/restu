<?php

include '../Configuration/config.php';

if(isset($_POST['sumber_pengadaan'])){

    $sumber = trim($_POST['sumber_pengadaan']);
    $sumber = mysqli_real_escape_string($conn, $sumber);

    // =========================
    // CEK NAMA SUMBER
    // =========================
    $cek = mysqli_query($conn,"
        SELECT *
        FROM sumber_pengadaan
        WHERE LOWER(nama_sumber) = LOWER('$sumber')
        LIMIT 1
    ");

    // JIKA SUDAH ADA
    if(mysqli_num_rows($cek) > 0){

        $data = mysqli_fetch_assoc($cek);

        // =================================
        // JIKA STATUS AKTIF
        // =================================
        if($data['status'] == 'aktif'){

            header("Location: ../index.php?page=master_data&error=sudah_ada");
            exit;
        }

        // =================================
        // JIKA STATUS NONAKTIF
        // =================================
        if($data['status'] == 'nonaktif'){

            $id = $data['id_sumber_pengadaan'];

            header("Location: ../index.php?page=master_data&nonaktif=$id");
            exit;
        }

    }

    // =================================
    // INSERT DATA BARU
    // =================================
    $insert = mysqli_query($conn,"
        INSERT INTO sumber_pengadaan(nama_sumber, status)
        VALUES('$sumber','aktif')
    ");

    if($insert){

        header("Location: ../index.php?page=master_data&success=sumber");
        exit;

    }else{

        echo mysqli_error($conn);

    }

}else{

    header("Location: ../index.php?page=master_data");
    exit;

}
?>