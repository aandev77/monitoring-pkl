<?php
require_once "../database/config.php";
require '../vendor/autoload.php'; 

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

ob_start();

$lk = "Data-Presensi-" . date('Y-m-d');

// SQL to fetch attendance data joined with student data
$sql = "
    SELECT tbl_presensi.*, tbl_siswa.NIS, tbl_siswa.nama 
    FROM tbl_presensi
    INNER JOIN tbl_siswa ON tbl_presensi.NIS = tbl_siswa.NIS
";
$result = mysqli_query($koneksi, $sql);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Data Presensi');

// Set header cells
$sheet->setCellValue('A1', 'NO');
$sheet->setCellValue('B1', 'SISWA');
$sheet->setCellValue('C1', 'TANGGAL');
$sheet->setCellValue('D1', 'BUKTI FOTO');

// Apply style for headers
$styleArray = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK,
            'color' => ['rgb' => '808080'],
        ],
    ],
];
$sheet->getStyle('A1:D1')->applyFromArray($styleArray);
$sheet->getStyle('A1:D1')->getFont()->setBold(true);

// Set column widths
foreach (array('A', 'B', 'C', 'D') as $columnID) {
    $sheet->getColumnDimension($columnID)->setAutoSize(true);
}

$no = 1;
$rowNumber = 2;
while ($row = mysqli_fetch_assoc($result)) {
    $nis = $row['NIS'];
    $nama = $row['nama'];
    $tanggal = $row['tgl'];
    $gambar = $row['bukti_foto'];

    // Write data to cells
    $sheet->setCellValue("A" . $rowNumber, $no);
    $sheet->setCellValue("B" . $rowNumber, "$nis - $nama");
    $sheet->setCellValue("C" . $rowNumber, date('d F Y', strtotime($tanggal)));
    $sheet->setCellValue("D" . $rowNumber, $gambar); // Assuming you want to store the image filename or link
    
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
