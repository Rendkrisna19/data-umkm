<?php
session_start();
include '../config/koneksi.php';

// Cek Login Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// === TAMBAH DATA ===
if (isset($_POST['add'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    
    // Cek duplikat
    $check = mysqli_query($conn, "SELECT * FROM categories WHERE name = '$name'");
    if(mysqli_num_rows($check) > 0) {
        echo "<script>alert('Nama kategori sudah ada!'); window.location='kategori.php';</script>";
        exit;
    }

    $query = "INSERT INTO categories (name) VALUES ('$name')";
    if (mysqli_query($conn, $query)) {
        header("Location: kategori.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// === EDIT DATA ===
if (isset($_POST['edit'])) {
    $id = $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);

    $query = "UPDATE categories SET name = '$name' WHERE id = '$id'";
    if (mysqli_query($conn, $query)) {
        header("Location: kategori.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// === HAPUS DATA ===
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // Data UMKM yang kategorinya dihapus akan jadi NULL (sesuai settingan database ON DELETE SET NULL)
    $query = "DELETE FROM categories WHERE id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: kategori.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>