<?php
require_once '../vendor/autoload.php';

require_once '../database/config.php';

// Create a new spreadsheet
$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="penempatan_siswa.xlsx"');
header('Cache-Control: max-age=0');

$sheet->setCellValue('A1', 'No')
      ->setCellValue('B1', 'DUDI')
      ->setCellValue('C1', 'Guru')
      ->setCellValue('D1', 'Mulai')
      ->setCellValue('E1', 'Selesai')
      ->setCellValue('F1', 'Jumlah Siswa');

$sql = "SELECT 
            p.id AS id, 
            p.kode_dudi,
            p.kode_guru, 
            p.mulai AS mulai, 
            p.selesai AS selesai, 
            COALESCE(COUNT(dp.nis), 0) AS jumlah_siswa
        FROM 
            tbl_penempatan p
        LEFT JOIN 
            tbl_detail_penempatan dp ON p.id = dp.id_penempatan
        GROUP BY 
            p.id, p.kode_dudi, p.kode_guru, p.mulai, p.selesai";

$query = $koneksi->query($sql);

$rowNumber = 2;
$no = 1;

while ($data_penempatan = $query->fetch_assoc()) {
    $DUDI = $data_penempatan['kode_dudi'];
    $query_dudi = mysqli_query($koneksi, "SELECT nama FROM tbl_dudi WHERE id='$DUDI'");
    $dudi = mysqli_fetch_array($query_dudi)['nama'];

    $GURU = $data_penempatan['kode_guru'];
    $query_guru = mysqli_query($koneksi, "SELECT nama FROM tbl_guru_pembingbing WHERE NIK='$GURU'");
    $guru = mysqli_fetch_array($query_guru)['nama'];

    $tglmulai = date('d F Y', strtotime($data_penempatan['mulai']));
    $tglselesai = date('d F Y', strtotime($data_penempatan['selesai']));

    $sheet->setCellValue('A' . $rowNumber, $no++)
          ->setCellValue('B' . $rowNumber, $dudi)
          ->setCellValue('C' . $rowNumber, $guru)
          ->setCellValue('D' . $rowNumber, $tglmulai)
          ->setCellValue('E' . $rowNumber, $tglselesai)
          ->setCellValue('F' . $rowNumber, $data_penempatan['jumlah_siswa']);

    $rowNumber++;
}

// Write the .xlsx file to the output
$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
$writer->save('php://output');
exit();
?>
