<?php

include '../Configuration/config.php';

// =====================================
// CEK APAKAH FORM DIKIRIM
// =====================================
if(isset($_POST['kategori'])){

    // AMBIL INPUT
    $kategori = trim($_POST['kategori']);
    $kategori = mysqli_real_escape_string($conn, $kategori);

    // =====================================
    // CEK APAKAH NAMA KATEGORI SUDAH ADA
    // =====================================
    $cek = mysqli_query($conn, "
        SELECT *
        FROM kategori
        WHERE LOWER(nama_kategori) = LOWER('$kategori')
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

            header("Location: ../index.php?page=master_data&error=kategori_sudah_ada");
            exit;

        }

        // =====================================
        // JIKA STATUS NONAKTIF
        // =====================================
        if($data['status'] == 'nonaktif'){

            $id = $data['id_kategori'];

            header("Location: ../index.php?page=master_data&kategori_nonaktif=$id");
            exit;

        }

    }

    // =====================================
    // INSERT DATA BARU
    // =====================================
    $insert = mysqli_query($conn, "
        INSERT INTO kategori (nama_kategori, status)
        VALUES ('$kategori', 'aktif')
    ");

    // =====================================
    // JIKA BERHASIL
    // =====================================
    if($insert){

        header("Location: ../index.php?page=master_data&success=kategori");
        exit;

    }else{

        echo "Gagal menyimpan kategori : " . mysqli_error($conn);

    }

}else{

    // =====================================
    // JIKA FILE DIAKSES LANGSUNG
    // =====================================
    header("Location: ../index.php?page=master_data");
    exit;

}

?>