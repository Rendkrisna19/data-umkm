<?php
// Logika untuk menentukan menu aktif
$page = basename($_SERVER['PHP_SELF']);
$activeClass = "bg-amber-500 text-white";
$inactiveClass = "text-gray-400 hover:bg-slate-800 hover:text-white transition-colors duration-200";
?>

<div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-20 bg-black opacity-50 transition-opacity lg:hidden"></div>

<aside :class="sidebarOpen ? 'translate-x-0 ease-out' : '-translate-x-full ease-in'" 
       class="fixed inset-y-0 left-0 z-30 w-64 overflow-y-auto transition duration-300 transform bg-slate-900 lg:translate-x-0 lg:static lg:inset-0">
    
    <div class="flex items-center justify-center h-20 bg-slate-950 border-b border-slate-800">
        <div class="flex items-center gap-2 font-bold text-xl text-white tracking-wider">
            <i class='bx bxs-dashboard text-amber-500 text-2xl'></i>
            <span>PANJOU ADMIN</span>
        </div>
    </div>

    <nav class="mt-5 px-4 space-y-2">
        <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">Main Menu</p>
        
        <a href="index.php" class="flex items-center px-4 py-3 font-medium <?= $page == 'index.php' ? $activeClass : $inactiveClass ?>">
            <i class='bx bxs-home text-xl mr-3'></i>
            Dashboard
        </a>

        <a href="verifikasi.php" class="flex items-center px-4 py-3 font-medium <?= $page == 'verifikasi.php' ? $activeClass : $inactiveClass ?>">
            <i class='bx bxs-check-shield text-xl mr-3'></i>
            Verifikasi UMKM
            <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5">3</span>
        </a>

        <a href="umkm.php" class="flex items-center px-4 py-3 font-medium <?= $page == 'umkm.php' ? $activeClass : $inactiveClass ?>">
            <i class='bx bxs-store text-xl mr-3'></i>
            Data UMKM
        </a>
        <a href="pemilik.php" class="flex items-center px-4 py-3 font-medium <?= $page == 'pemilik.php' ? $activeClass : $inactiveClass ?>">
            <i class='bx bxs-user-badge text-xl mr-3'></i>
            Data Pemilik
        </a>

        <a href="produk.php" class="flex items-center px-4 py-3 font-medium <?= $page == 'produk.php' ? $activeClass : $inactiveClass ?>">
            <i class='bx bxs-package text-xl mr-3'></i>
            Data Produk
        </a>

        <a href="kategori.php" class="flex items-center px-4 py-3 font-medium <?= $page == 'kategori.php' ? $activeClass : $inactiveClass ?>">
            <i class='bx bxs-category text-xl mr-3'></i>
            Data Kategori
        </a>

        <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-widest mt-8 mb-2">Laporan</p>

        <a href="laporan.php" class="flex items-center px-4 py-3 font-medium <?= $page == 'laporan.php' ? $activeClass : $inactiveClass ?>">
            <i class='bx bxs-file-pdf text-xl mr-3'></i>
            Cetak Laporan
        </a>

        <div class="pt-8 mt-8 border-t border-slate-800">
            <a href="../auth/logout.php" class="flex items-center px-4 py-3 font-medium text-red-400 hover:bg-red-500 hover:text-white transition-colors duration-200">
                <i class='bx bxs-log-out text-xl mr-3'></i>
                Logout
            </a>
        </div>
    </nav>
</aside>