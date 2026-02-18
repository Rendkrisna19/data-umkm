<?php
include './config/koneksi.php';

$name = "Administrator Desa";
$username = "admin";
$password = "admin123"; // Password mentah
$hashed_password = password_hash($password, PASSWORD_DEFAULT); // Enkripsi
$role = "admin";

// Cek apakah admin sudah ada
$check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
if(mysqli_num_rows($check) > 0){
    echo "Akun admin sudah ada. Gagal membuat ulang.";
} else {
    $query = "INSERT INTO users (name, username, password, role) VALUES ('$name', '$username', '$hashed_password', '$role')";
    if(mysqli_query($conn, $query)){
        echo "Sukses! Akun admin berhasil dibuat.<br>";
        echo "Username: <strong>admin</strong><br>";
        echo "Password: <strong>admin123</strong><br>";
        echo "<a href='login.php'>Login sekarang</a>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>