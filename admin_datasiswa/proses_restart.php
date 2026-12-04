<?php
require_once '../database/config.php';
$halaman = 'admin_datasiswa';
?>
        <?php
        $NIS=@$_GET['NIS'];

            mysqli_query($koneksi, "TRUNCATE TABLE tbl_siswa")or die (mysqli_error($koneksi));
            mysqli_query($koneksi, "DELETE FROM tbl_pengguna WHERE peran='2'")or die (mysqli_error($koneksi));
            mysqli_query($koneksi, "TRUNCATE TABLE tbl_presensi ")or die (mysqli_error($koneksi));
            mysqli_query($koneksi, "TRUNCATE TABLE tbl_kegiatan ")or die (mysqli_error($koneksi));
            mysqli_query($koneksi, "TRUNCATE TABLE tbl_detail_penempatan ")or die (mysqli_error($koneksi));
            mysqli_query($koneksi, "TRUNCATE TABLE tbl_aduan ")or die (mysqli_error($koneksi));

            echo "<script>alert('Data siswa berhasil dihapus');</script>";
            echo "<script>window.location='../admin_datasiswa';</script>";
        ?>
