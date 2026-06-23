<?php

function checkRole($roles){
    
    if(!isset($_SESSION['role'])){
        header("Location: ../Registrasi/login.php");
        exit;
    }

    if(!in_array($_SESSION['role'], $roles)){
        echo "Anda tidak memiliki akses ke halaman ini";
        exit;
    }

}
?>
