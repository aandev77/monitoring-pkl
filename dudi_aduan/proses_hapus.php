<?php
require_once '../database/config.php';
?>
        <?php
        $id=@$_GET['id'];
        mysqli_query($koneksi, "DELETE FROM tbl_aduan WHERE id='$id'")or die (mysqli_error($koneksi));
        
        echo "<script>'alert('Data berhasil dihapus')'</script>";
        echo "<script>window.location='index.php'</script>";
        ?>
