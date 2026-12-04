<?php
require_once '../database/config.php';
$halaman = 'admin_kunjunganguru';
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
                <h3 class="card-title"><i class="nav-icon fas fa-hiking"></i> Kunjungan Guru</h3>
            </div>
            <div class="card-body">
              <!-- Export Button -->
              <a href="export.php" class="btn btn-sm btn-success" ><i class="nav-icon fas fa-file-excel" ></i> Export Excel</a>

              <a href="export_pdf.php" class="btn btn-sm btn-danger"><i class="nav-icon fas fa-file-pdf"></i> Export Pdf</a>
              
               <table id="example1" class="table table-bordered table-striped table-sm">
                <thead>
                  <tr>
                    <th><center>No</center></th>
                    <th><center>Tanggal</center></th>
                    <th><center>Nama Guru</center></th>
                    <th><center>Catatan</center></th>
                    <th><center>Bukti Foto</center></th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $sql = "SELECT * FROM tbl_kunjungan ORDER BY tgl DESC";
                  $query = $koneksi->query($sql);

                  if ($query->num_rows > 0) {
                    $no = 1;
                    while ($data = $query->fetch_assoc()) {
                      $tgl = date('d F Y', strtotime($data['tgl']));
                      $nik= $data['nik'];
                      ?>

                      <tr>
                      <td><center><?=$no++;?></center></td>
                      <td><center><?=$tgl;?></center></td>
                      <td><center><?php
                      $qr_guru = mysqli_query($koneksi, "SELECT * FROM tbl_guru_pembingbing WHERE NIK=$nik")or die (mysqli_error($koneksi));
                      $data1=mysqli_fetch_array($qr_guru);
                      $nama=$data1['nama'];
                      echo $nama;
                      ?></center></td>
                      <td><center><?=$data['catatan'];?></center></td>
                      <td><center><img src="../guru_kunjungan/foto/<?= $data['bukti_foto']; ?>" alt="Bukti Kunjungan" style="max-width: 100px; height: auto;"></center></td>
                      </tr>

                     <?php
                    }
                  } else {
                    echo "<tr><td colspan='5' class='text-center'>Tidak ada data</td></tr>";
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
