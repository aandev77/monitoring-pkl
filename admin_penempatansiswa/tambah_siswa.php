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
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../asset_gambar/logo_aplikasi.png" alt="AdminLTELogo" height="60" width="60">
  </div>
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
        $id_penempatan=@$_GET['id'];
        $nis=trim(mysqli_real_escape_string($koneksi, $_POST['dudi']));
        $cek=mysqli_query($koneksi, "SELECT NIS FROM tbl_detail_penempatan WHERE NIS='$nis'")or die (mysqli_error($koneksi));
        $nilai_kembali=mysqli_num_rows($cek);
        if($nilai_kembali==0){
          mysqli_query($koneksi, "INSERT INTO tbl_detail_penempatan VALUES ('$id_penempatan','$nis')")or die(mysqli_error($koneksi));
          echo "<script>alert('Data berhasil di tambahkan.')</script>";
        }else{
          echo "<script>alert('Data sudah ada pada table')</script>";
        }
        
        
        echo "<script>window.location='detail.php?id=$id_penempatan'</script>";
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
