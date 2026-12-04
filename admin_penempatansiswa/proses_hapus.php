<?php
require_once '../database/config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($koneksi, "DELETE FROM tbl_penempatan WHERE id ='$id'") or die(mysqli_error($koneksi));

    echo "<script>alert('Data berhasil dihapus.')</script>";
    echo "<script>window.location='index.php'</script>";
} else {
    echo "<script>alert('ID tidak ditemukan.')</script>";
    echo "<script>window.location='index.php'</script>";
}
?>
