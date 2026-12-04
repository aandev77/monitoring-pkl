<?php
require_once '../database/config.php';
?>

        <?php
        // Get the 'id' from the URL parameter
        // $id = $_GET['id'];
        $nama = $_GET['NIPL'];

        mysqli_query($koneksi, "DELETE FROM tbl_pembimbing_lapangan WHERE NIPL ='$nama'")or die (mysqli_error($koneksi));
        mysqli_query($koneksi, "DELETE FROM tbl_pengguna WHERE  user='$nama'")or die (mysqli_error($koneksi));
        mysqli_query($koneksi, "TRUNCATE TABLE tbl_aduan ")or die (mysqli_error($koneksi));

        echo "<script>alert('Data berhasil dihapus.')</script>";
        echo "<script>window.location='index.php'</script>";
        ?>
        