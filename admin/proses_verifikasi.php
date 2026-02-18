<?php
session_start();
include '../config/koneksi.php';

// 1. Cek Keamanan: Pastikan yang akses adalah ADMIN
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// 2. Cek apakah ada parameter ID dan ACT (Action) di URL
if (isset($_GET['id']) && isset($_GET['act'])) {
    
    // Ambil data dan bersihkan dari karakter aneh (Security)
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $act = $_GET['act'];

    $status = '';
    $message = '';

    // 3. Tentukan Status Baru berdasarkan Action
    if ($act == 'verify') {
        $status = 'verified';
        $message = "Sukses! Data UMKM berhasil diverifikasi.";
    } elseif ($act == 'reject') {
        $status = 'rejected';
        $message = "Data UMKM telah ditolak.";
    }

    // 4. Eksekusi Update ke Database
    if ($status != '') {
        $query = "UPDATE umkm SET status = '$status' WHERE id = '$id'";
        
        if (mysqli_query($conn, $query)) {
            // Jika Berhasil
            echo "<script>
                alert('$message');
                window.location = 'verifikasi.php';
            </script>";
        } else {
            // Jika Gagal (Error Database)
            echo "<script>
                alert('Gagal memproses data: " . mysqli_error($conn) . "');
                window.location = 'verifikasi.php';
            </script>";
        }
    } else {
        // Jika action tidak dikenali
        header("Location: verifikasi.php");
    }

} else {
    // Jika user buka file ini langsung tanpa link yang benar
    header("Location: verifikasi.php");
}
?>