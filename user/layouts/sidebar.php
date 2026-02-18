<?php
$page = basename($_SERVER['PHP_SELF']);
$activeClass = "bg-amber-500 text-white";
$inactiveClass = "text-gray-400 hover:bg-slate-800 hover:text-white transition-colors duration-200";
?>

<div x-show="sidebarOpen" @click="sidebarOpen = false" 
     x-transition:enter="transition-opacity ease-linear duration-300" 
     x-transition:enter-start="opacity-0" 
     x-transition:enter-end="opacity-100" 
     x-transition:leave="transition-opacity ease-linear duration-300" 
     x-transition:leave-start="opacity-100" 
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 z-20 bg-black opacity-50 lg:hidden"></div>

<aside :class="sidebarOpen ? 'translate-x-0 ease-out' : '-translate-x-full ease-in'" 
       class="fixed inset-y-0 left-0 z-30 w-64 overflow-y-auto transition duration-300 transform bg-slate-900 lg:translate-x-0 lg:static lg:inset-0 shadow-xl">
    
    <div class="flex items-center justify-center h-20 bg-slate-950 border-b border-slate-800">
        <div class="flex items-center gap-2 font-bold text-white tracking-wider">
            <i class='bx bxs-store-alt text-amber-500 text-2xl'></i>
            <span>MEMBER AREA</span>
        </div>
    </div>

    <nav class="mt-8 px-4 space-y-2">
        <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-widest mb-2">Menu Utama</p>
        
        <a href="index.php" class="flex items-center px-4 py-3 font-medium <?= $page == 'index.php' ? $activeClass : $inactiveClass ?>">
            <i class='bx bxs-dashboard text-xl mr-3'></i>
            Dashboard
        </a>

        <a href="profil.php" class="flex items-center px-4 py-3 font-medium <?= $page == 'profil.php' ? $activeClass : $inactiveClass ?>">
            <i class='bx bxs-user-detail text-xl mr-3'></i>
            Profil Usaha
        </a>

        <a href="produk.php" class="flex items-center px-4 py-3 font-medium <?= $page == 'produk.php' ? $activeClass : $inactiveClass ?>">
            <i class='bx bxs-package text-xl mr-3'></i>
            Produk Saya
        </a>

        <div class="pt-8 mt-8 border-t border-slate-800">
            <a href="../auth/logout.php" class="flex items-center px-4 py-3 font-medium text-red-400 hover:bg-red-500 hover:text-white transition-colors duration-200">
                <i class='bx bxs-log-out text-xl mr-3'></i>
                Keluar
            </a>
        </div>
    </nav>
</aside>