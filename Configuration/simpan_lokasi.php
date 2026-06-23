<?php

include '../Configuration/config.php';

// =====================================
// CEK APAKAH FORM DIKIRIM
// =====================================
if(isset($_POST['lokasi'])){

    // AMBIL INPUT
    $lokasi = trim($_POST['lokasi']);
    $lokasi = mysqli_real_escape_string($conn, $lokasi);

    // =====================================
    // CEK APAKAH NAMA LOKASI SUDAH ADA
    // =====================================
    $cek = mysqli_query($conn, "
        SELECT *
        FROM lokasi
        WHERE LOWER(nama_lokasi) = LOWER('$lokasi')
        LIMIT 1
    ");

    // =====================================
    // JIKA DATA SUDAH ADA
    // =====================================
    if(mysqli_num_rows($cek) > 0){

        $data = mysqli_fetch_assoc($cek);

        // =====================================
        // JIKA STATUS AKTIF
        // =====================================
        if($data['status'] == 'aktif'){

            header("Location: ../index.php?page=master_data&error=lokasi_sudah_ada");
            exit;

        }

        // =====================================
        // JIKA STATUS NONAKTIF
        // =====================================
        if($data['status'] == 'nonaktif'){

            $id = $data['id_lokasi'];

            header("Location: ../index.php?page=master_data&lokasi_nonaktif=$id");
            exit;

        }

    }

    // =====================================
    // INSERT DATA BARU
    // =====================================
    $insert = mysqli_query($conn, "
        INSERT INTO lokasi (nama_lokasi, status)
        VALUES ('$lokasi', 'aktif')
    ");

    // =====================================
    // JIKA BERHASIL
    // =====================================
    if($insert){

        header("Location: ../index.php?page=master_data&success=lokasi");
        exit;

    }else{

        echo "Gagal menyimpan lokasi : " . mysqli_error($conn);

    }

}else{

    // =====================================
    // JIKA FILE DIAKSES LANGSUNG
    // =====================================
    header("Location: ../index.php?page=master_data");
    exit;

}

?>