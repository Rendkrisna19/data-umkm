<?php include 'layouts/header.php'; ?>
<?php include '../config/koneksi.php'; ?>

<?php
$user_id = $_SESSION['user_id'];
// Cek apakah punya UMKM
$q_chk = mysqli_query($conn, "SELECT id FROM umkm WHERE user_id = '$user_id'");
$d_chk = mysqli_fetch_assoc($q_chk);
$has_umkm = ($d_chk);
$umkm_id = $has_umkm ? $d_chk['id'] : 0;
?>

<div class="flex flex-col flex-1 overflow-hidden">
    
    <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200 shadow-sm">
        <div class="flex items-center">
            <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none lg:hidden mr-4">
                <i class='bx bx-menu text-3xl'></i>
            </button>
            <h2 class="text-xl font-bold text-slate-800">Produk Saya</h2>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-sm font-semibold text-gray-600 hidden md:inline">Halo, <?= $_SESSION['name'] ?></span>
            <div class="w-8 h-8 bg-amber-500 text-white flex items-center justify-center font-bold">
                <?= substr($_SESSION['name'], 0, 1) ?>
            </div>
        </div>
    </header>

    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
        
        <?php if(!$has_umkm): ?>
             <div class="text-center py-20 bg-white border border-gray-200 shadow-sm">
                <i class='bx bxs-store-alt text-6xl text-gray-300 mb-4'></i>
                <h3 class="text-xl font-bold text-gray-700">Belum Ada Toko</h3>
                <p class="text-gray-500 mb-6">Anda harus mendaftarkan usaha dulu sebelum menambah produk.</p>
                <a href="profil.php" class="bg-amber-500 text-white px-6 py-3 font-bold hover:bg-amber-600 transition">
                    Daftar Usaha Sekarang
                </a>
            </div>
        <?php else: ?>

            <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <form action="" method="GET" class="w-full md:w-1/3 relative">
                    <input type="text" name="keyword" placeholder="Cari produk..." value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : '' ?>"
                           class="w-full pl-10 pr-4 py-3 border border-gray-300 bg-white focus:outline-none focus:border-amber-500 transition shadow-sm">
                    <i class='bx bx-search absolute left-3 top-3.5 text-gray-400 text-xl'></i>
                </form>

                <a href="produk_form.php" class="w-full md:w-auto bg-amber-500 text-white px-6 py-3 font-bold hover:bg-amber-600 transition shadow-sm flex items-center justify-center gap-2">
                    <i class='bx bx-plus'></i> Tambah Produk
                </a>
            </div>

            <div class="bg-white border border-gray-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-800 text-white uppercase text-xs leading-normal">
                                <th class="py-3 px-6 text-center w-20">Gambar</th>
                                <th class="py-3 px-6 text-left">Nama Produk</th>
                                <th class="py-3 px-6 text-left">Harga</th>
                                <th class="py-3 px-6 text-left w-1/3">Deskripsi</th>
                                <th class="py-3 px-6 text-center w-32">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm font-light">
                            <?php
                            $keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($conn, $_GET['keyword']) : '';
                            $query = "SELECT * FROM products WHERE umkm_id = '$umkm_id' AND name LIKE '%$keyword%' ORDER BY id DESC";
                            $result = mysqli_query($conn, $query);

                            if(mysqli_num_rows($result) > 0):
                                while($row = mysqli_fetch_assoc($result)):
                            ?>
                            <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                                <td class="py-4 px-6 text-center">
                                    <?php if($row['image_url'] && file_exists("../uploads/products/".$row['image_url'])): ?>
                                        <img src="../uploads/products/<?= $row['image_url'] ?>" class="w-16 h-16 object-cover border border-gray-200 bg-white p-1">
                                    <?php else: ?>
                                        <div class="w-16 h-16 bg-gray-100 flex items-center justify-center text-xs text-gray-400">No Img</div>
                                    <?php endif; ?>
                                </td>
                                <td class="py-4 px-6 font-bold text-slate-800">
                                    <?= $row['name'] ?>
                                </td>
                                <td class="py-4 px-6 text-amber-600 font-bold">
                                    Rp <?= number_format($row['price'], 0, ',', '.') ?>
                                </td>
                                <td class="py-4 px-6 text-xs text-gray-500">
                                    <?= substr($row['description'], 0, 80) ?>...
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <div class="flex item-center justify-center gap-2">
                                        <a href="produk_form.php?id=<?= $row['id'] ?>" class="w-8 h-8 bg-blue-500 text-white hover:bg-blue-600 flex items-center justify-center transition" title="Edit">
                                            <i class='bx bx-edit'></i>
                                        </a>
                                        <a href="proses_produk.php?delete=<?= $row['id'] ?>" onclick="return confirm('Hapus produk ini?')" class="w-8 h-8 bg-red-500 text-white hover:bg-red-600 flex items-center justify-center transition" title="Hapus">
                                            <i class='bx bx-trash'></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-10 bg-gray-50 text-gray-400">
                                    <i class='bx bx-package text-4xl mb-2 block'></i>
                                    Belum ada produk yang ditambahkan.
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php endif; ?>

    </main>

    <?php include 'layouts/footer.php'; ?>
</div>