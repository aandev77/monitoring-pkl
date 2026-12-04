<?php
require_once '../database/config.php';
$halaman = 'datagurupembingbing';
?>

        <?php
        $nik=@$_GET['nik'];

            mysqli_query($koneksi, "TRUNCATE TABLE tbl_guru_pembingbing")or die (mysqli_error($koneksi));
            mysqli_query($koneksi, "DELETE FROM tbl_pengguna WHERE peran='1'")or die (mysqli_error($koneksi));
            mysqli_query($koneksi, "TRUNCATE TABLE tbl_kunjungan")or die (mysqli_error($koneksi));

            echo "<script>alert('Data guru berhasil dihapus');</script>";
            echo "<script>window.location='index.php';</script>";
        ?>

