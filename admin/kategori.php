<?php include 'layouts/header.php'; ?>
<?php include '../config/koneksi.php'; ?>

<?php
// 1. Setup Pagination & Pencarian
$limit = 5; // Jumlah data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;
$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($conn, $_GET['keyword']) : '';

// 2. Hitung Total Data (Untuk menentukan jumlah halaman)
$sql_count = "SELECT COUNT(*) as total FROM categories WHERE name LIKE '%$keyword%'";
$result_count = mysqli_query($conn, $sql_count);
$row_count = mysqli_fetch_assoc($result_count);
$total_data = $row_count['total'];
$total_pages = ceil($total_data / $limit);

// 3. Ambil Data Kategori + Jumlah UMKM
$query = "SELECT categories.*, COUNT(umkm.id) as total_umkm 
          FROM categories 
          LEFT JOIN umkm ON categories.id = umkm.category_id 
          WHERE categories.name LIKE '%$keyword%'
          GROUP BY categories.id 
          ORDER BY categories.name ASC 
          LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $query);

// Nomor urut tabel (melanjutkan dari halaman sebelumnya)
$no = $offset + 1;
?>

<div class="flex flex-col flex-1 overflow-hidden" 
     x-data="{ modalOpen: false, isEdit: false, formId: '', formName: '' }">
    
    <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200">
        <div class="flex items-center">
            <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none lg:hidden">
                <i class='bx bx-menu text-3xl'></i>
            </button>
            <h2 class="text-xl font-bold text-slate-800 ml-4 lg:ml-0">Master Data Kategori</h2>
        </div>
        <div class="flex items-center gap-3">
             <div class="text-sm font-bold text-slate-700"><?= $_SESSION['name']; ?></div>
             <div class="h-10 w-10 bg-slate-800 text-white flex items-center justify-center font-bold text-lg">
                <?= substr($_SESSION['name'], 0, 1); ?>
            </div>
        </div>
    </header>

    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            
            <form action="" method="GET" class="w-full md:w-1/3 flex">
                <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" placeholder="Cari nama kategori..." 
                       class="w-full px-4 py-2 border border-gray-300 bg-white focus:outline-none focus:border-amber-500">
                <button type="submit" class="bg-slate-800 text-white px-4 py-2 hover:bg-slate-900 transition">
                    <i class='bx bx-search'></i>
                </button>
            </form>

            <button @click="modalOpen = true; isEdit = false; formName = '';" 
                    class="bg-amber-500 text-white px-6 py-2 font-bold hover:bg-amber-600 transition shadow-sm flex items-center gap-2 w-full md:w-auto justify-center">
                <i class='bx bx-plus'></i> Tambah Kategori
            </button>
        </div>

        <div class="bg-white border border-gray-200 shadow-sm w-full">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-800 text-white uppercase text-xs leading-normal">
                            <th class="py-3 px-6 text-center w-20">No</th>
                            <th class="py-3 px-6 text-left">Nama Kategori</th>
                            <th class="py-3 px-6 text-center">Jumlah UMKM Terdaftar</th>
                            <th class="py-3 px-6 text-center w-40">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 text-sm font-light">
                        <?php if(mysqli_num_rows($result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr class="border-b border-gray-200 hover:bg-gray-50 transition group">
                                <td class="py-4 px-6 text-center font-bold text-gray-500 group-hover:text-slate-800"><?= $no++ ?></td>
                                <td class="py-4 px-6 text-left font-semibold text-slate-800 text-base">
                                    <?= $row['name'] ?>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <?php if($row['total_umkm'] > 0): ?>
                                        <span class="bg-blue-100 text-blue-600 py-1 px-4 text-xs font-bold border border-blue-200">
                                            <?= $row['total_umkm'] ?> Unit
                                        </span>
                                    <?php else: ?>
                                        <span class="text-gray-400 text-xs italic bg-gray-100 px-3 py-1">Kosong</span>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <div class="flex item-center justify-center gap-2">
                                        <button @click="modalOpen = true; isEdit = true; formId = '<?= $row['id'] ?>'; formName = '<?= $row['name'] ?>';" 
                                                class="w-8 h-8 bg-blue-500 text-white hover:bg-blue-600 flex items-center justify-center transition" title="Edit">
                                            <i class='bx bx-edit'></i>
                                        </button>
                                        <a href="proses_kategori.php?delete=<?= $row['id'] ?>" onclick="return confirm('Hapus kategori ini?')" 
                                           class="w-8 h-8 bg-red-500 text-white hover:bg-red-600 flex items-center justify-center transition" title="Hapus">
                                            <i class='bx bx-trash'></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-10 text-gray-400 bg-gray-50">
                                    <i class='bx bx-folder-open text-4xl mb-2 block'></i>
                                    Data tidak ditemukan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex flex-col md:flex-row justify-between items-center gap-4">
                <span class="text-sm text-gray-500">
                    Menampilkan Halaman <b><?= $page ?></b> dari <b><?= $total_pages ?></b>
                </span>
                
                <div class="flex gap-1">
                    <?php if($page > 1): ?>
                        <a href="?page=<?= $page - 1 ?>&keyword=<?= $keyword ?>" class="px-3 py-1 bg-white border border-gray-300 text-gray-600 hover:bg-slate-800 hover:text-white transition">Prev</a>
                    <?php endif; ?>

                    <?php for($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?= $i ?>&keyword=<?= $keyword ?>" class="px-3 py-1 border border-gray-300 transition <?= $i == $page ? 'bg-amber-500 text-white border-amber-500' : 'bg-white text-gray-600 hover:bg-slate-800 hover:text-white' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php if($page < $total_pages): ?>
                        <a href="?page=<?= $page + 1 ?>&keyword=<?= $keyword ?>" class="px-3 py-1 bg-white border border-gray-300 text-gray-600 hover:bg-slate-800 hover:text-white transition">Next</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <div x-show="modalOpen" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            
            <div x-show="modalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" 
                 class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" @click="modalOpen = false" aria-hidden="true"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            
            <div x-show="modalOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                 class="inline-block align-bottom bg-white text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full border border-gray-200">
                
                <form action="proses_kategori.php" method="POST">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-bold text-slate-900 mb-4" id="modal-title">
                            <span x-text="isEdit ? 'Edit Kategori' : 'Tambah Kategori Baru'"></span>
                        </h3>
                        <input type="hidden" name="id" x-model="formId">
                        
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nama Kategori</label>
                        <input type="text" name="name" x-model="formName" required placeholder="Contoh: Kerajinan Tangan" 
                               class="w-full px-4 py-3 border border-gray-300 bg-gray-50 focus:outline-none focus:border-amber-500 transition">
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-100">
                        <button type="submit" :name="isEdit ? 'edit' : 'add'" 
                                class="w-full inline-flex justify-center border border-transparent shadow-sm px-4 py-2 bg-slate-800 text-base font-medium text-white hover:bg-slate-900 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                            <span x-text="isEdit ? 'Simpan Perubahan' : 'Tambah Data'"></span>
                        </button>
                        <button type="button" @click="modalOpen = false" class="mt-3 w-full inline-flex justify-center border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Batal
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <?php include 'layouts/footer.php'; ?>
</div>