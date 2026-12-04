<?php
require_once '../database/config.php';
$halaman = 'siswa_kunjunganguru';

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
 include '../sidebar_siswa.php';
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
                <h3 class="card-title"><i class="nav-icon fas fa-hiking"></i> Kunjungan Guru</h3>
            </div>
            <div class="card-body">
              <br><table class="table table-bordered">
                <thead>
                  <tr>
                    <th style="width: 7%;">No</th>
                    <th><center>Tanggal</center></th>
                    <th><center>Catatan</center></th>
                    <th><center>Bukti Foto</center></th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $no = 1;
                  $nis = $_SESSION['user'];
                  $sql_penempatan = mysqli_query($koneksi, "SELECT * FROM tbl_detail_penempatan WHERE NIS='$nis'") or die(mysqli_error($koneksi));
                  $data = mysqli_fetch_array($sql_penempatan);
                  $id_penempatan = $data['id_penempatan'];

                  $sql_id = mysqli_query($koneksi, "SELECT * FROM tbl_penempatan WHERE id='$id_penempatan'") or die(mysqli_error($koneksi));
                  $data2 = mysqli_fetch_array($sql_id);
                  $kode_guru = $data2['kode_guru'];

                  $sql_kunjungan = mysqli_query($koneksi, "SELECT * FROM tbl_kunjungan WHERE NIK='$kode_guru'") or die(mysqli_error($koneksi));

                   if (mysqli_num_rows($sql_kunjungan) > 0) {
                      while ($data3 = mysqli_fetch_array($sql_kunjungan)) {
                          ?>
                  <tr>
                    <td><?= $no++; ?></td>
                    <td><?= date('d F Y', strtotime($data3['tgl'])); ?></td>
                    <td><?=$data3['catatan'];?></td>
                    <td><center>
                        <?php if (!empty($data3['bukti_foto'])): ?>
                            <?php $foto_path = "../guru_kunjungan/foto/" . $data3['bukti_foto']; ?>
                            <a href="<?= $foto_path; ?>" target="_blank">
                                <img src="<?= $foto_path; ?>" alt="Bukti Foto" style="width: 100px; height: auto;">
                            </a>
                        <?php else: ?>
                            <span>No Photo</span>
                        <?php endif; ?>
                    </center></td>
                  </tr>
                  <?php }
                  } ?>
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
