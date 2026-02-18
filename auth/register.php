<?php
include '../config/koneksi.php';

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'user'; // Default register adalah user biasa

    // Cek username kembar
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Username sudah digunakan!";
    } else {
        $insert = mysqli_query($conn, "INSERT INTO users (name, username, password, role) VALUES ('$name', '$username', '$password', '$role')");
        if ($insert) {
            echo "<script>alert('Registrasi Berhasil! Silakan Login.'); window.location='login.php';</script>";
        } else {
            $error = "Gagal mendaftar!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - UMKM Buket Panjou</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style> * { border-radius: 0 !important; font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 shadow-lg w-full max-w-md border border-gray-200">
        <h2 class="text-2xl font-bold text-slate-800 text-center mb-6">DAFTAR AKUN</h2>
        
        <?php if(isset($error)): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                <p><?= $error ?></p>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full px-3 py-3 border border-gray-300 focus:outline-none focus:border-amber-500 bg-gray-50">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                <input type="text" name="username" required class="w-full px-3 py-3 border border-gray-300 focus:outline-none focus:border-amber-500 bg-gray-50">
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input type="password" name="password" required class="w-full px-3 py-3 border border-gray-300 focus:outline-none focus:border-amber-500 bg-gray-50">
            </div>
            <button type="submit" name="register" class="w-full bg-slate-800 text-white font-bold py-3 hover:bg-slate-900 transition duration-300">
                DAFTAR SEKARANG
            </button>
        </form>
        <div class="mt-4 text-center">
            <p class="text-sm text-gray-600">Sudah punya akun? <a href="login.php" class="text-amber-600 font-bold hover:underline">Login disini</a></p>
        </div>
        <div class="mt-2 text-center">
            <a href="../index.php" class="text-xs text-gray-400 hover:text-gray-600">← Kembali ke Beranda</a>
        </div>
    </div>

</body>
</html>