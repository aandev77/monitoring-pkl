<?php
require_once '../database/config.php';
$halaman = 'admin_kegiatan';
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
                <h3 class="card-title"><i class="nav-icon fas fa-calendar-alt"></i> Kegiatan Siswa</h3>
            </div>
            <div class="card-body">
              <a href="export.php" class="btn btn-sm btn-primary" ><i class="nav-icon fas fa-file-excel" ></i> Export Excel</a>

              <a href="export_pdf.php" class="btn btn-sm btn-danger"><i class="nav-icon fas fa-file-pdf"></i> Export Pdf</a>
               <table id="example1" class="table table-bordered table-striped table-sm">
                <thead>
                   <tr>
                    <th>NO</th>
                    <th><center>Siswa</center></th>
                    <th><center>Tanggal</center></th>
                    <th><center>Kegiatan</center></th>
                   </tr>
                </thead>
                <tbody>
                  <?php
                  $No=1;
                  $qr_pgl_siswa=mysqli_query($koneksi, "SELECT * FROM tbl_siswa")or die (mysqli_error($koneksi));
                  if (mysqli_num_rows($qr_pgl_siswa)>0){
                    while ($data=mysqli_fetch_array($qr_pgl_siswa)) {
                      $nis =$data['NIS'];
                      $nama =$data['nama'];

                      $qr_pgl_kegiatan=mysqli_query($koneksi, "SELECT * FROM tbl_kegiatan WHERE nis='$nis'")or die (mysqli_error($koneksi));
                  if (mysqli_num_rows($qr_pgl_kegiatan)>0) {
                    while($data2=mysqli_fetch_array($qr_pgl_kegiatan)){
                      $tanggal=$data2['tgl'];
                      $kegiatan=$data2['kegiatan'];
                      ?>
                    <tr>
                      <td><?=$No++;?></td>
                      <td><b><?=$nis;?></b><br><?=$nama;?></td>
                      <td><?= date('d F Y', strtotime($tanggal)); ?></td>
                      <td><?=$kegiatan;?></td>
                    </tr>
                    <?php
                 }
                  }
                    }
                  }
                  ?>
                </tbody>
               </table>
            </div>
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
