<?php
require_once "../database/config.php";
require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

ob_start();

$lk = "Data-Guru-Pembimbing-" . date('Y-m-d');

// SQL to fetch guru pembimbing data
$sql = "
    SELECT * 
    FROM tbl_guru_pembingbing
";
$result = mysqli_query($koneksi, $sql);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Data Guru Pembimbing');

// Set header cells
$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'NIK');
$sheet->setCellValue('C1', 'Nama');
$sheet->setCellValue('D1', 'Alamat');
$sheet->setCellValue('E1', 'No HP');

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
    $nik = $row['NIK'];
    $nama = $row['nama'];
    $alamat = $row['alamat'];
    $no_hp = $row['no_hp'];

    // Write data to cells
    $sheet->setCellValue("A" . $rowNumber, $no);
    $sheet->setCellValue("B" . $rowNumber, $nik);
    $sheet->setCellValue("C" . $rowNumber, $nama);
    $sheet->setCellValue("D" . $rowNumber, $alamat);
    $sheet->setCellValue("E" . $rowNumber, $no_hp);
    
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
