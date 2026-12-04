<?php
require_once '../database/config.php';
$halaman = 'guru_aduandudi';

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
 include '../sidebar_guru.php';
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
                <h3 class="card-title"><i class="nav-icon fas fa-bullhorn"></i> Aduan DUDI</h3>
            </div>
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped table-sm">
              <thead>
                    <tr>
                        <th>No</th>
                        <th><center>Siswa</center></th>
                        <th><center>Tanggal</center></th>
                        <th><center>Catatan</center></th>
                    </tr>
                </thead>
                <tbody>
                  <?php
                  $No = 1;
                  $nik = $_SESSION['user'];

                  $qr_ambil_penempatan = mysqli_query($koneksi, "SELECT * FROM tbl_penempatan WHERE kode_guru = '$nik'") or die(mysqli_error($koneksi));

                  while ($data_penempatan = mysqli_fetch_array($qr_ambil_penempatan)) {
                      $id = $data_penempatan['id'];

                      $qr_penempatan = mysqli_query($koneksi, "SELECT * FROM tbl_detail_penempatan WHERE id_penempatan = '$id'") or die(mysqli_error($koneksi));
                      while ($data_penempatan1 = mysqli_fetch_array($qr_penempatan)) {
                          $NIS = $data_penempatan1['NIS'];

                          $qr_ambilsiswa = mysqli_query($koneksi, "SELECT * FROM tbl_siswa WHERE NIS = '$NIS'") or die(mysqli_error($koneksi));
                          $data_siswa = mysqli_fetch_array($qr_ambilsiswa);
                          $nama = $data_siswa['nama']; 

                          $qr_aduan = mysqli_query($koneksi, "SELECT * FROM tbl_aduan WHERE nis = '$NIS'") or die(mysqli_error($koneksi));

                          while ($data_aduan = mysqli_fetch_array($qr_aduan)) {
                              $tanggal = $data_aduan['tgl'];
                              $catatan = $data_aduan['catatan'];
                              ?>
                              <tr>
                                <td><?= $No++; ?></td>
                                <td><b><?=$NIS;?></b><br><?=$nama;?></td>
                                <td><?= date('d F Y', strtotime($tanggal)); ?></td>
                                <td><?= $catatan; ?></td>
                              </tr>
                              <?php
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
  <?php include '../footer.php'; ?>
  <aside class="control-sidebar control-sidebar-dark"></aside>
</div>

<?php include '../script.php'; ?>
</body>
</html>
