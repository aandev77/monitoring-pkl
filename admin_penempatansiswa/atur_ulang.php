<?php
require_once '../database/config.php';
$id= $_GET['id'];
mysqli_query($koneksi, "DELETE FROM tbl_detail_penempatan WHERE id_penempatan='$id'")or die (mysqli_error($koneksi));
       
        echo "<script>alert('Data berhasil diatur ulang')</script>";
        echo "<script>window.location='detail.php?id=$id'</script>";
        ?>
?>