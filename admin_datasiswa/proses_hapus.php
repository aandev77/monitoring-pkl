<?php
require_once '../database/config.php';
$halaman = 'admin_datasiswa';
?>
        <?php
        $NIS=@$_GET['NIS'];
        mysqli_query($koneksi, "DELETE FROM tbl_siswa WHERE NIS='$NIS'")or die (mysqli_error($koneksi));
        mysqli_query($koneksi, "DELETE FROM tbl_pengguna WHERE user='$NIS'")or die (mysqli_error($koneksi));
        mysqli_query($koneksi, "DELETE FROM tbl_presensi WHERE NIS=$NIS")or die (mysqli_error($koneksi));
            mysqli_query($koneksi, "DELETE FROM tbl_kegiatan WHERE nis=$NIS")or die (mysqli_error($koneksi));
            mysqli_query($koneksi, "DELETE FROM tbl_detail_penempatan WHERE NIS='$NIS'")or die (mysqli_error($koneksi));
            mysqli_query($koneksi, "DELETE FROM tbl_aduan WHERE nis=$NIS ")or die (mysqli_error($koneksi));
       
        echo "<script>'alert('Data siswa dengan NIS $NIS berhasil dihapus')'</script>";
        echo "<script>window.location='../admin_datasiswa'</script>";
        ?>
          