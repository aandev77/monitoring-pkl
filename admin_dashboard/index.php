<?php
require_once '../database/config.php';
$halaman = 'admin_dashboard';
error_reporting(0);
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/");
    exit;
}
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
          <div class="col-lg-12">

          <div class="card">
          <div class="card-header" style="background-color: #FFDE21">
            <h3 class="card-title"><i class="nac-icon fas fa-users"></i> Dashboard </h3>
          </div><br>
          <div class="card-body text-center">
            <h3><b>Selamat Datang di Website SMK Islam Al Amanah</b></h3><br>
                <img src="1.jpg" alt="School Photo" style="width: 100%; max-width: 1000px; border-radius: 5px;">
              </div>
          <!-- /.col -->
        </div>
        </div>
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