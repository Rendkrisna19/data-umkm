<?php include 'layouts/header.php'; ?>
<?php include '../config/koneksi.php'; ?>

<div class="flex flex-col flex-1 overflow-hidden">
    
    <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200">
        <div class="flex items-center">
            <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none lg:hidden">
                <i class='bx bx-menu text-3xl'></i>
            </button>
            <h2 class="text-xl font-bold text-slate-800 ml-4 lg:ml-0">Manajemen Data UMKM</h2>
        </div>
        <div class="flex items-center gap-3">
             <div class="text-sm font-bold text-slate-700"><?= $_SESSION['name']; ?></div>
             <div class="h-10 w-10 bg-slate-800 text-white flex items-center justify-center font-bold text-lg">
                <?= substr($_SESSION['name'], 0, 1); ?>
            </div>
        </div>
    </header>

    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
        
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-slate-700">Daftar Semua UMKM</h3>
            <a href="umkm_form.php" class="bg-amber-500 text-white px-4 py-2 font-bold hover:bg-amber-600 transition shadow-sm flex items-center gap-2">
                <i class='bx bx-plus'></i> Tambah UMKM
            </a>
        </div>

        <div class="bg-white border border-gray-200 shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-800 text-white uppercase text-xs leading-normal">
                            <th class="py-3 px-6 text-center">Gambar</th>
                            <th class="py-3 px-6 text-left">Nama Usaha / Pemilik</th>
                            <th class="py-3 px-6 text-left">Kategori</th>
                            <th class="py-3 px-6 text-left">Kontak</th>
                            <th class="py-3 px-6 text-center">Status</th>
                            <th class="py-3 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 text-sm font-light">
                        <?php
                        // Query Join ke Categories
                        $query = "SELECT umkm.*, categories.name as category_name 
                                  FROM umkm 
                                  LEFT JOIN categories ON umkm.category_id = categories.id 
                                  ORDER BY umkm.id DESC";
                        $result = mysqli_query($conn, $query);

                        if(mysqli_num_rows($result) > 0):
                            while($row = mysqli_fetch_assoc($result)):
                        ?>
                        <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                            <td class="py-3 px-6 text-center">
                                <?php if($row['image_url'] && file_exists("../uploads/umkm/".$row['image_url'])): ?>
                                    <img src="../uploads/umkm/<?= $row['image_url'] ?>" class="w-16 h-16 object-cover border border-gray-200 inline-block">
                                <?php else: ?>
                                    <div class="w-16 h-16 bg-gray-200 flex items-center justify-center text-xs text-gray-500 mx-auto">No Image</div>
                                <?php endif; ?>
                            </td>
                            <td class="py-3 px-6 text-left">
                                <div class="font-bold text-slate-800"><?= $row['name'] ?></div>
                                <div class="text-xs"><?= $row['owner_name'] ?></div>
                            </td>
                            <td class="py-3 px-6 text-left">
                                <span class="bg-gray-100 text-gray-800 py-1 px-3 text-xs font-bold uppercase">
                                    <?= $row['category_name'] ?>
                                </span>
                            </td>
                            <td class="py-3 px-6 text-left">
                                <div class="flex items-center gap-1">
                                    <i class='bx bxs-phone'></i> <?= $row['phone'] ?>
                                </div>
                                <div class="text-xs truncate w-32" title="<?= $row['address'] ?>">
                                    <?= $row['address'] ?>
                                </div>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <?php 
                                    $statusColor = 'bg-gray-100 text-gray-800';
                                    if($row['status'] == 'verified') $statusColor = 'bg-emerald-100 text-emerald-600';
                                    if($row['status'] == 'pending') $statusColor = 'bg-amber-100 text-amber-600';
                                    if($row['status'] == 'rejected') $statusColor = 'bg-red-100 text-red-600';
                                ?>
                                <span class="<?= $statusColor ?> py-1 px-3 text-xs font-bold uppercase">
                                    <?= $row['status'] ?>
                                </span>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <div class="flex item-center justify-center gap-2">
                                    <a href="umkm_form.php?id=<?= $row['id'] ?>" class="w-8 h-8 bg-blue-500 text-white hover:bg-blue-600 flex items-center justify-center" title="Edit">
                                        <i class='bx bx-edit'></i>
                                    </a>
                                    <a href="umkm_proses.php?delete=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus data ini? Gambar juga akan terhapus.')" class="w-8 h-8 bg-red-500 text-white hover:bg-red-600 flex items-center justify-center" title="Hapus">
                                        <i class='bx bx-trash'></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-8 text-gray-400">Belum ada data UMKM.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <?php include 'layouts/footer.php'; ?>
</div>