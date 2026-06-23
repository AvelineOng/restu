<?php
include '../Configuration/config.php';

$id = (int)$_GET['id'];

// LANGSUNG NONAKTIFKAN
mysqli_query($conn, "
    UPDATE kategori
    SET status='nonaktif'
    WHERE id_kategori='$id'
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

        .swal2-confirm{
            border-radius: 12px !important;
            font-family: 'Lexend', sans-serif !important;
            font-weight: 600 !important;
            padding: 10px 22px !important;
        }
    </style>
</head>

<body>

<script>

Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: 'Kategori berhasil dinonaktifkan.',
    confirmButtonColor: '#16a34a',
    confirmButtonText: 'OK'
}).then(() => {

    window.location.href =
    '../index.php?page=master_data';

});

</script>

</body>
</html>