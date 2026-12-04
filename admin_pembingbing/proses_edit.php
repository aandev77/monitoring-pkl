<?php
require_once '../database/config.php';

if (isset($_POST['edit_dudi'])) {
    // Ambil data dari form
    $id = mysqli_real_escape_string($koneksi, $_POST['id']);
    $nipl = mysqli_real_escape_string($koneksi, $_POST['nipl']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $dudi = mysqli_real_escape_string($koneksi, $_POST['dudi']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    
    // Query untuk update data
    $query = "UPDATE tbl_pembimbing_lapangan SET 
              NIPL = '$nipl',
              nama = '$nama',
              kode_dudi = '$dudi',
              no_hp = '$no_hp'
              WHERE id = '$id'";
    
    if (mysqli_query($koneksi, $query)) {
        // Jika berhasil, redirect ke halaman index
        echo "<script>alert('Data berhasil diperbarui.'); window.location = 'index.php';</script>";
    } else {
        // Jika gagal
        echo "<script>alert('Gagal memperbarui data.'); window.location = 'index.php';</script>";
    }
}
?>
