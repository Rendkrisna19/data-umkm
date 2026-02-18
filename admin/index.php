<?php include 'layouts/header.php'; ?>
<?php include '../config/koneksi.php'; ?>

<?php
// === 1. LOGIC MENGHITUNG DATA REAL DARI DATABASE ===

// Hitung Total UMKM
$q1 = mysqli_query($conn, "SELECT COUNT(*) as total FROM umkm");
$d1 = mysqli_fetch_assoc($q1);
$total_umkm = $d1['total'];

// Hitung UMKM Pending (Perlu Verifikasi)
$q2 = mysqli_query($conn, "SELECT COUNT(*) as total FROM umkm WHERE status='pending'");
$d2 = mysqli_fetch_assoc($q2);
$total_pending = $d2['total'];

// Hitung Total Produk
$q3 = mysqli_query($conn, "SELECT COUNT(*) as total FROM products");
$d3 = mysqli_fetch_assoc($q3);
$total_produk = $d3['total'];

// Hitung Total User (Hanya Role User/Pelaku UMKM)
$q4 = mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role='user'");
$d4 = mysqli_fetch_assoc($q4);
$total_users = $d4['total'];
?>

<div class="flex flex-col flex-1 overflow-hidden">
    
   <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200">
        <div class="flex items-center">
            <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none lg:hidden">
                <i class='bx bx-menu text-3xl'></i>
            </button>
            <h2 class="text-xl font-bold text-slate-800 ml-4 lg:ml-0">Dashboard Overview</h2>
        </div>
        
        <a href="profile.php" class="flex items-center gap-3 hover:bg-gray-50 p-2 transition">
            <div class="text-right hidden md:block">
                <div class="text-sm font-bold text-slate-700"><?= $_SESSION['name']; ?></div>
                <div class="text-xs text-gray-500">Administrator</div>
            </div>
            
            <?php 
            // Cek session photo (ini diset saat login atau update profile)
            $photo_profile = isset($_SESSION['photo']) ? $_SESSION['photo'] : '';
            if(!empty($photo_profile) && file_exists("../uploads/users/".$photo_profile)): 
            ?>
                <img src="../uploads/users/<?= $photo_profile ?>" class="h-10 w-10 object-cover border border-gray-300">
            <?php else: ?>
                <div class="h-10 w-10 bg-slate-800 text-white flex items-center justify-center font-bold text-lg">
                    <?= substr($_SESSION['name'], 0, 1); ?>
                </div>
            <?php endif; ?>
        </a>
    </header>

    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-5 border-l-4 border-amber-500 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total UMKM</p>
                        <h3 class="text-2xl font-bold text-slate-800 mt-1"><?= $total_umkm ?></h3>
                    </div>
                    <div class="p-3 bg-amber-100 text-amber-600">
                        <i class='bx bxs-store text-2xl'></i>
                    </div>
                </div>
            </div>

            <div class="bg-white p-5 border-l-4 border-red-500 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Perlu Verifikasi</p>
                        <h3 class="text-2xl font-bold text-red-600 mt-1"><?= $total_pending ?></h3>
                    </div>
                    <div class="p-3 bg-red-100 text-red-600">
                        <i class='bx bxs-bell-ring text-2xl'></i>
                    </div>
                </div>
            </div>

            <div class="bg-white p-5 border-l-4 border-blue-500 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Total Produk</p>
                        <h3 class="text-2xl font-bold text-slate-800 mt-1"><?= $total_produk ?></h3>
                    </div>
                    <div class="p-3 bg-blue-100 text-blue-600">
                        <i class='bx bxs-box text-2xl'></i>
                    </div>
                </div>
            </div>

            <div class="bg-white p-5 border-l-4 border-green-500 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-xs font-bold uppercase tracking-wider">Pelaku UMKM</p>
                        <h3 class="text-2xl font-bold text-slate-800 mt-1"><?= $total_users ?></h3>
                    </div>
                    <div class="p-3 bg-green-100 text-green-600">
                        <i class='bx bxs-user-detail text-2xl'></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <div class="bg-white p-6 shadow-sm border border-gray-200">
                <h3 class="text-lg font-bold text-slate-800 mb-4">Sebaran Kategori UMKM</h3>
                <canvas id="chartKategori"></canvas>
            </div>

            <div class="bg-white p-6 shadow-sm border border-gray-200">
                <h3 class="text-lg font-bold text-slate-800 mb-4">Statistik Pendaftaran (Bulanan)</h3>
                <canvas id="chartPendaftaran"></canvas>
            </div>
        </div>

        <div class="bg-white shadow-sm border border-gray-200 mb-8">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                <h3 class="text-lg font-bold text-slate-800">5 UMKM Terbaru Mendaftar</h3>
                <a href="verifikasi.php" class="text-sm text-amber-600 font-bold hover:underline">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-800 text-white uppercase text-xs leading-normal">
                            <th class="py-3 px-6 text-left">Nama Usaha</th>
                            <th class="py-3 px-6 text-left">Pemilik</th>
                            <th class="py-3 px-6 text-center">Kategori</th>
                            <th class="py-3 px-6 text-center">Tanggal</th>
                            <th class="py-3 px-6 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 text-sm font-light">
                        <?php
                        // Query mengambil 5 data UMKM terakhir
                        $q_recent = "SELECT umkm.*, categories.name as category_name 
                                     FROM umkm 
                                     LEFT JOIN categories ON umkm.category_id = categories.id 
                                     ORDER BY umkm.created_at DESC 
                                     LIMIT 5";
                        $r_recent = mysqli_query($conn, $q_recent);

                        if(mysqli_num_rows($r_recent) > 0):
                            while($row = mysqli_fetch_assoc($r_recent)):
                        ?>
                        <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                            <td class="py-3 px-6 text-left font-bold text-slate-700">
                                <?= $row['name'] ?>
                            </td>
                            <td class="py-3 px-6 text-left">
                                <?= $row['owner_name'] ?>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <span class="bg-gray-100 text-gray-800 py-1 px-3 text-xs font-bold uppercase">
                                    <?= $row['category_name'] ?? 'Lainnya' ?>
                                </span>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <?= date('d M Y', strtotime($row['created_at'])) ?>
                            </td>
                            <td class="py-3 px-6 text-center">
                                <?php 
                                    $statusClass = 'bg-gray-100 text-gray-600';
                                    if($row['status'] == 'verified') $statusClass = 'bg-emerald-100 text-emerald-600';
                                    if($row['status'] == 'pending') $statusClass = 'bg-amber-100 text-amber-600';
                                    if($row['status'] == 'rejected') $statusClass = 'bg-red-100 text-red-600';
                                ?>
                                <span class="<?= $statusClass ?> py-1 px-3 text-xs font-bold uppercase">
                                    <?= $row['status'] ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-6 text-gray-400">Belum ada data pendaftaran.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </main>

    <?php include 'layouts/footer.php'; ?>
