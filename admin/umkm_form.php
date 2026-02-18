<?php 
include 'layouts/header.php'; 
include '../config/koneksi.php';

// Cek Mode: Edit atau Tambah?
$isEdit = false;
$data = null;

if(isset($_GET['id'])) {
    $isEdit = true;
    $id = $_GET['id'];
    $query = mysqli_query($conn, "SELECT * FROM umkm WHERE id = '$id'");
    $data = mysqli_fetch_assoc($query);
}
?>

<div class="flex flex-col flex-1 overflow-hidden">
    <header class="bg-white border-b border-gray-200 px-6 py-4">
        <h2 class="text-xl font-bold text-slate-800">
            <?= $isEdit ? 'Edit Data UMKM' : 'Tambah UMKM Baru' ?>
        </h2>
    </header>

    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
        <div class="bg-white border border-gray-200 p-8 max-w-4xl mx-auto shadow-sm">
            
            <form action="umkm_proses.php" method="POST" enctype="multipart/form-data">
                
                <?php if($isEdit): ?>
                    <input type="hidden" name="id" value="<?= $data['id'] ?>">
                    <input type="hidden" name="old_image" value="<?= $data['image_url'] ?>">
                <?php endif; ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Usaha</label>
                            <input type="text" name="name" value="<?= $isEdit ? $data['name'] : '' ?>" required 
                                   class="w-full px-4 py-2 border border-gray-300 bg-gray-50 focus:border-amber-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Pemilik</label>
                            <input type="text" name="owner_name" value="<?= $isEdit ? $data['owner_name'] : '' ?>" required 
                                   class="w-full px-4 py-2 border border-gray-300 bg-gray-50 focus:border-amber-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Kategori</label>
                            <select name="category_id" required class="w-full px-4 py-2 border border-gray-300 bg-gray-50 focus:border-amber-500 focus:outline-none">
                                <option value="">Pilih Kategori</option>
                                <?php 
                                $cats = mysqli_query($conn, "SELECT * FROM categories");
                                while($c = mysqli_fetch_assoc($cats)): 
                                    $selected = ($isEdit && $data['category_id'] == $c['id']) ? 'selected' : '';
                                ?>
                                    <option value="<?= $c['id'] ?>" <?= $selected ?>><?= $c['name'] ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">No. Telepon / WA</label>
                            <input type="text" name="phone" value="<?= $isEdit ? $data['phone'] : '' ?>" required 
                                   class="w-full px-4 py-2 border border-gray-300 bg-gray-50 focus:border-amber-500 focus:outline-none">
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Lengkap</label>
                            <textarea name="address" rows="3" required class="w-full px-4 py-2 border border-gray-300 bg-gray-50 focus:border-amber-500 focus:outline-none"><?= $isEdit ? $data['address'] : '' ?></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Usaha</label>
                            <textarea name="description" rows="3" class="w-full px-4 py-2 border border-gray-300 bg-gray-50 focus:border-amber-500 focus:outline-none"><?= $isEdit ? $data['description'] : '' ?></textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Foto Usaha / Produk</label>
                            <?php if($isEdit && !empty($data['image_url'])): ?>
                                <div class="mb-2">
                                    <img src="../uploads/umkm/<?= $data['image_url'] ?>" class="w-24 h-24 object-cover border border-gray-300">
                                    <p class="text-xs text-gray-500 mt-1">Gambar saat ini</p>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:border-0 file:text-sm file:font-semibold file:bg-amber-500 file:text-white hover:file:bg-amber-600 cursor-pointer border border-gray-300 bg-gray-50">
                            <p class="text-xs text-gray-400 mt-1">*Format: JPG, PNG. Maks 2MB.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-4 border-t border-gray-200 flex justify-end gap-3">
                    <a href="umkm.php" class="px-6 py-2 border border-gray-300 text-gray-700 font-bold hover:bg-gray-100 transition">Batal</a>
                    <button type="submit" name="<?= $isEdit ? 'edit' : 'add' ?>" class="px-6 py-2 bg-slate-800 text-white font-bold hover:bg-slate-900 transition shadow-lg">
                        <?= $isEdit ? 'Update Data' : 'Simpan Data' ?>
                    </button>
                </div>

            </form>
        </div>
    </main>

    <?php include 'layouts/footer.php'; ?>
</div>