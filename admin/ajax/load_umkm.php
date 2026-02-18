<?php
include '../../config/koneksi.php';

// Menangkap parameter dari Ajax
$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
$status  = isset($_GET['status']) ? $_GET['status'] : '';
$limit   = isset($_GET['limit']) ? $_GET['limit'] : 10;
$page    = isset($_GET['page']) ? $_GET['page'] : 1;

// Hitung Offset
$offset = ($page - 1) * $limit;

// Base Query
$sql = "SELECT umkm.*, categories.name as category_name, users.username 
        FROM umkm 
        JOIN categories ON umkm.category_id = categories.id 
        JOIN users ON umkm.user_id = users.id 
        WHERE (umkm.name LIKE '%$keyword%' OR umkm.owner_name LIKE '%$keyword%')";

// Tambah Filter Status jika ada
if($status != '') {
    $sql .= " AND umkm.status = '$status'";
}

// Tambah Sorting (Terbaru diatas)
$sql .= " ORDER BY umkm.created_at DESC";

// Hitung Total Data (untuk pagination)
$result_count = mysqli_query($conn, $sql);
$total_data = mysqli_num_rows($result_count);
$total_pages = ceil($total_data / $limit);

// Tambah Limit & Offset untuk data yang ditampilkan
$sql .= " LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        // Tentukan Warna Badge Status
        $badgeClass = "bg-gray-100 text-gray-800";
        if($row['status'] == 'pending') $badgeClass = "bg-amber-100 text-amber-600 border border-amber-200";
        if($row['status'] == 'verified') $badgeClass = "bg-emerald-100 text-emerald-600 border border-emerald-200";
        if($row['status'] == 'rejected') $badgeClass = "bg-red-100 text-red-600 border border-red-200";
?>
    <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
        <td class="py-4 px-6">
            <div class="font-bold text-slate-800"><?= $row['name'] ?></div>
            <div class="text-xs text-gray-500">Pemilik: <?= $row['owner_name'] ?></div>
        </td>
        <td class="py-4 px-6 text-sm"><?= $row['category_name'] ?></td>
        <td class="py-4 px-6 text-sm"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
        <td class="py-4 px-6 text-center">
            <span class="<?= $badgeClass ?> px-3 py-1 text-xs font-bold uppercase tracking-wider inline-block">
                <?= $row['status'] ?>
            </span>
        </td>
        <td class="py-4 px-6 text-center">
            <div class="flex item-center justify-center gap-2">
                <button onclick="alert('Fitur Detail Segera Hadir')" class="w-8 h-8 bg-blue-500 text-white hover:bg-blue-600 flex items-center justify-center" title="Lihat Detail">
                    <i class='bx bx-show'></i>
                </button>
                
                <?php if($row['status'] == 'pending'): ?>
                    <a href="proses_verifikasi.php?id=<?= $row['id'] ?>&act=verify" onclick="return confirm('Verifikasi UMKM ini?')" class="w-8 h-8 bg-emerald-500 text-white hover:bg-emerald-600 flex items-center justify-center" title="Terima">
                        <i class='bx bx-check'></i>
                    </a>
                    <a href="proses_verifikasi.php?id=<?= $row['id'] ?>&act=reject" onclick="return confirm('Tolak UMKM ini?')" class="w-8 h-8 bg-red-500 text-white hover:bg-red-600 flex items-center justify-center" title="Tolak">
                        <i class='bx bx-x'></i>
                    </a>
                <?php endif; ?>
            </div>
        </td>
    </tr>
<?php 
    }
} else {
    echo '<tr><td colspan="5" class="py-8 text-center text-gray-400">Data tidak ditemukan.</td></tr>';
}
?>

<input type="hidden" id="total_pages_server" value="<?= $total_pages ?>">