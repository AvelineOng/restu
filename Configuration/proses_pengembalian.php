<?php
include '../Configuration/config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $id_barang = $_POST['id_barang'] ?? '';
    $id_peminjaman = $_POST['id_peminjaman'] ?? '';
    $kondisi = $_POST['kondisi_barang'] ?? '';

    if (empty($id_peminjaman)) {
        echo "
        <script>
            alert('Barang belum terdeteksi, scan barcode barang terlebih dahulu!');
            window.history.back();
        </script>
        ";
        exit;
    }

    $tanggal = date("Y-m-d H:i:s");
    $nama_file_db = null; // Default jika tidak ada foto

    // --- LOGIKA UPLOAD FOTO ---
    if (isset($_FILES['foto_kondisi']) && $_FILES['foto_kondisi']['error'] == 0) {
        $target_dir = "../uploads/pengembalian/";
        
        // Pastikan folder tujuan ada, jika tidak buat foldernya
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_extension = pathinfo($_FILES["foto_kondisi"]["name"], PATHINFO_EXTENSION);
        $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];

        // Validasi Ekstensi
        if (in_array(strtolower($file_extension), $allowed_ext)) {
            // Beri nama file unik agar tidak bentrok (contoh: KEMBALI_45_1713170000.jpg)
            $nama_file_baru = "KEMBALI_" . $id_peminjaman . "_" . time() . "." . $file_extension;
            $target_file = $target_dir . $nama_file_baru;

            // Pindahkan file dari folder sementara ke folder tujuan
            if (move_uploaded_file($_FILES["foto_kondisi"]["tmp_name"], $target_file)) {
                $nama_file_db = $nama_file_baru;
            }
        }
    }

    // --- SIMPAN KE DATABASE ---
    // Pastikan di tabel 'pengembalian' kamu sudah ada kolom 'foto_kondisi' (VARCHAR/TEXT)
    $stmt = $conn->prepare("INSERT INTO pengembalian (id_peminjaman, tanggal_kembali, kondisi_barang, foto_kondisi, approval) VALUES (?, ?, ?, ?, 'pending')");
    $stmt->bind_param("isss", $id_peminjaman, $tanggal, $kondisi, $nama_file_db);

    if($stmt->execute()){
        header("Location: ../index.php?page=pengembalian&success=1");
    } else {
        echo "Gagal menyimpan data: " . $conn->error;
    }
    
    $stmt->close();
    exit;
}
?>