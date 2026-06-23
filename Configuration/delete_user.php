<?php
include '../Configuration/config.php';

// Pastikan mengambil 'id' sesuai dengan yang dikirim dari URL di file sebelumnya
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Menggunakan sanitasi dasar untuk mencegah SQL Injection (opsional tapi disarankan)
    $id = mysqli_real_escape_string($conn, $id);

    // Pastikan WHERE id_users (nama kolom di DB) = $id (data dari URL)
    $query = mysqli_query($conn, "DELETE FROM users WHERE id_users = '$id'");

    if ($query) {
        // Jika berhasil, arahkan kembali ke halaman manage user
        header("Location: ../index.php?page=manage_user&status=success");
    } else {
        // Jika gagal, tampilkan error
        echo "Gagal menghapus: " . mysqli_error($conn);
    }
} else {
    // Jika tidak ada ID yang dikirim
    header("Location: ../index.php?page=manage_user&status=error");
}
?>