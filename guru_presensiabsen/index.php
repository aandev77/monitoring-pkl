<?php
require_once '../database/config.php';
$halaman = 'guru_presensiabsen';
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
  <?php include '../header.php'; ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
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
                <h3 class="card-title"><i class="nav-icon fas fa-file"></i> Presensi Absen Siswa</h3>
            </div>
            <div class="card-body">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th>No</th>
                    <th><center>Siswa</center></th>
                    <th><center>Tanggal</center></th>
                    <th><center>Bukti Presensi</center></th>
                </thead>
                <tbody>
                  <?php
                  $nik = $_SESSION['user'];
                  $no = 1;

                  $qr_ambil_idpenempatan = mysqli_query($koneksi, "SELECT * FROM tbl_penempatan WHERE kode_guru='$nik'") or die(mysqli_error($koneksi));

                  if (mysqli_num_rows($qr_ambil_idpenempatan) > 0) {

                    while ($data = mysqli_fetch_array($qr_ambil_idpenempatan)) {
                      $id = $data['id'];

                      $qr_ambil_datasiswa = mysqli_query($koneksi, "SELECT * FROM tbl_detail_penempatan WHERE id_penempatan='$id'") or die(mysqli_error($koneksi));

                      if (mysqli_num_rows($qr_ambil_datasiswa) > 0) {

                        // Perulangan data siswa
                        while ($data2 = mysqli_fetch_array($qr_ambil_datasiswa)) {
                          $nis = $data2['NIS'];

                          $qr_ambil_nama_siswa = mysqli_query($koneksi, "SELECT nama FROM tbl_siswa WHERE NIS='$nis'") or die(mysqli_error($koneksi));
                          $data4 = mysqli_fetch_assoc($qr_ambil_nama_siswa);
                          $siswa = $data4['nama'];

                          $qr_ambil_tanggal = mysqli_query($koneksi, "SELECT * FROM tbl_presensi WHERE NIS='$nis'") or die(mysqli_error($koneksi));

                          // Jika ada data presensi
                          if (mysqli_num_rows($qr_ambil_tanggal) > 0) {

                            while ($data3 = mysqli_fetch_array($qr_ambil_tanggal)) {
                              $tanggal = $data3['tgl'];
                              $gambar = $data3['bukti_foto'];

                              ?>
                              <tr>
                               <td><?= $no++; ?></td>
                               <td><b><?= $nis; ?></b> <br> <?= $siswa; ?></td>
                               <td><?= date('d F Y', strtotime($tanggal)); ?></td>
                               <td><center><img src="../siswa_presensiabsen/absensi/<?= $gambar; ?>" alt="Bukti Presensi" style="max-width: 100px; height: auto;"></center></td>
                              </tr>
                              <?php
                            }
                          }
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
 <?php include '../footer.php'; ?>
  <aside class="control-sidebar control-sidebar-dark"></aside>
</div>
<?php include '../script.php'; ?>
</body>
</html>
