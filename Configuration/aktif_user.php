<?php
include 'config.php';

$id = $_GET['id'];

mysqli_query($conn, "
    UPDATE users
    SET status='aktif'
    WHERE id_users='$id'
");

header("Location: ../index.php?page=manage_user");
exit;
?>