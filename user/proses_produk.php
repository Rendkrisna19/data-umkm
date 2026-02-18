<?php
session_start();
include '../config/koneksi.php';

// Cek Login User
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil ID UMKM milik user ini
$user_id = $_SESSION['user_id'];
$q_umkm = mysqli_query($conn, "SELECT id FROM umkm WHERE user_id = '$user_id'");
$d_umkm = mysqli_fetch_assoc($q_umkm);

// Jika belum punya UMKM, tolak akses
if (!$d_umkm) {
    echo "<script>alert('Anda harus mendaftarkan usaha terlebih dahulu di menu Profil!'); window.location='profil.php';</script>";
    exit;
}

$umkm_id = $d_umkm['id'];

// Fungsi Upload Gambar
function uploadProductImage($file) {
    $targetDir = "../uploads/products/";
    if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);

    $fileName = basename($file['name']);
    $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $newFileName = uniqid() . '_prod_' . $fileName;
    $targetFile = $targetDir . $newFileName;

    $allowedTypes = ['jpg', 'jpeg', 'png', 'webp'];
    if (in_array($fileType, $allowedTypes) && move_uploaded_file($file['tmp_name'], $targetFile)) {
        return $newFileName;
    }
    return false;
}

// === TAMBAH PRODUK ===
if (isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = (int)$_POST['price'];
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    
    $image = 'default_product.png';
    if (!empty($_FILES['image']['name'])) {
        $upload = uploadProductImage($_FILES['image']);
        if ($upload) $image = $upload;
        else {
            echo "<script>alert('Gagal upload gambar!'); window.history.back();</script>";
            exit;
        }
    }

    $query = "INSERT INTO products (umkm_id, name, price, description, image_url) 
              VALUES ('$umkm_id', '$name', '$price', '$desc', '$image')";

    if (mysqli_query($conn, $query)) {
        header("Location: produk.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// === EDIT PRODUK ===
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = (int)$_POST['price'];
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $old_image = $_POST['old_image'];

    // Pastikan produk ini milik UMKM user (Security Check)
    $check = mysqli_query($conn, "SELECT id FROM products WHERE id='$id' AND umkm_id='$umkm_id'");
    if(mysqli_num_rows($check) == 0) { die("Akses Ditolak!"); }

    $image = $old_image;
    if (!empty($_FILES['image']['name'])) {
        $upload = uploadProductImage($_FILES['image']);
        if ($upload) {
            $image = $upload;
            if ($old_image != 'default_product.png' && file_exists("../uploads/products/$old_image")) {
                unlink("../uploads/products/$old_image");
            }
        }
    }

    $query = "UPDATE products SET name='$name', price='$price', description='$desc', image_url='$image' 
              WHERE id='$id' AND umkm_id='$umkm_id'";

    if (mysqli_query($conn, $query)) {
        header("Location: produk.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// === HAPUS PRODUK ===
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    
    // Security Check & Ambil Info Gambar
    $q = mysqli_query($conn, "SELECT image_url FROM products WHERE id='$id' AND umkm_id='$umkm_id'");
    
    if(mysqli_num_rows($q) > 0){
        $row = mysqli_fetch_assoc($q);
        if ($row['image_url'] != 'default_product.png' && file_exists("../uploads/products/" . $row['image_url'])) {
            unlink("../uploads/products/" . $row['image_url']);
        }
        
        mysqli_query($conn, "DELETE FROM products WHERE id='$id'");
        header("Location: produk.php");
    } else {
        echo "<script>alert('Data tidak ditemukan atau bukan milik Anda!'); window.location='produk.php';</script>";
    }
}
?>