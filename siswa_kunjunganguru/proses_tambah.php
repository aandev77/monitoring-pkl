<?php
require_once '../database/config.php';

$uploadDir = '../uploads/';
$uploadFile = $uploadDir . basename($_FILES['bukti_foto']['name']);
move_uploaded_file($_FILES['bukti_foto']['tmp_name'], $uploadFile);

$tgl = $_POST['tgl'];
$kegiatan = $_POST['kegiatan'];
$catatan = $_POST['catatan'];
$bukti_foto = $_FILES['bukti_foto']['name'];
$nis = $_SESSION['user']['nis'];

$sql = "INSERT INTO tbl_kunjungan (tgl, kegiatan, catatan, bukti_foto, nis_siswa) 
        VALUES ('$tgl', '$kegiatan', '$catatan', '$bukti_foto', '$nis')";

if ($koneksi->query($sql)) {
    header('Location: index.php');
} else {
    echo "Error: " . $koneksi->error;
}
?>
