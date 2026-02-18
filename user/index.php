<?php include 'layouts/header.php'; ?>
<?php include '../config/koneksi.php'; ?>

<?php
// Ambil Data UMKM milik user yang sedang login
$user_id = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT * FROM umkm WHERE user_id = '$user_id'");
$umkm = mysqli_fetch_assoc($query);
$hasUmkm = mysqli_num_rows($query) > 0;

// Ambil jumlah produk jika sudah punya UMKM
$total_produk = 0;
if ($hasUmkm) {
    $umkm_id = $umkm['id'];
    $q_prod = mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE umkm_id = '$umkm_id'");
    $d_prod = mysqli_fetch_assoc($q_prod);
    $total_produk = $d_prod['total'];
}
?>

<div class="flex flex-col flex-1 overflow-hidden">
    
    <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200 shadow-sm">
        <div class="flex items-center">
            <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none lg:hidden mr-4">
                <i class='bx bx-menu text-3xl'></i>
            </button>
            <h2 class="text-xl font-bold text-slate-800">Dashboard User</h2>
        </div>
        <div class="flex items-center gap-2">
            <a href="profile.php" class="flex items-center gap-2 hover:bg-gray-50 p-2 transition">
            <span class="text-sm font-semibold text-gray-600 hidden md:inline">Halo, <?= $_SESSION['name'] ?></span>
            
            <?php 
            // Cek Session Foto
            $photo_profile = isset($_SESSION['photo']) ? $_SESSION['photo'] : '';
            if(!empty($photo_profile) && file_exists("../uploads/users/".$photo_profile)): 
            ?>
                <img src="../uploads/users/<?= $photo_profile ?>" class="h-8 w-8 object-cover border border-gray-300">
            <?php else: ?>
                <div class="w-8 h-8 bg-amber-500 text-white flex items-center justify-center font-bold">
                    <?= substr($_SESSION['name'], 0, 1) ?>
                </div>
            <?php endif; ?>
        </a>
        </div>
    </header>

    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
        
        <?php if (!$hasUmkm): ?>
            <div class="bg-amber-100 border-l-4 border-amber-500 text-amber-700 p-6 mb-6 shadow-sm" role="alert">
                <div class="flex items-center gap-3">
                    <i class='bx bxs-info-circle text-3xl'></i>
                    <div>
                        <p class="font-bold text-lg">Data Usaha Belum Lengkap!</p>
                        <p>Anda belum mendaftarkan data UMKM Anda. Silakan lengkapi profil usaha agar bisa diverifikasi oleh Admin desa.</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="profil.php" class="inline-block bg-amber-600 text-white font-bold py-2 px-6 hover:bg-amber-700 transition shadow-md">
                        Daftarkan Usaha Sekarang
                    </a>
                </div>
            </div>

        <?php else: ?>
            <?php if($umkm['status'] == 'pending'): ?>
                <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 shadow-sm flex items-center gap-3">
                    <i class='bx bxs-time text-2xl'></i>
                    <p>Data usaha Anda sedang <strong>Ditinjau (Pending)</strong> oleh Admin Desa. Mohon tunggu verifikasi.</p>
                </div>
            <?php elseif($umkm['status'] == 'rejected'): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 shadow-sm flex items-center gap-3">
                    <i class='bx bxs-x-circle text-2xl'></i>
                    <p>Maaf, data usaha Anda <strong>Ditolak</strong>. Silakan perbaiki data di menu Profil Usaha.</p>
                </div>
            <?php else: ?>
                <div class="bg-emerald-100 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-6 shadow-sm flex items-center gap-3">
                    <i class='bx bxs-check-circle text-2xl'></i>
                    <p>Selamat! Usaha <strong><?= $umkm['name'] ?></strong> telah <strong>Terverifikasi</strong>.</p>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 shadow-sm border border-gray-200 flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-xs font-bold uppercase">Total Produk</p>
                        <h3 class="text-3xl font-bold text-slate-800 mt-1"><?= $total_produk ?></h3>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 flex items-center justify-center text-xl">
                        <i class='bx bxs-box'></i>
                    </div>
                </div>

                <div class="bg-white p-6 shadow-sm border border-gray-200 flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-xs font-bold uppercase">Status Akun</p>
                        <h3 class="text-lg font-bold text-slate-800 mt-1 uppercase"><?= $umkm['status'] ?></h3>
                    </div>
                    <div class="w-12 h-12 bg-amber-100 text-amber-600 flex items-center justify-center text-xl">
                        <i class='bx bxs-id-card'></i>
                    </div>
                </div>

                <div class="bg-white p-6 shadow-sm border border-gray-200 flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-xs font-bold uppercase">Kategori</p>
                        <h3 class="text-lg font-bold text-slate-800 mt-1 truncate w-32">
                            <?php 
                                // Ambil nama kategori
                                $cat_id = $umkm['category_id'];
                                $q_cat = mysqli_query($conn, "SELECT name FROM categories WHERE id='$cat_id'");
                                $d_cat = mysqli_fetch_assoc($q_cat);
                                echo $d_cat['name'] ?? '-';
                            ?>
                        </h3>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 text-purple-600 flex items-center justify-center text-xl">
                        <i class='bx bxs-category'></i>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-gray-200 p-6 shadow-sm">
                <h3 class="text-lg font-bold text-slate-800 mb-4 border-b border-gray-100 pb-2">Informasi Usaha</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <span class="block text-gray-400 text-xs uppercase">Nama Usaha</span>
                        <span class="font-semibold text-slate-700"><?= $umkm['name'] ?></span>
                    </div>
                    <div>
                        <span class="block text-gray-400 text-xs uppercase">Pemilik</span>
                        <span class="font-semibold text-slate-700"><?= $umkm['owner_name'] ?></span>
                    </div>
                    <div>
                        <span class="block text-gray-400 text-xs uppercase">Telepon</span>
                        <span class="font-semibold text-slate-700"><?= $umkm['phone'] ?></span>
                    </div>
                    <div>
                        <span class="block text-gray-400 text-xs uppercase">Alamat</span>
                        <span class="font-semibold text-slate-700"><?= $umkm['address'] ?></span>
                    </div>
                </div>
                <div class="mt-6">
                    <a href="profil.php" class="text-amber-600 font-bold text-sm hover:underline">Edit Profil Usaha &rarr;</a>
                </div>
            </div>
        <?php endif; ?>

    </main>

    <?php include 'layouts/footer.php'; ?>
</div>