<?php
require '../vendor/autoload.php'; // Load Composer
include '../config/koneksi.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

// 1. Ambil Data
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

// 2. Buat Spreadsheet Baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set Judul Laporan di Excel
$sheet->setCellValue('A1', 'LAPORAN DATA UMKM DESA BUKET PANJOU');
$sheet->mergeCells('A1:G1'); // Gabung sel judul
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
$sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// 3. Header Tabel
$headers = ['No', 'Nama Usaha', 'Pemilik', 'Kategori', 'No. HP', 'Alamat', 'Status', 'Tanggal Daftar'];
$rowIndex = 3;
$col = 'A';

foreach ($headers as $header) {
    $sheet->setCellValue($col . $rowIndex, $header);
    // Styling Header (Warna Abu, Bold, Tengah)
    $sheet->getStyle($col . $rowIndex)->applyFromArray([
        'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1e293b']], // Slate 800
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
    ]);
    $col++;
}

// 4. Isi Data
$rowIndex = 4;
$no = 1;
if(mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $sheet->setCellValue('A' . $rowIndex, $no++);
        $sheet->setCellValue('B' . $rowIndex, $row['name']);
        $sheet->setCellValue('C' . $rowIndex, $row['owner_name']);
        $sheet->setCellValue('D' . $rowIndex, $row['category_name']);
        $sheet->setCellValue('E' . $rowIndex, $row['phone']); // Pakai string agar 08xx tidak hilang
        $sheet->setCellValueExplicit('E' . $rowIndex, $row['phone'], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
        $sheet->setCellValue('F' . $rowIndex, $row['address']);
        $sheet->setCellValue('G' . $rowIndex, strtoupper($row['status']));
        $sheet->setCellValue('H' . $rowIndex, date('d-m-Y', strtotime($row['created_at'])));
        
        // Border setiap baris
        $sheet->getStyle('A'.$rowIndex.':H'.$rowIndex)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        
        $rowIndex++;
    }
}

// 5. Auto Size Kolom (Biar rapi)
foreach (range('A', 'H') as $columnID) {
    $sheet->getColumnDimension($columnID)->setAutoSize(true);
}

// 6. Output Download File
$filename = "Laporan_UMKM_" . date('Ymd_His') . ".xlsx";

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>