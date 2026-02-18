<?php include 'layouts/header.php'; ?>
<?php include '../config/koneksi.php'; ?>

<?php
// === LOGIC PAGINATION & FILTER ===
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($conn, $_GET['keyword']) : '';

// Query Join Users dan UMKM
// Kita mengambil data dari tabel UMKM karena disitulah data "Pemilik" (Real Name, Phone, Address) disimpan.
// Kita join ke tabel users untuk melihat username akunnya.
$sql_base = "FROM umkm u 
             JOIN users us ON u.user_id = us.id 
             WHERE (u.owner_name LIKE '%$keyword%' OR u.name LIKE '%$keyword%' OR u.phone LIKE '%$keyword%')";

// Hitung Total
$sql_count = "SELECT COUNT(*) as total " . $sql_base;
$res_count = mysqli_query($conn, $sql_count);
$row_count = mysqli_fetch_assoc($res_count);
$total_pages = ceil($row_count['total'] / $limit);

// Ambil Data
$sql_data = "SELECT u.*, us.username, us.created_at as join_date " . $sql_base . " ORDER BY u.owner_name ASC LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $sql_data);
$no = $offset + 1;
?>

<div class="flex flex-col flex-1 overflow-hidden">
    
    <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200">
        <div class="flex items-center">
            <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none lg:hidden">
                <i class='bx bx-menu text-3xl'></i>
            </button>
            <h2 class="text-xl font-bold text-slate-800 ml-4 lg:ml-0">Data Pemilik UMKM</h2>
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
            <form action="" method="GET" class="w-full md:w-1/3 relative">
                <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" placeholder="Cari nama pemilik, usaha, atau no HP..." 
                       class="w-full pl-10 pr-4 py-3 border border-gray-300 bg-white focus:outline-none focus:border-amber-500 transition shadow-sm">
                <i class='bx bx-search absolute left-3 top-3.5 text-gray-400 text-xl'></i>
            </form>
        </div>

        <div class="bg-white border border-gray-200 shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-800 text-white uppercase text-xs leading-normal">
                            <th class="py-3 px-6 text-center w-16">No</th>
                            <th class="py-3 px-6 text-left">Nama Pemilik</th>
                            <th class="py-3 px-6 text-left">Usaha Milik</th>
                            <th class="py-3 px-6 text-left">Kontak & Alamat</th>
                            <th class="py-3 px-6 text-left">Akun User</th>
                            <th class="py-3 px-6 text-center">Status Data</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 text-sm font-light">
                        <?php if(mysqli_num_rows($result) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                                <td class="py-4 px-6 text-center font-bold"><?= $no++ ?></td>
                                <td class="py-4 px-6 text-left align-top">
                                    <div class="font-bold text-slate-800 text-base"><?= $row['owner_name'] ?></div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        <i class='bx bxs-calendar'></i> Join: <?= date('d M Y', strtotime($row['join_date'])) ?>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-left align-top">
                                    <div class="font-semibold text-amber-600">
                                        <i class='bx bxs-store'></i> <?= $row['name'] ?>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-left align-top">
                                    <div class="flex items-center gap-2 mb-1">
                                        <i class='bx bxs-phone text-gray-400'></i> 
                                        <span class="font-semibold"><?= $row['phone'] ?></span>
                                    </div>
                                    <div class="flex items-start gap-2 text-xs">
                                        <i class='bx bxs-map text-gray-400 mt-0.5'></i> 
                                        <span class="truncate w-40 block" title="<?= $row['address'] ?>"><?= $row['address'] ?></span>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-left align-top">
                                    <span class="bg-gray-100 text-gray-600 px-2 py-1 text-xs font-mono">
                                        @<?= $row['username'] ?>
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-center align-top">
                                    <?php 
                                        $color = 'bg-gray-100 text-gray-600';
                                        if($row['status'] == 'verified') $color = 'bg-emerald-100 text-emerald-600';
                                        if($row['status'] == 'pending') $color = 'bg-amber-100 text-amber-600';
                                        if($row['status'] == 'rejected') $color = 'bg-red-100 text-red-600';
                                    ?>
                                    <span class="<?= $color ?> px-2 py-1 text-[10px] font-bold uppercase tracking-wider">
                                        <?= $row['status'] ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-8 text-gray-400">
                                    Data pemilik tidak ditemukan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-between items-center">
                <span class="text-xs text-gray-500">Hal <?= $page ?> dari <?= $total_pages ?></span>
                <div class="flex gap-1">
                    <?php if($page > 1): ?>
                        <a href="?page=<?= $page-1 ?>&keyword=<?= $keyword ?>" class="px-3 py-1 border border-gray-300 bg-white hover:bg-slate-800 hover:text-white transition text-xs">Prev</a>
                    <?php endif; ?>
                    <?php if($page < $total_pages): ?>
                        <a href="?page=<?= $page+1 ?>&keyword=<?= $keyword ?>" class="px-3 py-1 border border-gray-300 bg-white hover:bg-slate-800 hover:text-white transition text-xs">Next</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </main>

    <?php include 'layouts/footer.php'; ?>
</div>