<?php
require_once '../database/config.php';
$halaman = 'datagurupembingbing';
?>
        <?php
        $NIK=@$_GET['NIK'];
        mysqli_query($koneksi, "DELETE FROM tbl_guru_pembingbing WHERE NIK='$NIK'")or die (mysqli_error($koneksi));
        mysqli_query($koneksi, "DELETE FROM tbl_pengguna WHERE user='$NIK'")or die (mysqli_error($koneksi));
        mysqli_query($koneksi, "DELETE FROM tbl_kunjungan WHERE nik='$NIK'")or die (mysqli_error($koneksi));
        mysqli_query($koneksi, "DELETE FROM tbl_penempatan WHERE kode_guru='$NIK'")or die (mysqli_error($koneksi));
        
        echo "<script>'alert('Data guru dengan NIK $NIK berhasil dihapus')'</script>";
        echo "<script>window.location='index.php'</script>";
        ?>
