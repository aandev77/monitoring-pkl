<?php
require_once '../database/config.php';

if (isset($_POST['edit_kegiatan'])) {
    $id_kegiatan = $_POST['id_kegiatan'];
    $tanggal = $_POST['tanggal'];
    $kegiatan = $_POST['kegiatan'];

    $query = "UPDATE tbl_kegiatan SET tgl = '$tanggal', kegiatan = '$kegiatan' WHERE id = '$id_kegiatan'";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data Kegiatan berhasil diperbarui.'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data kegiatan: " . mysqli_error($koneksi) . "'); window.location.href='index.php';</script>";
    }
}
?>
