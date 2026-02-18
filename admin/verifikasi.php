<?php include 'layouts/header.php'; ?>

<div class="flex flex-col flex-1 overflow-hidden">
    
    <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200">
        <div class="flex items-center">
            <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none lg:hidden">
                <i class='bx bx-menu text-3xl'></i>
            </button>
            <h2 class="text-xl font-bold text-slate-800 ml-4 lg:ml-0">Verifikasi UMKM</h2>
        </div>
        <div class="flex items-center gap-3">
             <div class="text-sm font-bold text-slate-700"><?= $_SESSION['name']; ?></div>
             <div class="h-10 w-10 bg-slate-800 text-white flex items-center justify-center font-bold text-lg">
                <?= substr($_SESSION['name'], 0, 1); ?>
            </div>
        </div>
    </header>

    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
        
        <div class="bg-white border border-gray-200 shadow-sm mb-6">
            <div class="p-4 border-b border-gray-200 flex flex-col md:flex-row justify-between items-center gap-4">
                
                <div class="flex flex-col md:flex-row gap-4 w-full md:w-auto">
                    <div class="relative w-full md:w-64">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                            <i class='bx bx-search text-gray-400 text-xl'></i>
                        </span>
                        <input type="text" id="keyword" class="w-full pl-10 pr-4 py-2 border border-gray-300 focus:outline-none focus:border-amber-500 text-sm bg-gray-50 placeholder-gray-400 transition" placeholder="Cari nama UMKM / Pemilik...">
                    </div>

                    <select id="status" class="w-full md:w-40 py-2 px-3 border border-gray-300 bg-gray-50 focus:outline-none focus:border-amber-500 text-sm">
                        <option value="">Semua Status</option>
                        <option value="pending" selected>Menunggu</option>
                        <option value="verified">Terverifikasi</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-500 uppercase font-bold">Show</span>
                    <select id="limit" class="py-2 px-2 border border-gray-300 bg-gray-50 focus:outline-none focus:border-amber-500 text-sm">
                        <option value="5">5</option>
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-800 text-white uppercase text-xs leading-normal">
                            <th class="py-3 px-6 text-left">UMKM & Pemilik</th>
                            <th class="py-3 px-6 text-left">Kategori</th>
                            <th class="py-3 px-6 text-left">Tgl Daftar</th>
                            <th class="py-3 px-6 text-center">Status</th>
                            <th class="py-3 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="table-body" class="text-gray-600 text-sm font-light">
                        <tr>
                            <td colspan="5" class="text-center py-8">
                                <i class='bx bx-loader-alt bx-spin text-4xl text-amber-500'></i>
                                <p class="text-gray-400 mt-2">Memuat data...</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-gray-200 flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="text-sm text-gray-500">
                    Halaman <span id="current_page_text" class="font-bold text-slate-800">1</span>
                </div>
                <div class="flex gap-1">
                    <button onclick="changePage('prev')" id="btn_prev" class="px-4 py-2 bg-gray-100 border border-gray-300 text-gray-600 hover:bg-slate-800 hover:text-white hover:border-slate-800 transition disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class='bx bx-chevron-left'></i> Prev
                    </button>
                    <button onclick="changePage('next')" id="btn_next" class="px-4 py-2 bg-gray-100 border border-gray-300 text-gray-600 hover:bg-slate-800 hover:text-white hover:border-slate-800 transition disabled:opacity-50 disabled:cursor-not-allowed">
                        Next <i class='bx bx-chevron-right'></i>
                    </button>
                </div>
            </div>

        </div>
    </main>

    <?php include 'layouts/footer.php'; ?>
</div>

<script>
    let currentPage = 1;
    let totalPages = 1;

    // Fungsi Utama Load Data
    function loadData() {
        let keyword = document.getElementById('keyword').value;
        let status = document.getElementById('status').value;
        let limit = document.getElementById('limit').value;

        let url = `ajax/load_umkm.php?keyword=${keyword}&status=${status}&limit=${limit}&page=${currentPage}`;

        // Efek loading simpel
        // document.getElementById('table-body').innerHTML = '<tr><td colspan="5" class="text-center py-4">Loading...</td></tr>';

        fetch(url)
            .then(response => response.text())
            .then(data => {
                // Masukkan hasil HTML ke tbody
                document.getElementById('table-body').innerHTML = data;
                
                // Ambil total pages dari hidden input yang dikirim backend
                let totalPagesInput = document.getElementById('total_pages_server');
                if(totalPagesInput) {
                    totalPages = parseInt(totalPagesInput.value);
                } else {
                    totalPages = 1;
                }

                updatePaginationUI();
            })
            .catch(error => console.error('Error:', error));
    }

    // Update Tampilan Tombol Pagination
    function updatePaginationUI() {
        document.getElementById('current_page_text').innerText = currentPage;
        
        let btnPrev = document.getElementById('btn_prev');
        let btnNext = document.getElementById('btn_next');

        if (currentPage <= 1) btnPrev.disabled = true;
        else btnPrev.disabled = false;

        if (currentPage >= totalPages) btnNext.disabled = true;
        else btnNext.disabled = false;
    }

    // Navigasi Halaman
    function changePage(direction) {
        if (direction === 'prev' && currentPage > 1) {
            currentPage--;
            loadData();
        } else if (direction === 'next' && currentPage < totalPages) {
            currentPage++;
            loadData();
        }
    }

    // Event Listener (Otomatis load saat ketik/ganti dropdown)
    document.getElementById('keyword').addEventListener('keyup', function(){
        currentPage = 1; // Reset ke hal 1 jika cari baru
        loadData();
    });
    
    document.getElementById('status').addEventListener('change', function(){
        currentPage = 1;
        loadData();
    });

    document.getElementById('limit').addEventListener('change', function(){
        currentPage = 1;
        loadData();
    });

    // Load Pertama kali
    loadData();
</script>