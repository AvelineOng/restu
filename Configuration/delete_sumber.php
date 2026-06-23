<?php
include '../Configuration/config.php';

$id = $_GET['id'];

// NONAKTIFKAN SUMBER PENGADAAN
mysqli_query($conn, "
    UPDATE sumber_pengadaan
    SET status='nonaktif'
    WHERE id_sumber_pengadaan='$id'
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- SWEET ALERT -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .swal2-popup{
            font-family: 'Lexend', sans-serif !important;
            border-radius: 20px !important;
        }
    </style>
</head>

<body>

<script>

Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: 'Sumber pengadaan berhasil dinonaktifkan.',
    confirmButtonColor: '#16a34a'
}).then(() => {

    window.location.href =
    '../index.php?page=master_data';

});

</script>

</body>
</html>