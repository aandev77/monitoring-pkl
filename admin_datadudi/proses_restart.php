<?php
require_once '../database/config.php';
$halaman = 'admin_datadudi';
?>

        <?php
        $id=@$_GET['id'];

          
            mysqli_query($koneksi, "TRUNCATE TABLE tbl_dudi")or die (mysqli_error($koneksi));
            mysqli_query($koneksi, "DELETE FROM tbl_pengguna WHERE peran='3'")or die (mysqli_error($koneksi));
                
                echo "<script>alert('Data dudi berhasil dihapus');</script>";
                echo "<script>window.location='../admin_datadudi';</script>";
        ?>
 