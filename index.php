<?php
session_start();

// Ambil parameter page dari URL
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Peta routing halaman
$routes = [
  'dashboard' => 'pages/1.0dashboard.php',
  'dashboard1' => 'pages/1.1dashboard.php',
  'dashboard2' => 'pages/1.2dashboard.php',
  'data_barang' => 'pages/2.0data_barang.php',
  'scan_barcode' => 'pages/3.0scan_barcode.php',
  'master_data' => 'pages/3.1master_data.php',
  'peminjaman' => 'pages/4.0peminjaman.php',
  'laporan_peminjaman' => 'pages/4.1laporan_peminjaman.php',
  'pengembalian' => 'pages/5.0pengembalian.php',
  'laporan_pengembalian' => 'pages/5.1laporan_pengembalian.php',
  'laporan' => 'pages/6.0laporan.php',
  'manage_user' => 'pages/7.0manage_user.php',
  'profile' => 'pages/8.0profile.php',
];

// Peta judul halaman
$titles = [
  'dashboard' => 'Dashboard Overview',
  'dashboard1' => 'Dashboard Guru',
  'dashboard2' => 'Dashboard Kepala Sekolah',
  'data_barang' => 'Data Barang',
  'master_data' => 'Master Data',
  'scan_barcode' => 'Scan Barcode',
  'peminjaman' => 'Data Peminjaman',
  'laporan_peminjaman' => 'Kelola Peminjaman',
  'pengembalian' => 'Data Pengembalian',
  'laporan_pengembalian' => 'Kelola Pengembalian',
  'laporan' => 'Laporan',
  'manage_user' => 'Manage User',
  'profile' => 'Profile',
];

$title = isset($titles[$page]) ? $titles[$page] : 'Dashboard';

?>

<!DOCTYPE html>
<html lang="id">
    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PAUD Inventory Management</title>
    <link rel="stylesheet" href="Assets/style.css">
    

    <!-- TAILWIND -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- MATERIAL ICON -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    <!-- TAILWIND CONFIG -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#16a34a',
                        'primary-light': '#dcfce7',
                        'primary-dark': '#15803d',
                        'background-light': '#f8fafc',
                        'background-dark': '#064e3b',
                    },
                    fontFamily: {
                        display: ['Lexend']
                    }
                }
            }
        }
    </script>
</head>

<body>
    
    <?php include 'Partials/sidebar.php'; ?>
    
    <main class="main-content">
        <?php include 'Partials/header.php'; ?>

        <?php
        // Load konten halaman
        if (isset($routes[$page]) && file_exists($routes[$page])) {
            include $routes[$page];
        } else {
            echo "<div class='container'><h2>404 - Halaman tidak ditemukan</h2></div>";
        }
        ?>
    </main>
    
    <?php include 'Partials/footer.php'; ?>

    <script>
    function toggleSidebar() {
        document.querySelector('.sidebar').classList.toggle('active');
    }
    </script>

</body>
</html>
