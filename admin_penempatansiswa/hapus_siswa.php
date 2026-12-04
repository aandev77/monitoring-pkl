<?php
require_once '../database/config.php';
$id= $_GET['id'];
$nis= $_GET['nis'];
mysqli_query($koneksi, "DELETE FROM tbl_detail_penempatan WHERE NIS='$nis' AND id_penempatan='$id'")or die (mysqli_error($koneksi));
       
        echo "<script>alert('Data siswa dengan NIS $nis berhasil dihapus')</script>";
        echo "<script>window.location='detail.php?id=$id'</script>";
        ?>
?>