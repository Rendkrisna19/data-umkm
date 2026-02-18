<?php include './config/koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi UMKM Desa Buket Panjou</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        primary: '#1e293b',   /* Slate 800 */
                        accent: '#f59e0b',    /* Amber 500 */
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Memastikan tidak ada radius/rounded sama sekali sesuai request */
        * {
            border-radius: 0 !important; 
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <nav class="bg-white border-b border-gray-200 fixed w-full z-10 top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <div class="w-10 h-10 bg-primary flex items-center justify-center text-white font-bold text-xl">
                        B
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-primary tracking-tight">UMKM BUKET PANJOU</h1>
                        <p class="text-xs text-gray-500 tracking-widest uppercase">Sistem Pendataan Digital</p>
                    </div>
                </div>
                
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="#home" class="text-gray-600 hover:text-accent font-medium transition duration-300">Beranda</a>
                    <a href="#tentang" class="text-gray-600 hover:text-accent font-medium transition duration-300">Tentang</a>
                    <a href="#kategori" class="text-gray-600 hover:text-accent font-medium transition duration-300">Kategori</a>
                    <a href="./auth/login.php" class="bg-primary hover:bg-gray-900 text-white px-6 py-2.5 font-semibold transition duration-300 shadow-lg">
                        LOGIN / DAFTAR
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <section id="home" class="relative bg-primary h-screen flex items-center justify-center pt-20 overflow-hidden">
        <div class="absolute inset-0 opacity-20 bg-[url('https://images.unsplash.com/photo-1472851294608-415170d4dad4?q=80&w=2070&auto=format&fit=crop')] bg-cover bg-center"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center z-10">
            <span class="inline-block py-1 px-3 border border-accent text-accent text-sm font-bold tracking-widest mb-4 uppercase bg-primary/50 backdrop-blur-sm">
                Desa Buket Panjou, Aceh Timur
            </span>
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight">
                Bangkitkan Ekonomi Lokal <br> Melalui <span class="text-accent">Digitalisasi UMKM</span>
            </h1>
            <p class="text-gray-300 text-lg md:text-xl mb-10 max-w-3xl mx-auto font-light">
                Platform terintegrasi untuk pendataan, pemantauan, dan promosi usaha mikro di Desa Buket Panjou demi masa depan ekonomi yang lebih baik.
            </p>
            <div class="flex flex-col md:flex-row gap-4 justify-center">
                <a href="register.php" class="bg-accent text-white px-8 py-4 font-bold text-lg hover:bg-amber-600 transition duration-300 shadow-xl border border-accent">
                    DAFTARKAN USAHA
                </a>
                <a href="#tentang" class="bg-transparent border border-white text-white px-8 py-4 font-bold text-lg hover:bg-white hover:text-primary transition duration-300">
                    PELAJARI SISTEM
                </a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-0 border border-gray-200">
                <div class="p-10 border-b md:border-b-0 md:border-r border-gray-200 hover:bg-gray-50 transition duration-300 group">
                    <div class="w-14 h-14 bg-primary text-white flex items-center justify-center text-2xl mb-6 group-hover:bg-accent transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-2">Pendataan Terpusat</h3>
                    <p class="text-gray-600 leading-relaxed">Database UMKM yang terintegrasi memudahkan pemerintah desa dalam pemantauan dan evaluasi.</p>
                </div>
                <div class="p-10 border-b md:border-b-0 md:border-r border-gray-200 hover:bg-gray-50 transition duration-300 group">
                    <div class="w-14 h-14 bg-primary text-white flex items-center justify-center text-2xl mb-6 group-hover:bg-accent transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-2">Monitoring Ekonomi</h3>
                    <p class="text-gray-600 leading-relaxed">Melihat perkembangan sektor usaha lokal untuk pengambilan keputusan yang tepat sasaran.</p>
                </div>
                <div class="p-10 hover:bg-gray-50 transition duration-300 group">
                    <div class="w-14 h-14 bg-primary text-white flex items-center justify-center text-2xl mb-6 group-hover:bg-accent transition duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-primary mb-2">Promosi Digital</h3>
                    <p class="text-gray-600 leading-relaxed">Membuka akses informasi produk lokal agar lebih dikenal oleh masyarakat luas.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="kategori" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-primary mb-4">Kategori Usaha</h2>
                <div class="w-24 h-1 bg-accent mx-auto"></div>
                <p class="mt-4 text-gray-600">Berbagai sektor usaha yang berkembang di Desa Buket Panjou</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <?php
                $query = "SELECT * FROM categories";
                $result = mysqli_query($conn, $query);
                while($row = mysqli_fetch_assoc($result)) {
                ?>
                <a href="#" class="group block bg-white border border-gray-200 p-6 text-center hover:border-accent hover:bg-primary hover:text-white transition duration-300">
                    <div class="text-3xl mb-3 text-accent group-hover:text-white">
                        #
                    </div>
                    <h4 class="font-bold text-sm uppercase tracking-wider"><?= $row['name'] ?></h4>
                </a>
                <?php } ?>
            </div>
        </div>
    </section>

    <section class="py-20 bg-primary text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between">
            <div class="mb-8 md:mb-0">
                <h2 class="text-3xl font-bold mb-2">Warga Desa Buket Panjou?</h2>
                <p class="text-gray-400">Daftarkan usaha Anda sekarang agar tercatat dalam database desa.</p>
            </div>
            <div>
                <a href="login.php" class="inline-block bg-accent hover:bg-amber-600 text-white font-bold py-4 px-10 border border-accent transition duration-300">
                    MASUK KE SISTEM
                </a>
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 text-white py-12 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
                        <span class="w-2 h-8 bg-accent block"></span>
                        UMKM BUKET PANJOU
                    </h3>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        Sistem Informasi Pendataan UMKM Desa Buket Panjou, Kecamatan Nurussalam, Kabupaten Aceh Timur.
                    </p>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Navigasi</h4>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-accent transition">Beranda</a></li>
                        <li><a href="#" class="hover:text-accent transition">Profil Desa</a></li>
                        <li><a href="#" class="hover:text-accent transition">Data UMKM</a></li>
                        <li><a href="#" class="hover:text-accent transition">Login Admin</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Hubungi Kami</h4>
                    <p class="text-gray-400 text-sm mb-2">Kantor Kepala Desa Buket Panjou</p>
                    <p class="text-gray-400 text-sm">Kec. Nurussalam, Kab. Aceh Timur</p>
                    <p class="text-gray-400 text-sm mt-4">Email: admin@buketpanjou.desa.id</p>
                </div>
            </div>
            <div class="mt-12 pt-8 border-t border-gray-800 text-center text-sm text-gray-500">
                &copy; 2024 Pemerintah Desa Buket Panjou. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>