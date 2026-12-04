<?php
require_once '../database/config.php';
$halaman = 'admin_aduandudi';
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
                <h3 class="card-title"><i class="nav-icon fas fa-bullhorn"></i>Aduan DUDI</h3>
              </div>
              <div class="card-body">
                <a href="export.php" class="btn btn-sm btn-primary" ><i class="nav-icon fas fa-file-excel" ></i> Export Excel</a>

                  <a href="export_pdf.php" class="btn btn-sm btn-danger"><i class="nav-icon fas fa-file-pdf"></i> Export Pdf</a>
                <table id="example1" class="table table-bordered table-striped table-sm">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th><center>NIS</center></th>
                      <th><center>Nama Siswa</center></th>
                      <th><center>Tanggal</center></th>
                      <th><center>Catatan</center></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $qr_aduan = mysqli_query($koneksi, "SELECT * FROM tbl_aduan") or die(mysqli_error($koneksi));
                    
                    $No = 1;  // Nomor urut

                    // Loop untuk menampilkan semua data aduan
                    while ($data_aduan = mysqli_fetch_array($qr_aduan)) {
                        $nis = $data_aduan['nis']; 
                        $tanggal = $data_aduan['tgl'];
                        $catatan = $data_aduan['catatan'];  

                        $qr_siswa = mysqli_query($koneksi, "SELECT * FROM tbl_siswa WHERE NIS = '$nis'") or die(mysqli_error($koneksi));
                        $data_siswa = mysqli_fetch_array($qr_siswa);
                        $nama_siswa = $data_siswa['nama'];

                        ?>
                        <tr>
                          <td><?= $No++; ?></td>
                          <td><b><?= $nis; ?></b></td>
                          <td><?= $nama_siswa; ?></td>
                          <td><?= date('d F Y', strtotime($tanggal)); ?></td>  
                          <td><?= $catatan; ?></td>  
                        </tr>
                        <?php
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
