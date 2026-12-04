<?php
require_once '../database/config.php';
$halaman = 'admin_gantipw';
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
         <div class="col-md-6"> 
          <div class="card card-warning"> 
            <div class="card-header" style="background-color: #FFDE21">
              <h3 class="card-title" ><i class="nav-icon fas fa-lock"></i> Ganti Password</h3>
            </div>
            <div class="card-body">
              <form action="update_pw.php" method="post">
              <div class="form-group">
                    <label for="nama_pengguna">Nama Pengguna</label>
                    <input type="text" class="form-control" name="nama" value="<?=$_SESSION['nama_pengguna'];?>" disabled>
              </div>
              <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" class="form-control" name="user2" value="<?=$_SESSION['user'];?>" disabled>
                    <input type="text" class="form-control" name="user" value="<?=$_SESSION['user'];?>" hidden>
              </div>
              <div class="form-group">
                    <label for="password_lama">Password Lama</label>
                    <input type="password" class="form-control" name="pw_lama" required autofocus>
              </div>
              <div class="form-group">
                    <label for="password_baru">Password Baru</label>
                    <input type="password" class="form-control" name="pw_baru" required>
              </div>
              <button type="submit" class="btn btn-sm btn-primary btn-block" name="update_pw"><i class="nav-icon fas fa-sync"></i> Update Password</button>
            </div>
          </form>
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
