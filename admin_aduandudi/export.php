<?php
require_once "../database/config.php";
require '../vendor/autoload.php'; 

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

ob_start();

$lk = "Data-Aduan-DUDI-" . date('Y-m-d');

// SQL to fetch aduan data along with student details
$sql = "
    SELECT tbl_aduan.*, tbl_siswa.NIS, tbl_siswa.nama 
    FROM tbl_aduan
    INNER JOIN tbl_siswa ON tbl_aduan.nis = tbl_siswa.NIS
";
$result = mysqli_query($koneksi, $sql);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Data Aduan DUDI');

// Set header cells
$sheet->setCellValue('A1', 'NO');
$sheet->setCellValue('B1', 'NIS');
$sheet->setCellValue('C1', 'Nama Siswa');
$sheet->setCellValue('D1', 'Tanggal');
$sheet->setCellValue('E1', 'Catatan');

// Apply style for headers
$styleArray = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK,
            'color' => ['rgb' => '808080'],
        ],
    ],
];
$sheet->getStyle('A1:E1')->applyFromArray($styleArray);
$sheet->getStyle('A1:E1')->getFont()->setBold(true);

// Set column widths
foreach (array('A', 'B', 'C', 'D', 'E') as $columnID) {
    $sheet->getColumnDimension($columnID)->setAutoSize(true);
}

$no = 1;
$rowNumber = 2;
while ($row = mysqli_fetch_assoc($result)) {
    $nis = $row['NIS'];
    $nama = $row['nama'];
    $tanggal = $row['tgl'];
    $catatan = $row['catatan'];

    // Write data to cells
    $sheet->setCellValue("A" . $rowNumber, $no);
    $sheet->setCellValue("B" . $rowNumber, $nis);
    $sheet->setCellValue("C" . $rowNumber, $nama);
    $sheet->setCellValue("D" . $rowNumber, date('d F Y', strtotime($tanggal)));
    $sheet->setCellValue("E" . $rowNumber, $catatan);
    
    $rowNumber++;
    $no++;
}

// Generate the Excel file
$filename = $lk . ".xlsx";
$writer = new Xlsx($spreadsheet);

ob_end_clean(); // Clean output buffer

// Set headers for file download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer->save('php://output');
exit();
?>
