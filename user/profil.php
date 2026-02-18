<?php include 'layouts/header.php'; ?>
<?php include '../config/koneksi.php'; ?>

<?php
// Ambil Data Existing
$user_id = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT * FROM umkm WHERE user_id = '$user_id'");
$data = mysqli_fetch_assoc($query);
$isEdit = mysqli_num_rows($query) > 0;
?>

<div class="flex flex-col flex-1 overflow-hidden">
    
    <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200 shadow-sm">
        <div class="flex items-center">
            <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none lg:hidden mr-4">
                <i class='bx bx-menu text-3xl'></i>
            </button>
            <h2 class="text-xl font-bold text-slate-800">
                <?= $isEdit ? 'Edit Profil Usaha' : 'Daftarkan Usaha Baru' ?>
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
        
        <?php if($isEdit): ?>
            <div class="mb-6 p-4 border border-l-4 bg-white shadow-sm flex justify-between items-center
                <?= $data['status'] == 'verified' ? 'border-emerald-500' : ($data['status'] == 'rejected' ? 'border-red-500' : 'border-amber-500') ?>">
                <div>
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Status Verifikasi</span>
                    <h3 class="text-lg font-bold <?= $data['status'] == 'verified' ? 'text-emerald-600' : ($data['status'] == 'rejected' ? 'text-red-600' : 'text-amber-600') ?> uppercase">
                        <?= $data['status'] ?>
                    </h3>
                    <?php if($data['status'] == 'pending'): ?>
                        <p class="text-xs text-gray-500 mt-1">Data sedang ditinjau admin. Perubahan data tidak mengubah antrian verifikasi.</p>
                    <?php elseif($data['status'] == 'rejected'): ?>
                        <p class="text-xs text-red-500 mt-1">Mohon perbaiki data sesuai arahan admin agar bisa diverifikasi ulang.</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="bg-white border border-gray-200 shadow-sm max-w-5xl mx-auto">
            <div class="bg-slate-800 text-white px-6 py-4 border-b border-slate-700">
                <h3 class="font-bold text-lg">Form Data UMKM</h3>
                <p class="text-slate-400 text-xs">Isi data dengan lengkap dan benar.</p>
            </div>

            <form action="proses_profil.php" method="POST" enctype="multipart/form-data" class="p-8">
                
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                    
                    <div class="md:col-span-4 space-y-4">
                        <label class="block text-sm font-bold text-gray-700">Foto Tempat Usaha / Logo</label>
                        
                        <div class="border-2 border-dashed border-gray-300 bg-gray-50 p-4 text-center hover:bg-gray-100 transition relative">
                            <?php if($isEdit && !empty($data['image_url']) && file_exists("../uploads/umkm/".$data['image_url'])): ?>
                                <img src="../uploads/umkm/<?= $data['image_url'] ?>" class="w-full h-48 object-cover mb-2 border border-gray-200">
                                <p class="text-xs text-green-600 font-bold">Gambar Saat Ini</p>
                            <?php else: ?>
                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center mb-2 text-gray-400">
                                    <i class='bx bxs-image text-4xl'></i>
                                </div>
                                <p class="text-xs text-gray-500">Belum ada gambar</p>
                            <?php endif; ?>
                            
                            <input type="file" name="image" accept="image/*" class="mt-4 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:border-0 file:text-xs file:font-semibold file:bg-slate-800 file:text-white hover:file:bg-slate-900 cursor-pointer">
                            <p class="text-xs text-gray-400 mt-2">*Format: JPG, PNG. Max 2MB.</p>
                        </div>
                    </div>

                    <div class="md:col-span-8 space-y-5">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Usaha</label>
                                <input type="text" name="name" value="<?= $isEdit ? $data['name'] : '' ?>" required placeholder="Contoh: Keripik Pisang Bu Nanik"
                                       class="w-full px-4 py-3 border border-gray-300 bg-gray-50 focus:outline-none focus:border-amber-500 transition shadow-sm placeholder-gray-400">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Nama Pemilik</label>
                                <input type="text" name="owner_name" value="<?= $isEdit ? $data['owner_name'] : $_SESSION['name'] ?>" required 
                                       class="w-full px-4 py-3 border border-gray-300 bg-gray-50 focus:outline-none focus:border-amber-500 transition shadow-sm">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Kategori Usaha</label>
                                <select name="category_id" required class="w-full px-4 py-3 border border-gray-300 bg-gray-50 focus:outline-none focus:border-amber-500 transition shadow-sm">
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php 
                                    $cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
                                    while($c = mysqli_fetch_assoc($cats)): 
                                        $selected = ($isEdit && $data['category_id'] == $c['id']) ? 'selected' : '';
                                    ?>
                                        <option value="<?= $c['id'] ?>" <?= $selected ?>><?= $c['name'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">No. HP / WhatsApp</label>
                                <input type="number" name="phone" value="<?= $isEdit ? $data['phone'] : '' ?>" required placeholder="08xxxxxxxxxx"
                                       class="w-full px-4 py-3 border border-gray-300 bg-gray-50 focus:outline-none focus:border-amber-500 transition shadow-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Lengkap</label>
                            <textarea name="address" rows="3" required placeholder="Jalan, Dusun, RT/RW..."
                                      class="w-full px-4 py-3 border border-gray-300 bg-gray-50 focus:outline-none focus:border-amber-500 transition shadow-sm"><?= $isEdit ? $data['address'] : '' ?></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Deskripsi Singkat Usaha</label>
                            <textarea name="description" rows="3" placeholder="Jelaskan produk utama anda..."
                                      class="w-full px-4 py-3 border border-gray-300 bg-gray-50 focus:outline-none focus:border-amber-500 transition shadow-sm"><?= $isEdit ? $data['description'] : '' ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
                    <button type="submit" name="simpan" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-8 shadow-lg transition duration-300 flex items-center gap-2">
                        <i class='bx bxs-save text-xl'></i>
                        <?= $isEdit ? 'UPDATE DATA' : 'DAFTARKAN USAHA' ?>
                    </button>
                </div>

            </form>
        </div>

    </main>

    <?php include 'layouts/footer.php'; ?>
</div>