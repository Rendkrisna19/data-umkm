<?php include 'layouts/header.php'; ?>
<?php include '../config/koneksi.php'; ?>

<?php
// Cek UMKM User
$user_id = $_SESSION['user_id'];
$q_umkm = mysqli_query($conn, "SELECT id FROM umkm WHERE user_id = '$user_id'");
$d_umkm = mysqli_fetch_assoc($q_umkm);

if (!$d_umkm) {
    echo "<script>alert('Silakan lengkapi Profil Usaha dulu!'); window.location='profil.php';</script>";
    exit;
}

// Mode Edit atau Tambah?
$isEdit = false;
$data = null;

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $umkm_id = $d_umkm['id'];
    // Query dengan filter umkm_id agar tidak bisa edit punya orang lain via URL
    $query = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id' AND umkm_id = '$umkm_id'");
    if(mysqli_num_rows($query) > 0){
        $isEdit = true;
        $data = mysqli_fetch_assoc($query);
    } else {
        echo "<script>alert('Produk tidak ditemukan!'); window.location='produk.php';</script>";
        exit;
    }
}
?>

<div class="flex flex-col flex-1 overflow-hidden">
    
    <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200 shadow-sm">
        <div class="flex items-center">
            <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none lg:hidden mr-4">
                <i class='bx bx-menu text-3xl'></i>
            </button>
            <h2 class="text-xl font-bold text-slate-800">
                <?= $isEdit ? 'Edit Produk' : 'Tambah Produk Baru' ?>
            </h2>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-sm font-semibold text-gray-600 hidden md:inline">Halo, <?= $_SESSION['name'] ?></span>
            <div class="w-8 h-8 bg-amber-500 text-white flex items-center justify-center font-bold">
                <?= substr($_SESSION['name'], 0, 1) ?>
            </div>
        </div>
    </header>

    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
        
        <div class="max-w-4xl mx-auto bg-white border border-gray-200 shadow-sm">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-slate-800 text-white">
                <h3 class="font-bold text-lg">Formulir Produk</h3>
                <a href="produk.php" class="text-gray-300 hover:text-white text-sm flex items-center gap-1">
                    <i class='bx bx-arrow-back'></i> Kembali
                </a>
            </div>

            <form action="proses_produk.php" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
                
                <?php if($isEdit): ?>
                    <input type="hidden" name="id" value="<?= $data['id'] ?>">
                    <input type="hidden" name="old_image" value="<?= $data['image_url'] ?>">
                <?php endif; ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Produk</label>
                            <input type="text" name="name" value="<?= $isEdit ? $data['name'] : '' ?>" required 
                                   class="w-full px-4 py-3 border border-gray-300 bg-gray-50 focus:outline-none focus:border-amber-500 transition" placeholder="Contoh: Kripik Balado 250gr">
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Harga (Rp)</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-gray-500 font-bold">Rp</span>
                                <input type="number" name="price" value="<?= $isEdit ? $data['price'] : '' ?>" required 
                                       class="w-full pl-12 pr-4 py-3 border border-gray-300 bg-gray-50 focus:outline-none focus:border-amber-500 transition" placeholder="15000">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Produk</label>
                            <textarea name="description" rows="5" required 
                                      class="w-full px-4 py-3 border border-gray-300 bg-gray-50 focus:outline-none focus:border-amber-500 transition" placeholder="Jelaskan detail rasa, ukuran, atau bahan..."><?= $isEdit ? $data['description'] : '' ?></textarea>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Foto Produk</label>
                        <div class="border-2 border-dashed border-gray-300 bg-gray-50 p-6 text-center hover:bg-gray-100 transition h-full flex flex-col items-center justify-center">
                            
                            <?php if($isEdit && !empty($data['image_url'])): ?>
                                <img src="../uploads/products/<?= $data['image_url'] ?>" class="h-40 object-contain mb-3 border border-gray-200 bg-white p-1">
                                <p class="text-xs text-green-600 font-bold mb-4">Gambar Saat Ini</p>
                            <?php else: ?>
                                <i class='bx bxs-camera text-6xl text-gray-300 mb-3'></i>
                                <p class="text-sm text-gray-500 mb-4">Belum ada foto dipilih</p>
                            <?php endif; ?>

                            <input type="file" name="image" accept="image/*" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:border-0 file:text-xs file:font-semibold file:bg-amber-500 file:text-white hover:file:bg-amber-600 cursor-pointer">
                            <p class="text-xs text-gray-400 mt-2 text-center w-full">Format: JPG, PNG. Maks 2MB.</p>
                        </div>
                    </div>

                </div>

                <div class="pt-6 border-t border-gray-100 flex justify-end gap-3">
                    <a href="produk.php" class="px-6 py-3 border border-gray-300 text-gray-700 font-bold hover:bg-gray-100 transition">Batal</a>
                    <button type="submit" name="<?= $isEdit ? 'edit' : 'add' ?>" class="px-6 py-3 bg-slate-800 text-white font-bold hover:bg-slate-900 transition shadow-lg flex items-center gap-2">
                        <i class='bx bxs-save'></i> <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Produk' ?>
                    </button>
                </div>

            </form>
        </div>

    </main>

    <?php include 'layouts/footer.php'; ?>
</div>