<?php
require_once '../database/config.php';
require_once '../asset_web/dist/fpdf/fpdf.php';

class PDF extends FPDF
{
    // Page header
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

$sql = "
    SELECT 
        p.id AS id, 
        p.kode_dudi,
        p.kode_guru, 
        p.mulai AS mulai, 
        p.selesai AS selesai, 
        COUNT(dp.nis) AS jumlah_siswa
    FROM 
        tbl_penempatan p
    LEFT JOIN 
        tbl_detail_penempatan dp ON p.id = dp.id_penempatan
    GROUP BY 
        p.id, p.kode_dudi, p.kode_guru, p.mulai, p.selesai
";
$query_pgl_penempatan = $koneksi->query($sql);

while ($data = mysqli_fetch_array($query_pgl_penempatan)) {
    $dudi = $data['kode_dudi'];
    $querydudi = mysqli_query($koneksi, "SELECT nama FROM tbl_dudi WHERE id='$dudi'") or die(mysqli_error($koneksi));
    $cek = mysqli_fetch_array($querydudi);
    $nama_dudi = $cek['nama'];

    $guru = $data['kode_guru'];
    $queryguru = mysqli_query($koneksi, "SELECT nama FROM tbl_guru_pembingbing WHERE NIK='$guru'") or die(mysqli_error($koneksi));
    $chek = mysqli_fetch_array($queryguru);
    $nama_guru = $chek['nama'];

    $newmulai = date('d F Y', strtotime($data['mulai']));
    $newselesai = date('d F Y', strtotime($data['selesai']));
    $jumlah_siswa = $data['jumlah_siswa'];

    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->Cell(0, 8, 'Laporan Penempatan Siswa', 0, 1, 'C');
    $pdf->Ln(10);

    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(40, 6, 'Guru', 0, 0, 'L');
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(35, 6, ': ' . $nama_guru, 0, 1, 'L');
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(40, 6, 'Dudi', 0, 0, 'L');
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(35, 6, ': ' . $nama_dudi, 0, 1, 'L');
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(40, 6, 'Mulai', 0, 0, 'L');
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->Cell(35, 6, ': ' . $newmulai, 0, 1, 'L');
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(40, 6, 'Selesai', 0, 0, 'L');
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->Cell(35, 6, ': ' . $newselesai, 0, 1, 'L');
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(40, 6, 'Jumlah Siswa', 0, 0, 'L');
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(35, 6, ': ' . $jumlah_siswa, 0, 1, 'L');
    $pdf->Ln(7);

    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(10, 6, 'No', 1, 0, 'C');
    $pdf->Cell(30, 6, 'NIS', 1, 0, 'C');
    $pdf->Cell(100, 6, 'Nama Siswa', 1, 1, 'C');

    $id_penempatan = $data['id'];
    $query_siswa = mysqli_query($koneksi, "SELECT * FROM tbl_detail_penempatan WHERE id_penempatan='$id_penempatan'") or die(mysqli_error($koneksi));
    $no = 1;

    while ($cek_siswa = mysqli_fetch_array($query_siswa)) {
        $nis = $cek_siswa['NIS'];

        $ambil_siswa = mysqli_query($koneksi, "SELECT nama FROM tbl_siswa WHERE NIS='$nis'") or die(mysqli_error($koneksi));
        $data_siswa = mysqli_fetch_assoc($ambil_siswa);

        $nama_siswa = $data_siswa['nama'];

        // Tambahkan data siswa ke tabel
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(10, 6, $no++, 1, 0, 'C');
        $pdf->Cell(30, 6, $nis, 1, 0, 'C');
        $pdf->Cell(100, 6, $nama_siswa, 1, 1, 'L');
    }
    $pdf->Ln(10);
}

$pdf->Output();
?>
