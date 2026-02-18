<?php
session_start();
include '../config/koneksi.php';

// Fungsi Upload Gambar
function uploadImage($file) {
    $targetDir = "../uploads/umkm/";
    $fileName = basename($file['name']);
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    
    // Generate nama unik agar tidak bentrok (contoh: 1748291_foto.jpg)
    $newFileName = uniqid() . '_' . $fileName;
    $targetFile = $targetDir . $newFileName;

    // Validasi Ekstensi
    $allowedTypes = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($fileType, $allowedTypes)) {
        return false;
    }

    // Pindahkan file
    if (move_uploaded_file($file['tmp_name'], $targetFile)) {
        return $newFileName;
    }
    return false;
}

// === TAMBAH DATA ===
if (isset($_POST['add'])) {
    $user_id = $_SESSION['user_id']; // Diambil dari admin yang login (sebagai penginput)
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $owner = mysqli_real_escape_string($conn, $_POST['owner_name']);
    $category = $_POST['category_id'];
    $phone = $_POST['phone'];
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    
    // Default Status kalau Admin yang input langsung Verified
    $status = 'verified'; 

    $image = 'default.png'; // Gambar default jika tidak upload
    if (!empty($_FILES['image']['name'])) {
        $upload = uploadImage($_FILES['image']);
        if ($upload) {
            $image = $upload;
        } else {
            echo "<script>alert('Format gambar harus JPG/PNG/WEBP!'); window.history.back();</script>";
            exit;
        }
    }

    $query = "INSERT INTO umkm (user_id, category_id, name, owner_name, phone, address, description, image_url, status) 
              VALUES ('$user_id', '$category', '$name', '$owner', '$phone', '$address', '$desc', '$image', '$status')";

    if (mysqli_query($conn, $query)) {
        header("Location: umkm.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// === EDIT DATA ===
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $owner = mysqli_real_escape_string($conn, $_POST['owner_name']);
    $category = $_POST['category_id'];
    $phone = $_POST['phone'];
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $old_image = $_POST['old_image'];

    // Cek apakah user upload gambar baru
    if (!empty($_FILES['image']['name'])) {
        $upload = uploadImage($_FILES['image']);
        if ($upload) {
            $image = $upload;
            // Hapus gambar lama jika bukan default
            if ($old_image != 'default.png' && file_exists("../uploads/umkm/$old_image")) {
                unlink("../uploads/umkm/$old_image");
            }
        } else {
            echo "<script>alert('Gagal upload gambar!'); window.history.back();</script>";
            exit;
        }
    } else {
        $image = $old_image; // Pakai gambar lama
    }

    $query = "UPDATE umkm SET 
              category_id='$category', name='$name', owner_name='$owner', 
              phone='$phone', address='$address', description='$desc', image_url='$image' 
              WHERE id='$id'";

    if (mysqli_query($conn, $query)) {
        header("Location: umkm.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// === HAPUS DATA ===
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    // Ambil info gambar dulu untuk dihapus fisiknya
    $q = mysqli_query($conn, "SELECT image_url FROM umkm WHERE id='$id'");
    $row = mysqli_fetch_assoc($q);
    
    if ($row['image_url'] != 'default.png' && file_exists("../uploads/umkm/" . $row['image_url'])) {
        unlink("../uploads/umkm/" . $row['image_url']);
    }

    mysqli_query($conn, "DELETE FROM umkm WHERE id='$id'");
    header("Location: umkm.php");
}
?>