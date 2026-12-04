<?php
require_once '../database/config.php';

if (isset($_POST['edit_kunjungan'])) {
    $id = $_POST['id'];
    $tanggal = $_POST['tanggal'];
    $catatan = $_POST['catatan'];
    $bukti_foto = $_FILES['bukti_foto']['name'];

    if ($bukti_foto) {
        $target_dir = "foto/";
        $target_file = $target_dir . basename($bukti_foto);
        if (move_uploaded_file($_FILES['bukti_foto']['tmp_name'], $target_file)) {
            $query = "UPDATE tbl_kunjungan SET tgl = '$tanggal', bukti_foto = '$bukti_foto' , catatan = '$catatan' WHERE id = '$id'";
        } else {
            echo "Maaf, error saat mengupdate file.";
        }
    } else {
        $query = "UPDATE tbl_kunjungan SET tgl = '$tanggal' WHERE id = '$id'";
    }

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil di update.'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($koneksi) . "'); window.location.href='index.php';</script>";
    }
}
?>
