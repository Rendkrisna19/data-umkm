<?php
require '../vendor/autoload.php'; // Load Composer
include '../config/koneksi.php'; 

use Dompdf\Dompdf;
use Dompdf\Options;

// 1. Ambil Filter Data
$status = isset($_GET['status']) ? $_GET['status'] : '';
$category_id = isset($_GET['category_id']) ? $_GET['category_id'] : '';

$query = "SELECT umkm.*, categories.name as category_name 
          FROM umkm 
          LEFT JOIN categories ON umkm.category_id = categories.id 
          WHERE 1=1";

if($status != '') {
    $query .= " AND umkm.status = '$status'";
}
if($category_id != '') {
    $query .= " AND umkm.category_id = '$category_id'";
}
$query .= " ORDER BY umkm.name ASC";
$result = mysqli_query($conn, $query);

// 2. Siapkan HTML Content (Desain Laporan)
// Dompdf lebih suka CSS internal/inline daripada external framework
$html = '
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data UMKM</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat h2 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .kop-surat p { margin: 2px 0; font-size: 12px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #333; }
        th { background-color: #f2f2f2; padding: 8px; text-align: center; font-weight: bold; }
        td { padding: 6px; vertical-align: top; }
        
        .badge { padding: 2px 5px; font-size: 10px; font-weight: bold; border-radius: 3px; color: #fff; }
        .bg-green { background-color: #10b981; color: black; } /* Verified */
        .bg-yellow { background-color: #f59e0b; color: black; } /* Pending */
        .bg-red { background-color: #ef4444; color: white; } /* Rejected */
        
        .footer { margin-top: 30px; text-align: right; font-size: 12px; }
    </style>
</head>
<body>

    <div class="kop-surat">
        <h2>Pemerintah Kabupaten Aceh Timur</h2>
        <h2>Pemerintah Desa Buket Panjou</h2>
        <p>Alamat: Jl. Lintas Medan - Banda Aceh, Kec. Nurussalam, Kab. Aceh Timur</p>
    </div>

    <h3 style="text-align: center; margin-bottom: 5px;">LAPORAN DATA UMKM</h3>
    <p style="text-align: center; font-size: 10px; margin-bottom: 15px;">Dicetak pada: '.date('d F Y').'</p>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Nama Usaha</th>
                <th width="20%">Pemilik</th>
                <th width="15%">Kategori</th>
                <th width="15%">No. HP</th>
                <th width="15%">Alamat</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>';

$no = 1;
if(mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        // Status Text
        $statusLabel = strtoupper($row['status']);
        $statusClass = '';
        if($row['status'] == 'verified') $statusClass = 'bg-green';
        elseif($row['status'] == 'pending') $statusClass = 'bg-yellow';
        else $statusClass = 'bg-red';

        $html .= '
            <tr>
                <td style="text-align:center;">'.$no++.'</td>
                <td><strong>'.htmlspecialchars($row['name']).'</strong></td>
                <td>'.htmlspecialchars($row['owner_name']).'</td>
                <td style="text-align:center;">'.htmlspecialchars($row['category_name']).'</td>
                <td>'.$row['phone'].'</td>
                <td>'.htmlspecialchars($row['address']).'</td>
                <td style="text-align:center;">
                    <span class="badge '.$statusClass.'">'.$statusLabel.'</span>
                </td>
            </tr>';
    }
} else {
    $html .= '<tr><td colspan="7" style="text-align:center; padding: 20px;">Tidak ada data ditemukan.</td></tr>';
}

$html .= '
        </tbody>
    </table>

    <div class="footer">
        <p>Buket Panjou, '.date('d F Y').'</p>
        <p style="margin-bottom: 50px;">Mengetahui, <br>Kepala Desa / Admin</p>
        <p><strong>('.$_SESSION['name'].')</strong></p>
    </div>

</body>
</html>';

// 3. Konfigurasi Dompdf
$options = new Options();
$options->set('isRemoteEnabled', true); // Agar bisa load gambar jika ada URL
$dompdf = new Dompdf($options);

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape'); // Landscape agar tabel muat
$dompdf->render();

// 4. Output PDF (Stream download)
$dompdf->stream("Laporan_UMKM_".date('Ymd_His').".pdf", array("Attachment" => true));
?>