<?php
require_once '../database/config.php';
$halaman = 'admin_datadudi';
?>
        <?php
        $id=@$_GET['id'];
        $nama=@$_GET['nama'];
        mysqli_query($koneksi, "DELETE FROM tbl_dudi WHERE id='$id'")or die (mysqli_error($koneksi));
        mysqli_query($koneksi, "DELETE FROM tbl_penempatan WHERE kode_dudi='$id'")or die (mysqli_error($koneksi));
        mysqli_query($koneksi, "DELETE FROM tbl_aduan WHERE kode_dudi='$id'")or die (mysqli_error($koneksi));

       
        echo "<script>'alert('Data dudi berhasil dihapus')'</script>";
        echo "<script>window.location='../admin_datadudi'</script>";
        ?>
      
