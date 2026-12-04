<?php
require_once '../database/config.php';

$uploadDir = '../uploads/';
$uploadFile = !empty($_FILES['bukti_foto']['name']) ? $uploadDir . basename($_FILES['bukti_foto']['name']) : $_POST['existing_foto'];
if (!empty($_FILES['bukti_foto']['name'])) {
    move_uploaded_file($_FILES['bukti_foto']['tmp_name'], $uploadFile);
}

$id = $_POST['id'];
$tgl = $_POST['tgl'];
$kegiatan = $_POST['kegiatan'];
$catatan = $_POST['catatan'];
$bukti_foto = basename($uploadFile);

$sql = "UPDATE tbl_kunjungan 
        SET tgl='$tgl', kegiatan='$kegiatan', catatan='$catatan', bukti_foto='$bukti_foto' 
        WHERE id='$id'";

if ($koneksi->query($sql)) {
    header('Location: index.php');
} else {
    echo "Error: " . $koneksi->error;
}
?>
