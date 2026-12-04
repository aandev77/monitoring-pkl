<?php 
require_once '../database/config.php';
require_once '../asset_web/dist/fpdf/fpdf.php';

class PDF extends FPDF
{
// Page header
function Header()
{
    // Logo
    $this->Image('../asset_gambar/logo_aplikasi.png',20,10,20);
    // Arial bold 15
    $this->SetFont('Arial','',14);
    // Move to the right
    $this->Cell(80);
    // Title
    $this->Cell(30,10,"Lembaga Pendidikan Al-amanah Salem",0,1,"C");
    $this->SetFont('Arial','B',16);
    $this->Cell(80);
    $this->Cell(30,6,"SMK ISLAM AL-AMANAH SALEM",0,1,'C');
    $this->Cell(80);
    $this->SetFont('Arial','',8);
    $this->Cell(30,6,'JL.RAYA BENTAR, Bentar, Kec. Salem, Kab. Brebes Prov. Jawa Tengah',0,1,'C');
    $this->Cell(80);
    $this->Cell(30,4,'email: smkislamalamanahsalem@yahoo.id',0,1,'C');
    //line
    $this->SetLineWidth(0.6);
    $this->Line(10,40,200,40);
    // Line break
    $this->Ln(20);
}

function Footer()
{
    // Position at 1.5 cm from bottom
    $this->SetY(-15);
    // Arial italic 8
    $this->SetFont('Arial','I',8);
    // Page number
    $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
}
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Cell(80);
$pdf->SetFont('Arial','B',14);
$pdf->Cell(30,8,'Laporan Absensi Siswa',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','B','10');
$pdf->Cell('10','6','No','1','0','C');
$pdf->Cell('30','6','NIK','1','0','C');
$pdf->Cell('60','6','Nama Guru','1','0','C');
$pdf->Cell('40','6','Tanggal','1','0','C');
$pdf->Cell('50','6','Catatan','1','1','C');

$no=1;
$sql = "SELECT * FROM tbl_kunjungan ORDER BY tgl DESC";
                  $query = $koneksi->query($sql);

                  if ($query->num_rows > 0) {
                    $no = 1;
                    while ($data = $query->fetch_assoc()) {
                      $tgl = date('d F Y', strtotime($data['tgl']));
                      $nik= $data['nik'];
                      $catatan=$data['catatan'];
                      $qr_guru = mysqli_query($koneksi, "SELECT * FROM tbl_guru_pembingbing WHERE NIK=$nik")or die (mysqli_error($koneksi));
                      $data1=mysqli_fetch_array($qr_guru);
                      $nama=$data1['nama'];

                                $pdf->Cell(10,6,$no++,1,0,'C');
                                $pdf->Cell(30,6,$nik,1,0,'C');
                                $pdf->Cell(60,6,$nama,1,0,'C');
                                $pdf->Cell(40,6,date('d F Y', strtotime($tgl)),1,0,'C');
                                $pdf->Cell(50,6,$catatan,1,1,'C');
                }
            }

$pdf->Ln();
$pdf->Output();
?>