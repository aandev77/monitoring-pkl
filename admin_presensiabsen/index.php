<?php
require_once '../database/config.php';
$halaman = 'admin_presensiabsen';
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
                <h3 class="card-title"><i class="nav-icon fas fa-file"></i> Presensi Absen Siswa</h3>
              </div>
              <div class="card-body">
                <a href="export.php" class="btn btn-sm btn-success" ><i class="nav-icon fas fa-file-excel" ></i> Export Excel</a>

                <a href="export_pdf.php" class="btn btn-sm btn-danger"><i class="nav-icon fas fa-file-pdf"></i> Export Pdf</a>
                <table id="example1" class="table table-bordered table-striped table-sm">
                  <thead>
                  <tr>
                    <th>No</th>
                    <th><center>Siswa</center></th>
                    <th><center>Tanggal</center></th>
                    <!-- <th><center>Dudi</center></th> -->
                    <th><center>Bukti Foto</center></th>
                  </tr>
                  </thead>
                  <tbody>
          <?php
         // Query untuk mengambil semua siswa
                  $no=1;
                  $qr_ambil_datasiswa = mysqli_query($koneksi, "SELECT * FROM tbl_siswa") or die(mysqli_error($koneksi));

                  // Cek apakah ada data siswa
                  if (mysqli_num_rows($qr_ambil_datasiswa) > 0) {
                      // Perulangan data siswa
                      while ($data2 = mysqli_fetch_array($qr_ambil_datasiswa)) {
                          $nis = $data2['NIS'];
                          $nama_siswa = $data2['nama'];

                          // Query untuk mengambil data presensi siswa
                          $qr_ambil_presensi = mysqli_query($koneksi, "SELECT * FROM tbl_presensi WHERE NIS='$nis' ORDER BY tgl DESC") or die(mysqli_error($koneksi));

                          // Cek apakah ada data presensi untuk siswa ini
                          if (mysqli_num_rows($qr_ambil_presensi) > 0) {
                              // Perulangan data presensi
                              while ($data3 = mysqli_fetch_array($qr_ambil_presensi)) {
                                  $tanggal = $data3['tgl'];
                                  $gambar = $data3['bukti_foto'];
                                  ?>
                                  <tr>
                                      <td><?= $no++; ?></td>
                                      <td><b><?= $nis; ?></b> <br> <?= $nama_siswa; ?></td>
                                       <td><?= date('d F Y', strtotime($tanggal)); ?></td>
                                       <td><center><img src="../siswa_presensiabsen/absensi/<?= $gambar; ?>" alt="Bukti Presensi" style="max-width: 100px; height: auto;"></center></td>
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
