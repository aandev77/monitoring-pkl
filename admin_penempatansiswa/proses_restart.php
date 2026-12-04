<?php
require_once '../database/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SI Monitoring PKL</title>
  <?php
  include '../header.php';
  ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <!-- Preloader -->
  <!-- <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../asset_gambar/logo_aplikasi.png" alt="AdminLTELogo" height="60" width="60">
  </div> -->
 <?php
 include '../navbar.php';
 include '../sidebar_admin.php';
 ?>
  </aside>
  <div class="content-wrapper">
    <br>
    <section class="content">
      <div class="container-fluid">
        <div class="row">
        <?php
            // Menghapus data dari tabel tbl_detail_penempatan terlebih dahulu
            mysqli_query($koneksi, "DELETE FROM tbl_detail_penempatan") or die (mysqli_error($koneksi));
            // Menghapus data dari tabel tbl_penempatan setelah tabel yang tergantung dihapus
            mysqli_query($koneksi, "DELETE FROM tbl_penempatan") or die (mysqli_error($koneksi));
                
                echo "<script>alert('Data pembimbing berhasil dihapus');</script>";
                echo "<script>window.location='index.php';</script>";
             
        ?>
 
        </div>
      </div><!-- /.container-fluid -->
    </section>
  </div>
 <?php
include '../footer.php';
?>
  <aside class="control-sidebar control-sidebar-dark">
  </aside>
</div>
<?php
include '../script.php';
?>
</body>
</html>
