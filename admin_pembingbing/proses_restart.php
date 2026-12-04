<?php
require_once '../database/config.php';
?>
        <?php
        $NIPL=@$_GET['NIPL'];

          
            mysqli_query($koneksi, "TRUNCATE TABLE tbl_pembimbing_lapangan")or die (mysqli_error($koneksi));
            mysqli_query($koneksi, "DELETE FROM tbl_pengguna WHERE user='$NIPL'")or die (mysqli_error($koneksi));
        mysqli_query($koneksi, "TRUNCATE TABLE tbl_aduan ")or die (mysqli_error($koneksi));
                echo "<script>alert('Data pembimbing berhasil dihapus');</script>";
                echo "<script>window.location='index.php';</script>";
        ?>
 