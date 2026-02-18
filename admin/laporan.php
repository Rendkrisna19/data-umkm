<?php include 'layouts/header.php'; ?>
<?php include '../config/koneksi.php'; ?>

<div class="flex flex-col flex-1 overflow-hidden">
    
    <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200">
        <div class="flex items-center">
            <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none lg:hidden">
                <i class='bx bx-menu text-3xl'></i>
            </button>
            <h2 class="text-xl font-bold text-slate-800 ml-4 lg:ml-0">Cetak Laporan</h2>
        </div>
        <div class="flex items-center gap-3">
             <div class="text-sm font-bold text-slate-700"><?= $_SESSION['name']; ?></div>
             <div class="h-10 w-10 bg-slate-800 text-white flex items-center justify-center font-bold text-lg">
                <?= substr($_SESSION['name'], 0, 1); ?>
            </div>
        </div>
    </header>

    <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
        
        <div class="max-w-2xl mx-auto bg-white border border-gray-200 shadow-sm p-8 mt-10">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-slate-100 text-slate-800 rounded-full flex items-center justify-center mx-auto mb-4 text-3xl">
                    <i class='bx bxs-printer'></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-800">Export Laporan Data UMKM</h3>
                <p class="text-gray-500 text-sm mt-2">Pilih filter data yang ingin dicetak dalam format PDF atau Excel.</p>
            </div>

            <form id="formExport" method="GET" target="_blank">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    
                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Status Verifikasi</label>
                        <select name="status" class="w-full px-4 py-3 border border-gray-300 bg-gray-50 focus:outline-none focus:border-amber-500 transition">
                            <option value="">Semua Status</option>
                            <option value="verified">Terverifikasi (Verified)</option>
                            <option value="pending">Menunggu (Pending)</option>
                            <option value="rejected">Ditolak (Rejected)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 text-sm font-bold mb-2">Kategori Usaha</label>
                        <select name="category_id" class="w-full px-4 py-3 border border-gray-300 bg-gray-50 focus:outline-none focus:border-amber-500 transition">
                            <option value="">Semua Kategori</option>
                            <?php 
                            $cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
                            while($c = mysqli_fetch_assoc($cats)): 
                            ?>
                                <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                </div>

                <div class="flex flex-col md:flex-row gap-4">
                    <button type="submit" onclick="document.getElementById('formExport').action = 'export_pdf.php'" 
                            class="flex-1 flex items-center justify-center px-6 py-4 bg-red-600 text-white font-bold hover:bg-red-700 transition shadow-sm gap-2 border border-red-700">
                        <i class='bx bxs-file-pdf text-xl'></i> DOWNLOAD PDF
                    </button>

                    <button type="submit" onclick="document.getElementById('formExport').action = 'export_excel.php'" 
                            class="flex-1 flex items-center justify-center px-6 py-4 bg-green-600 text-white font-bold hover:bg-green-700 transition shadow-sm gap-2 border border-green-700">
                        <i class='bx bxs-spreadsheet text-xl'></i> DOWNLOAD EXCEL
                    </button>
                </div>
            </form>
        </div>

    </main>

    <?php include 'layouts/footer.php'; ?>
</div>