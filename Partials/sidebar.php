<aside class="sidebar" id="sidebar">

    <!-- HEADER / LOGO -->
    <div class="logo-wrap">
        <div class="logo-icon">
            <span class="material-symbols-outlined">school</span>
        </div>
        <div class="logo-text">
            <h2>PAUD Inventory</h2>
            <p>Management System</p>
        </div>
    </div>

    <!-- NAV MENU -->
    <nav class="nav">

        <?php if($_SESSION['role']=='admin' || $_SESSION['role']=='tata_usaha'){ ?>
        <a href="?page=dashboard" class="<?= $page=='dashboard'?'active':'' ?>">
            <span class="material-symbols-outlined icon">dashboard</span>
            <span class="label">Dashboard</span>
        </a>
        <?php } ?>

        <?php if($_SESSION['role']=='guru' ){ ?>
        <a href="?page=dashboard1" class="<?= $page=='dashboard1'?'active':'' ?>">
            <span class="material-symbols-outlined icon">dashboard</span>
            <span class="label">Dashboard</span>
        </a>
        <?php } ?>

        <?php if($_SESSION['role']=='kepala_sekolah' ){ ?>
        <a href="?page=dashboard2" class="<?= $page=='dashboard2'?'active':'' ?>">
            <span class="material-symbols-outlined icon">dashboard</span>
            <span class="label">Dashboard</span>
        </a>
        <?php } ?>

        <?php if($_SESSION['role']=='admin' || $_SESSION['role']=='tata_usaha'){ ?>
        <a href="?page=data_barang" class="<?= $page=='data_barang'?'active':'' ?>">
            <span class="material-symbols-outlined icon">inventory_2</span>
            <span class="label">Data Barang</span>
        </a>
        <?php } ?>

        <?php if($_SESSION['role']=='admin' || $_SESSION['role']=='tata_usaha'){ ?>
        <a href="?page=master_data" class="<?= $page=='master_data'?'active':'' ?>">
            <span class="material-symbols-outlined icon">folder</span>
            <span class="label">Master Data</span>
        </a>
        <?php } ?>

        <?php if($_SESSION['role']=='admin' || $_SESSION['role']=='tata_usaha'){ ?>
        <a href="?page=scan_barcode" class="<?= $page=='scan_barcode'?'active':'' ?>">
            <span class="material-symbols-outlined icon">qr_code_scanner</span>
            <span class="label">Scan Barcode</span>
        </a>
        <?php } ?>

        <?php if($_SESSION['role']=='admin' || $_SESSION['role']=='tata_usaha' || $_SESSION['role']=='guru' || $_SESSION['role']=='kepala_sekolah'){ ?>
        <a href="?page=peminjaman" class="<?= $page=='peminjaman'?'active':'' ?>">
            <span class="material-symbols-outlined icon">assignment</span>
            <span class="label">Peminjaman</span>
        </a>
        <?php } ?>

        <?php if($_SESSION['role']=='admin' || $_SESSION['role']=='tata_usaha'){ ?>
        <a href="?page=laporan_peminjaman" class="<?= $page=='laporan_peminjaman'?'active':'' ?>">
            <span class="material-symbols-outlined icon">analytics</span>
            <span class="label">Kelola Peminjaman</span>
        </a>
        <?php } ?>

        <?php if($_SESSION['role']=='admin' || $_SESSION['role']=='tata_usaha' || $_SESSION['role']=='guru' || $_SESSION['role']=='kepala_sekolah'){ ?>
        <a href="?page=pengembalian" class="<?= $page=='pengembalian'?'active':'' ?>">
            <span class="material-symbols-outlined icon">assignment_return</span>
            <span class="label">Pengembalian</span>
        </a>
        <?php } ?>

        <?php if($_SESSION['role']=='admin' || $_SESSION['role']=='tata_usaha'){ ?>
        <a href="?page=laporan_pengembalian" class="<?= $page=='laporan_pengembalian'?'active':'' ?>">
            <span class="material-symbols-outlined icon">assessment</span>
            <span class="label">Kelola Pengembalian</span>
        </a>
        <?php } ?>

        <?php if($_SESSION['role']=='admin' || $_SESSION['role']=='tata_usaha' || $_SESSION['role']=='kepala_sekolah'){ ?>
        <a href="?page=laporan" class="<?= $page=='laporan'?'active':'' ?>">
            <span class="material-symbols-outlined icon">bar_chart</span>
            <span class="label">Laporan</span>
        </a>
        <?php } ?>

        <?php if($_SESSION['role']=='admin'){ ?>
        <a href="?page=manage_user" class="<?= $page=='manage_user'?'active':'' ?>">
            <span class="material-symbols-outlined icon">people</span>
            <span class="label">Manage User</span>
        </a>
        <?php } ?>

        <?php if($_SESSION['role']=='admin'|| $_SESSION['role']=='tata_usaha' || $_SESSION['role']=='kepala_sekolah' || $_SESSION['role']=='guru'){ ?>
        <a href="?page=profile" class="<?= $page=='profile'?'active':'' ?>">
            <span class="material-symbols-outlined icon">account_circle</span>
            <span class="label">Profile</span>
        </a>
        <?php } ?>

    </nav>
</aside>
