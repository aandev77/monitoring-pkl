<?php
require_once '../database/config.php';
require_once '../asset_web/dist/fpdf/fpdf.php';

class PDF extends FPDF
{
    function Header()
    {
        $this->Image('../asset_gambar/logo_aplikasi.png', 20, 10, 20);
        $this->SetFont('Arial', '', 14);
        $this->Cell(80);
        $this->Cell(30, 10, "Lembaga Pendidikan Al-amanah Salem", 0, 1, "C");
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(80);
        $this->Cell(30, 6, "SMK ISLAM AL-AMANAH SALEM", 0, 1, 'C');
        $this->Cell(80);
        $this->SetFont('Arial', '', 8);
        $this->Cell(30, 6, 'JL.KERTASANA BENTAR, Ds. Bentar, Kec. Salem, Kab. Brebes, Prov. Jawa Tengah', 0, 1, 'C');
        $this->Cell(80);
        $this->Cell(30, 4, 'email: smkislamalamanahsalem@yahoo.id', 0, 1, 'C');
        $this->SetLineWidth(0.6);
        $this->Line(10, 40, 200, 40);
        $this->Ln(20);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();

$pdf->SetFont('Arial', 'B', 14);
$pdf->AddPage();
$pdf->Cell(0, 8, 'Laporan Pembimbing Lapangan', 0, 1, 'C');
$pdf->Ln(10);

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(10, 6, 'No', 1, 0, 'C');
$pdf->Cell(40, 6, 'NIPL', 1, 0, 'C');
$pdf->Cell(50, 6, 'Nama Pembimbing', 1, 0, 'C');
$pdf->Cell(50, 6, 'DUDI', 1, 0, 'C');
$pdf->Cell(40, 6, 'No HP', 1, 1, 'C');

$no = 1;
$query_dudi = mysqli_query($koneksi, "SELECT * FROM tbl_pembimbing_lapangan") or die(mysqli_error($koneksi));
if (mysqli_num_rows($query_dudi) > 0) {
    while ($data_dudi = mysqli_fetch_array($query_dudi)) {
        $nipl = $data_dudi['NIPL'];
        $nama = $data_dudi['nama'];
        $kode_dudi = $data_dudi['kode_dudi'];
        $no_hp = $data_dudi['no_hp'];

        $pgl_dudi = mysqli_query($koneksi, "SELECT nama FROM tbl_dudi WHERE id='$kode_dudi'") or die(mysqli_error($koneksi));
        $cek = mysqli_fetch_array($pgl_dudi);
        $nama_dudi = $cek['nama'];

        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(10, 6, $no++, 1, 0, 'C');
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(40, 6, $nipl, 1, 0,'L');
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(50, 6, $nama, 1, 0, 'L');
        $pdf->Cell(50, 6, $nama_dudi, 1, 0, 'L');
        $pdf->Cell(40, 6, $no_hp, 1, 1, 'L');
    }
} else {
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 6, 'Data tidak ditemukan.', 1, 1, 'C');
}

$pdf->Output();
?>
