<?php
require_once '../database/config.php';
$halaman = 'guru_kegiatansiswa';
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
                <h3 class="card-title"><i class="nav-icon fas fa-calendar-alt"></i> Kegiatan Siswa</h3>
              </div>
              <div class="card-body">
              <!-- <a href="export.php" class="btn btn-sm btn-success" ><i class="nav-icon fas fa-file-excel" ></i> Export Data</a> -->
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
                  // Ambil NIK Guru Pembimbing dari sesi
                  $nik = $_SESSION['user'];
                  $No = 1;

                  $qr_ambil_penempatan = mysqli_query($koneksi, "SELECT * FROM tbl_penempatan WHERE kode_guru='$nik'") or die(mysqli_error($koneksi));
                  while ($data_penempatan = mysqli_fetch_array($qr_ambil_penempatan)) {
                      $id_penempatan = $data_penempatan['id'];

                      $qr_ambil_siswa = mysqli_query($koneksi, "SELECT * FROM tbl_detail_penempatan WHERE id_penempatan='$id_penempatan'") 
                          or die(mysqli_error($koneksi));

                      while ($data_siswa = mysqli_fetch_array($qr_ambil_siswa)) {
                          $nis = $data_siswa['NIS'];

                          $qr_ambil_nama_siswa = mysqli_query($koneksi, "SELECT nama FROM tbl_siswa WHERE NIS='$nis'") or die(mysqli_error($koneksi));
                          $data_nama_siswa = mysqli_fetch_array($qr_ambil_nama_siswa);
                          $nama_siswa = $data_nama_siswa['nama'];

                          $qr_ambil_kegiatan = mysqli_query($koneksi, "SELECT * FROM tbl_kegiatan WHERE nis='$nis'") or die(mysqli_error($koneksi));
                          while ($data_kegiatan = mysqli_fetch_array($qr_ambil_kegiatan)) {
                              $tanggal = $data_kegiatan['tgl'];
                              $kegiatan = $data_kegiatan['kegiatan'];
                              ?>
                              <tr>
                                  <td><?= $No++; ?></td>
                                  <td><b><?= $nis; ?></b><br><?= $nama_siswa; ?></td>
                                  <td><?= date('d F Y', strtotime($tanggal)); ?></td>
                                  <td><?= $kegiatan; ?></td>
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
