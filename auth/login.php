<?php
session_start();
include '../config/koneksi.php';

// Jika sudah login, lempar ke dashboard masing-masing
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: ../admin/index.php");
    } else {
        header("Location: ../user/index.php");
    }
    exit;
}

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        // Verifikasi Password Hash
        if (password_verify($password, $data['password'])) {
            // Set Session
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['name'] = $data['name'];
            $_SESSION['role'] = $data['role'];
            $_SESSION['photo'] = $data['photo']; // TAMBAHKAN BARIS INI

            // Logika Redirect Role
            if ($data['role'] == 'admin') {
                header("Location: ../admin/index.php");
            } else if ($data['role'] == 'user') {
                header("Location: ../user/index.php");
            }
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - UMKM Buket Panjou</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style> * { border-radius: 0 !important; font-family: 'Poppins', sans-serif; } </style>
</head>
<body class="bg-slate-800 flex items-center justify-center min-h-screen relative overflow-hidden">

    <div class="absolute top-0 left-0 w-full h-full opacity-10 bg-[url('https://images.unsplash.com/photo-1556740758-90de374c12ad?q=80&w=2070')] bg-cover bg-center"></div>

    <div class="bg-white p-8 shadow-2xl w-full max-w-sm z-10 border-t-4 border-amber-500">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-slate-800">LOGIN</h1>
            <p class="text-gray-500 text-sm">Sistem Informasi UMKM Buket Panjou</p>
        </div>
        
        <?php if(isset($error)): ?>
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-3 mb-4 text-sm">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                <input type="text" name="username" required class="w-full px-3 py-3 border border-gray-300 focus:outline-none focus:border-amber-500 bg-gray-50">
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input type="password" name="password" required class="w-full px-3 py-3 border border-gray-300 focus:outline-none focus:border-amber-500 bg-gray-50">
            </div>
            <button type="submit" name="login" class="w-full bg-amber-500 text-white font-bold py-3 hover:bg-amber-600 transition duration-300 shadow-lg">
                MASUK
            </button>
        </form>
        
        <div class="mt-6 text-center border-t border-gray-100 pt-4">
            <p class="text-sm text-gray-600">Belum punya akun? <a href="register.php" class="text-slate-800 font-bold hover:text-amber-600 transition">Daftar disini</a></p>
        </div>
        <div class="mt-2 text-center">
            <a href="../index.php" class="text-xs text-gray-400 hover:text-gray-200">← Kembali ke Website</a>
        </div>
    </div>

</body>
</html>