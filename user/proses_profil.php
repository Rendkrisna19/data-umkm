<?php
session_start();
include '../config/koneksi.php';

// Cek Login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fungsi Upload Gambar (Sama seperti admin)
function uploadImage($file) {
    $targetDir = "../uploads/umkm/";
    // Buat folder jika belum ada
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = basename($file['name']);
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $newFileName = uniqid() . '_' . $fileName;
    $targetFile = $targetDir . $newFileName;

    $allowedTypes = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($fileType, $allowedTypes)) {
        return false;
    }

    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        return $newFileName;
    }
    return false;
}

if (isset($_POST['simpan'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $owner = mysqli_real_escape_string($conn, $_POST['owner_name']);
    $category = $_POST['category_id'];
    $phone = $_POST['phone'];
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Cek apakah user ini sudah punya data UMKM sebelumnya?
    $check = mysqli_query($conn, "SELECT * FROM umkm WHERE user_id = '$user_id'");
    $exists = mysqli_num_rows($check) > 0;
    $existingData = mysqli_fetch_assoc($check);

    // Logic Gambar
    $image = ($exists) ? $existingData['image_url'] : 'default.png'; // Default
    
    if (!empty($_FILES['image']['name'])) {
        $upload = uploadImage($_FILES['image']);
        if ($upload) {
            $image = $upload;
            // Hapus gambar lama jika ada dan bukan default
            if ($exists && $existingData['image_url'] != 'default.png' && file_exists("../uploads/umkm/" . $existingData['image_url'])) {
                unlink("../uploads/umkm/" . $existingData['image_url']);
            }
        } else {
            echo "<script>alert('Format gambar salah/gagal upload!'); window.history.back();</script>";
            exit;
        }
    }

    if ($exists) {
        // === MODE UPDATE ===
        // Jika status sebelumnya 'rejected', kembalikan ke 'pending' agar dicek admin lagi.
        // Jika 'verified', tetap 'verified' (atau ubah ke pending jika kebijakan ketat).
        $newStatus = ($existingData['status'] == 'rejected') ? 'pending' : $existingData['status'];

        $query = "UPDATE umkm SET 
                  category_id='$category', name='$name', owner_name='$owner', 
                  phone='$phone', address='$address', description='$desc', 
                  image_url='$image', status='$newStatus' 
                  WHERE user_id='$user_id'";
        
        $msg = "Data usaha berhasil diperbarui!";
    } else {
        // === MODE INSERT (BARU) ===
        $query = "INSERT INTO umkm (user_id, category_id, name, owner_name, phone, address, description, image_url, status) 
                  VALUES ('$user_id', '$category', '$name', '$owner', '$phone', '$address', '$desc', '$image', 'pending')";
        
        $msg = "Pendaftaran berhasil! Menunggu verifikasi admin.";
    }

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('$msg'); window.location='profil.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>