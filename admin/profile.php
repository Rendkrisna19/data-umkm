<?php include 'layouts/header.php'; ?>
<?php include '../config/koneksi.php'; ?>

<?php
$id = $_SESSION['user_id'];
$msg = "";
$msg_type = "";

// === LOGIC UPDATE PROFILE ===
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; // Opsional
    
    // 1. Cek Username (Jika ganti, pastikan tidak kembar)
    $cek = mysqli_query($conn, "SELECT id FROM users WHERE username='$username' AND id != '$id'");
    if(mysqli_num_rows($cek) > 0) {
        $msg = "Username sudah digunakan user lain!";
        $msg_type = "error";
    } else {
        // 2. Handle Foto
        $photo_query = ""; 
        if (!empty($_FILES['photo']['name'])) {
            $targetDir = "../uploads/users/";
            if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);

            $fileName = basename($_FILES['photo']['name']);
            $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $newFileName = uniqid() . '_user_' . $fileName;
            $targetFile = $targetDir . $newFileName;

            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            if(in_array($fileType, $allowed) && move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile)) {
                // Hapus foto lama
                $q_old = mysqli_query($conn, "SELECT photo FROM users WHERE id='$id'");
                $d_old = mysqli_fetch_assoc($q_old);
                if($d_old['photo'] && file_exists($targetDir . $d_old['photo'])) {
                    unlink($targetDir . $d_old['photo']);
                }
                
                $photo_query = ", photo='$newFileName'";
                $_SESSION['photo'] = $newFileName; // Update Session
            } else {
                $msg = "Gagal upload foto! Format harus JPG/PNG.";
                $msg_type = "error";
            }
        }

        // 3. Handle Password & Update Query
        if ($msg_type != "error") {
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $query = "UPDATE users SET name='$name', username='$username', password='$hashed_password' $photo_query WHERE id='$id'";
            } else {
                $query = "UPDATE users SET name='$name', username='$username' $photo_query WHERE id='$id'";
            }

            if (mysqli_query($conn, $query)) {
                $_SESSION['name'] = $name; // Update Session Name
                $msg = "Profil berhasil diperbarui!";
                $msg_type = "success";
            } else {
                $msg = "Terjadi kesalahan database.";
                $msg_type = "error";
            }
        }
    }
}

// Ambil Data Terbaru User
$query = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_assoc($query);
?>

<div class="flex flex-col flex-1 overflow-hidden">
    
    <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200">
        <div class="flex items-center">
            <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none lg:hidden">
                <i class='bx bx-menu text-3xl'></i>
            </button>
            <h2 class="text-xl font-bold text-slate-800 ml-4 lg:ml-0">Pengaturan Akun</h2>
        </div>
        
        <a href="profile.php" class="flex items-center gap-3 hover:bg-gray-50 p-2 transition">
            <div class="text-right hidden md:block">
                <div class="text-sm font-bold text-slate-700"><?= $_SESSION['name']; ?></div>
                <div class="text-xs text-gray-500">Administrator</div>
            </div>
            
            <?php if(!empty($user['photo']) && file_exists("../uploads/users/".$user['photo'])): ?>
                <img src="../uploads/users/<?= $user['photo'] ?>" class="h-10 w-10 object-cover border border-gray-300">
            <?php else: ?>
                <div class="h-10 w-10 bg-slate-800 text-white flex items-center justify-center font-bold text-lg">
                    <?= substr($_SESSION['name'], 0, 1); ?>
                </div>
            <?php endif; ?>
        </a>
    </header>

    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
        
        <?php if($msg != ""): ?>
            <div class="mb-6 p-4 text-white font-bold flex items-center gap-2 <?= $msg_type == 'success' ? 'bg-emerald-500' : 'bg-red-500' ?>">
                <i class='bx <?= $msg_type == 'success' ? 'bx-check-circle' : 'bx-error' ?> text-xl'></i>
                <?= $msg ?>
            </div>
        <?php endif; ?>

        <div class="max-w-4xl mx-auto bg-white border border-gray-200 shadow-sm">
            <div class="bg-slate-800 text-white px-6 py-4 border-b border-slate-700">
                <h3 class="font-bold text-lg">Edit Profil Admin</h3>
            </div>

            <form action="" method="POST" enctype="multipart/form-data" class="p-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    
                    <div class="col-span-1 text-center">
                        <label class="block text-sm font-bold text-gray-700 mb-4">Foto Profil</label>
                        <div class="border-2 border-dashed border-gray-300 p-4 bg-gray-50 relative group">
                            <?php if(!empty($user['photo']) && file_exists("../uploads/users/".$user['photo'])): ?>
                                <img src="../uploads/users/<?= $user['photo'] ?>" class="w-full h-48 object-cover mb-2 border border-gray-200">
                            <?php else: ?>
                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center mb-2 text-gray-400">
                                    <i class='bx bxs-user text-6xl'></i>
                                </div>
                            <?php endif; ?>
                            
                            <input type="file" name="photo" accept="image/*" class="w-full mt-4 text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-white hover:file:bg-slate-900 cursor-pointer">
                            <p class="text-xs text-gray-400 mt-2">Maksimal 2MB (JPG/PNG)</p>
                        </div>
                    </div>

                    <div class="col-span-2 space-y-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500"><i class='bx bxs-id-card'></i></span>
                                <input type="text" name="name" value="<?= $user['name'] ?>" required 
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 bg-gray-50 focus:outline-none focus:border-amber-500 transition">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Username (Untuk Login)</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500"><i class='bx bxs-user'></i></span>
                                <input type="text" name="username" value="<?= $user['username'] ?>" required 
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 bg-gray-50 focus:outline-none focus:border-amber-500 transition">
                            </div>
                        </div>

                        <div class="pt-4 border-t border-gray-100">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Ganti Password</label>
                            <p class="text-xs text-gray-500 mb-2">Kosongkan jika tidak ingin mengganti password.</p>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500"><i class='bx bxs-lock-alt'></i></span>
                                <input type="password" name="password" placeholder="Password Baru..." 
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 bg-gray-50 focus:outline-none focus:border-amber-500 transition">
                            </div>
                        </div>

                        <div class="flex justify-end pt-4">
                            <button type="submit" name="update" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-8 shadow-lg transition duration-300 flex items-center gap-2">
                                <i class='bx bxs-save text-xl'></i> SIMPAN PERUBAHAN
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

    </main>

    <?php include 'layouts/footer.php'; ?>
</div>