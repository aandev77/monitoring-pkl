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
    $this->Cell(30,6,'JL.KERTASANA BENTAR,Ds. Bentar, Kec. Salem, Kab. Brebes, Prov. Jawa Tengah',0,1,'C');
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
$pdf->Cell(30,8,'Laporan Penempatan Siswa',0,1,'C');
$pdf->Ln(5);

$id = @$_GET['id'];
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
    $query_pgl_penempatan = $koneksi->query($sql);

    while($data=mysqli_fetch_array($query_pgl_penempatan)){
        $dudi=$data['kode_dudi'];
        $querydudi = mysqli_query($koneksi, "SELECT nama FROM tbl_dudi WHERE id='$dudi'") or die (mysqli_error ($koneksi));
        $cek = mysqli_fetch_array($querydudi);
        $nama_dudi = $cek['nama'];
        $guru=$data['kode_guru'];
        $queryguru = mysqli_query($koneksi, "SELECT nama FROM tbl_guru_pembingbing WHERE NIK='$guru'") or die (mysqli_error ($koneksi));
        $chek = mysqli_fetch_array($queryguru);
        $nama_guru = $chek['nama'];
        $newmulai = date('d F Y',strtotime($data['mulai']));
        $newselesai = date('d F Y',strtotime($data['selesai']));
        $jumlah_siswa = $data['jumlah_siswa'];
    }

$pdf->SetFont('Arial','B',10);
$pdf->Cell(40,6,'Guru',0,0,'L');
$pdf->SetFont('Arial','',10);
$pdf->Cell(35,6,':'.$nama_guru,0,1,'L');
$pdf->SetFont('Arial','B',10);
$pdf->Cell(40,6,'Dudi',0,0,'L');
$pdf->SetFont('Arial','',10);
$pdf->Cell(35,6,':'.$nama_dudi,0,1,'L');
$pdf->SetFont('Arial','B',10);
$pdf->Cell(40,6,'Mulai',0,0,'L');
$pdf->SetFont('Arial','I',10);
$pdf->Cell(35,6,':'.$newmulai,0,1,'L');
$pdf->SetFont('Arial','B',10);
$pdf->Cell(40,6,'Selesai',0,0,'L');
$pdf->SetFont('Arial','I',10);
$pdf->Cell(35,6,':'.$newselesai,0,1,'L');
$pdf->SetFont('Arial','B',10);
$pdf->Cell(40,6,'Jumlah Siswa',0,0,'L');
$pdf->SetFont('Arial','',10);
$pdf->Cell(35,6,':'.$jumlah_siswa,0,1,'L');
$pdf->Ln(7);

$pdf->SetFont('Arial','B','10');
$pdf->Cell('10');
$pdf->Cell('30','6','NIS','1','0','C');
$pdf->Cell('100','6','Nama Siswa','1','1','C');

$no = 1;
$query_siswa = mysqli_query($koneksi, "SELECT * FROM tbl_detail_penempatan WHERE id_penempatan='$id'") or die(mysqli_error($koneksi));
$data_siswa = mysqli_num_rows($query_siswa);
if ($data_siswa > 0) {
    while ($cek_siswa = mysqli_fetch_array($query_siswa)) {
        $nis = $cek_siswa['NIS'];

        $ambil_siswa = mysqli_query($koneksi, "SELECT nama FROM tbl_siswa WHERE NIS='$nis'") or die(mysqli_error($koneksi));
        $data = mysqli_fetch_assoc($ambil_siswa);

        $nama = $data['nama'];
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell('10');
        $pdf->Cell(30, 8, $nis, 1, 0, 'C');
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(100, 8, $nama, 1, 1, 'C');
    }
}
$pdf->Ln();
$pdf->Output();
?>