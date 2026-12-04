<?php
require_once '../vendor/autoload.php'; 

require_once '../database/config.php';

$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();


header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="kunjungan_guru.xlsx"');
header('Cache-Control: max-age=0');


$sheet->setCellValue('A1', 'No')
      ->setCellValue('B1', 'Tanggal')
      ->setCellValue('C1', 'NIK')
      ->setCellValue('D1', 'Catatan')
      ->setCellValue('E1', 'Bukti Foto');

$sql = "SELECT id, tgl, nik, catatan, bukti_foto FROM tbl_kunjungan ORDER BY id DESC";
$query = $koneksi->query($sql);

$rowNumber = 2;
$no = 1;

while ($data = $query->fetch_assoc()) {
    $tgl = date('d F Y', strtotime($data['tgl']));

    $sheet->setCellValue('A' . $rowNumber, $no++)
          ->setCellValue('B' . $rowNumber, $tgl)
          ->setCellValue('C' . $rowNumber, $data['nik'])
          ->setCellValue('D' . $rowNumber, $data['catatan'])
          ->setCellValue('E' . $rowNumber, $data['bukti_foto']);

    $rowNumber++;
}

$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
$writer->save('php://output');
exit();
?>