</div>

<script>
    // Konfigurasi Chart Kategori
    const ctxKategori = document.getElementById('chartKategori').getContext('2d');
    const chartKategori = new Chart(ctxKategori, {
        type: 'bar',
        data: {
            labels: ['Kuliner', 'Fashion', 'Jasa', 'Sembako', 'Kerajinan', 'Agrobisnis'],
            datasets: [{
                label: 'Jumlah UMKM',
                data: [45, 20, 15, 30, 10, 5], // Dummy
                backgroundColor: [
                    '#f59e0b', '#3b82f6', '#8b5cf6', '#10b981', '#ef4444', '#6366f1'
                ],
                borderWidth: 0
            }]
        },
        options: { scales: { y: { beginAtZero: true } } }
    });

    // Konfigurasi Chart Pendaftaran
    const ctxPendaftaran = document.getElementById('chartPendaftaran').getContext('2d');
    const chartPendaftaran = new Chart(ctxPendaftaran, {
        type: 'line',
        data: {
            labels: ['Okt', 'Nov', 'Des', 'Jan', 'Feb', 'Mar'],
            datasets: [{
                label: 'Pendaftaran Baru',
                data: [5, 12, 8, 15, 20, 10], // Dummy
                borderColor: '#1e293b',
                backgroundColor: 'rgba(30, 41, 59, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: { scales: { y: { beginAtZero: true } } }
    });
</script>