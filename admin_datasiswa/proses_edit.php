<?php
require_once '../database/config.php';

if (isset($_POST['edit_siswa'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $no_hp = $_POST['no_hp'];
    $jurusan = $_POST['jurusan'];
    $kelamin = $_POST['kelamin'];

    // Update the student's data in the database
    $query = "UPDATE tbl_siswa SET nama = '$nama', no_hp = '$no_hp', kode_jurusan = '$jurusan', kelamin = '$kelamin' WHERE NIS = '$nis'";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data Siswa berhasil diperbarui.'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data siswa: " . mysqli_error($koneksi) . "'); window.location.href='index.php';</script>";
    }
}
?>
