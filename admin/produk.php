<?php include 'layouts/header.php'; ?>
<?php include '../config/koneksi.php'; ?>

<?php
// === LOGIC HAPUS PRODUK ===
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    // Ambil info gambar dulu
    $q = mysqli_query($conn, "SELECT image_url FROM products WHERE id='$id'");
    if(mysqli_num_rows($q) > 0){
        $row = mysqli_fetch_assoc($q);
        if ($row['image_url'] != 'default_product.png' && file_exists("../uploads/products/" . $row['image_url'])) {
            unlink("../uploads/products/" . $row['image_url']);
        }
        mysqli_query($conn, "DELETE FROM products WHERE id='$id'");
        echo "<script>alert('Produk berhasil dihapus!'); window.location='produk.php';</script>";
    }
}

// === LOGIC PAGINATION & FILTER ===
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($conn, $_GET['keyword']) : '';
$cat_filter = isset($_GET['category']) ? $_GET['category'] : '';

// Base Query
$sql_base = "FROM products p 
             JOIN umkm u ON p.umkm_id = u.id 
             LEFT JOIN categories c ON u.category_id = c.id 
             WHERE (p.name LIKE '%$keyword%' OR u.name LIKE '%$keyword%' OR u.owner_name LIKE '%$keyword%')";

if($cat_filter != '') {
    $sql_base .= " AND u.category_id = '$cat_filter'";
}

// Hitung Total Data
$sql_count = "SELECT COUNT(*) as total " . $sql_base;
$res_count = mysqli_query($conn, $sql_count);
$row_count = mysqli_fetch_assoc($res_count);
$total_pages = ceil($row_count['total'] / $limit);

// Ambil Data
$sql_data = "SELECT p.*, u.name as umkm_name, u.owner_name, c.name as category_name " . $sql_base . " ORDER BY p.id DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $sql_data);
$no = $offset + 1;
?>

<div class="flex flex-col flex-1 overflow-hidden">
    
    <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200">
        <div class="flex items-center">
            <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none lg:hidden">
                <i class='bx bx-menu text-3xl'></i>
            </button>
            <h2 class="text-xl font-bold text-slate-800 ml-4 lg:ml-0">Data Semua Produk</h2>
        </div>
        <div class="flex items-center gap-3">
             <div class="text-sm font-bold text-slate-700"><?= $_SESSION['name']; ?></div>
             <div class="h-10 w-10 bg-slate-800 text-white flex items-center justify-center font-bold text-lg">
                <?= substr($_SESSION['name'], 0, 1); ?>
            </div>
        </div>
    </header>

    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
        
        <div class="bg-white border border-gray-200 p-4 mb-6 shadow-sm">
            <form action="" method="GET" class="flex flex-col md:flex-row gap-4">
                
                <div class="flex-1">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Cari Produk / Toko</label>
                    <div class="relative">
                        <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" placeholder="Nama produk, toko, atau pemilik..." 
                               class="w-full pl-10 pr-4 py-2 border border-gray-300 bg-gray-50 focus:outline-none focus:border-amber-500 transition">
                        <i class='bx bx-search absolute left-3 top-2.5 text-gray-400 text-lg'></i>
                    </div>
                </div>

                <div class="w-full md:w-64">
                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Kategori Toko</label>
                    <select name="category" class="w-full px-4 py-2 border border-gray-300 bg-gray-50 focus:outline-none focus:border-amber-500 transition">
                        <option value="">Semua Kategori</option>
                        <?php 
                        $cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
                        while($c = mysqli_fetch_assoc($cats)): 
                            $selected = ($cat_filter == $c['id']) ? 'selected' : '';
                        ?>
                            <option value="<?= $c['id'] ?>" <?= $selected ?>><?= $c['name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit" class="bg-slate-800 text-white px-6 py-2 font-bold hover:bg-slate-900 transition shadow-sm h-10 w-full md:w-auto">
                        FILTER
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white border border-gray-200 shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-800 text-white uppercase text-xs leading-normal">
                            <th class="py-3 px-6 text-center">Gambar</th>
                            <th class="py-3 px-6 text-left">Info Produk</th>
                            <th class="py-3 px-6 text-left">Asal Toko (UMKM)</th>
                            <th class="py-3 px-6 text-left">Harga</th>
                            <th class="py-3 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 text-sm font-light">
                        <?php if(mysqli_num_rows($result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                                <td class="py-3 px-6 text-center">
                                    <?php if($row['image_url'] && file_exists("../uploads/products/".$row['image_url'])): ?>
                                        <img src="../uploads/products/<?= $row['image_url'] ?>" class="w-16 h-16 object-cover border border-gray-200 p-1">
                                    <?php else: ?>
                                        <div class="w-16 h-16 bg-gray-100 flex items-center justify-center text-xs text-gray-400 mx-auto">No Img</div>
                                    <?php endif; ?>
                                </td>
                                <td class="py-3 px-6 text-left align-middle">
                                    <div class="font-bold text-slate-800 text-base"><?= $row['name'] ?></div>
                                    <div class="text-xs text-gray-500 mt-1 truncate w-48" title="<?= $row['description'] ?>">
                                        <?= substr($row['description'], 0, 50) ?>...
                                    </div>
                                </td>
                                <td class="py-3 px-6 text-left align-middle">
                                    <div class="font-semibold text-amber-600">
                                        <i class='bx bxs-store'></i> <?= $row['umkm_name'] ?>
                                    </div>
                                    <div class="text-xs text-gray-500">Pemilik: <?= $row['owner_name'] ?></div>
                                    <span class="text-[10px] bg-gray-200 px-2 py-0.5 mt-1 inline-block uppercase font-bold">
                                        <?= $row['category_name'] ?>
                                    </span>
                                </td>
                                <td class="py-3 px-6 text-left align-middle font-bold text-slate-700">
                                    Rp <?= number_format($row['price'], 0, ',', '.') ?>
                                </td>
                                <td class="py-3 px-6 text-center align-middle">
                                    <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Hapus produk ini secara permanen?')" 
                                       class="inline-flex items-center justify-center w-8 h-8 bg-red-100 text-red-600 hover:bg-red-600 hover:text-white transition" title="Hapus Produk">
                                        <i class='bx bx-trash'></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-8 text-gray-400">Data produk tidak ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-between items-center">
                <span class="text-xs text-gray-500">Hal <?= $page ?> dari <?= $total_pages ?></span>
                <div class="flex gap-1">
                    <?php if($page > 1): ?>
                        <a href="?page=<?= $page-1 ?>&keyword=<?= $keyword ?>&category=<?= $cat_filter ?>" class="px-3 py-1 border border-gray-300 bg-white hover:bg-slate-800 hover:text-white transition text-xs">Prev</a>
                    <?php endif; ?>
                    <?php if($page < $total_pages): ?>
                        <a href="?page=<?= $page+1 ?>&keyword=<?= $keyword ?>&category=<?= $cat_filter ?>" class="px-3 py-1 border border-gray-300 bg-white hover:bg-slate-800 hover:text-white transition text-xs">Next</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </main>

    <?php include 'layouts/footer.php'; ?>
</div>