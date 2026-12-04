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
if (isset($_POST['edit_penempatan'])) {
    $id = $_POST['id'];  // ID yang diterima dari form modal
    $dudi = $_POST['dudi'];
    $guru = $_POST['guru'];
    $mulai = $_POST['mulai'];
    $selesai = $_POST['selesai'];

    // Update data penempatan
    $query = "UPDATE tbl_penempatan SET 
                  kode_dudi = '$dudi',
                  kode_guru = '$guru',
                  mulai = '$mulai',
                  selesai = '$selesai' 
              WHERE id = $id";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan dalam memperbarui data.'); window.location='index.php';</script>";
    }
}
?>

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
