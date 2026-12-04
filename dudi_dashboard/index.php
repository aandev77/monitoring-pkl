<?php
require_once '../database/config.php';
$halaman = 'dudi_dashboard';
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
  <style>
        .container {
            display: flex;
            align-items: flex-start;
        }
        .photo {
            margin-right: 20px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        .spaced-row {
            height: 30px; /* Adjust as needed for spacing */
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <!-- Preloader -->
  <!-- <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../asset_gambar/logo_aplikasi.png" alt="AdminLTELogo" height="60" width="60">
  </div> -->
 <?php
 include '../navbar.php';
 include '../sidebar_dudi.php';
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
                <h3 class="card-title"><i class="nav-icon fas fa-home"></i> Dashboard</h3>
              </div>
            <div class="card-body">
              <div class="container">
                <table>
                  <tbody>
                    <?php
                      $nipl=$_SESSION['user'];
                      
                      $qr_ambil_id= mysqli_query($koneksi, "SELECT * FROM tbl_pembimbing_lapangan WHERE NIPL='$nipl'")or die (mysqli_error($koneksi));
                      $data=mysqli_fetch_array($qr_ambil_id);
                      $kode_dudi= $data['kode_dudi'];


                      $qr_ambil_dudi= mysqli_query($koneksi, "SELECT * FROM tbl_dudi WHERE id='$kode_dudi'")or die (mysqli_error($koneksi));
                      $data2=mysqli_fetch_array($qr_ambil_dudi);
                      $id_dudi=$data2['id'];
                      $nama_dudi=$data2['nama'];

                      $qr_ambil= mysqli_query($koneksi, "SELECT * FROM tbl_penempatan WHERE kode_dudi='$id_dudi'")or die (mysqli_error($koneksi));
                      $data3=mysqli_fetch_array($qr_ambil);
                      $kode_guru=$data3['kode_guru'];
                      $id=$data3['id'];
                      $mulai=$data3['mulai'];
                      $newmulai = date('d F Y',strtotime($mulai));
                      $selesai=$data3['selesai'];
                      $newselesai = date('d F Y',strtotime($selesai));

                      $qr_ambil_guru= mysqli_query($koneksi, "SELECT * FROM tbl_guru_pembingbing WHERE NIK='$kode_guru'")or die (mysqli_error($koneksi));
                      $data4=mysqli_fetch_assoc($qr_ambil_guru);
                      $nama_guru=$data4['nama'];

                      ?>
                    
                    <tr>
                      <td><b>Nama DUDI</b></td>
                      <td><?=$nama_dudi;?></td>
                    </tr>
                    <tr>
                      <td><b>Nama Guru Pembimbing</b></td>
                      <td><?=$nama_guru;?></td>
                    </tr>
                    <tr>
                      <td><b>Mulai</b></td>
                      <td><?=$newmulai;?></td>
                    </tr>
                    <tr>
                      <td><b>Selesai</b></td>
                      <td><?=$newselesai;?></td>
                    </tr>
                    <tr class="spaced-row">
                      
                    </tr>
                    <tr>
                      <td><b>NIS</b></td>
                      <td><b>Data Siswa</b></td>
                    </tr>
                    <?php
                      $qr_ambil_datasiswa= mysqli_query($koneksi, "SELECT * FROM tbl_detail_penempatan WHERE id_penempatan='$id'")or die (mysqli_error($koneksi));
                      while ($data6=mysqli_fetch_array($qr_ambil_datasiswa)) {
                        $nis=$data6['NIS'];
                        $qr_ambil_nama_siswa= mysqli_query($koneksi, "SELECT nama FROM tbl_siswa WHERE NIS='$nis'")or die (mysqli_error($koneksi));
                        $data7=mysqli_fetch_assoc($qr_ambil_nama_siswa);
                        $siswa=$data7['nama'];
                    ?>
                    <tr>
                      <td><b><?=$nis;?></b></td>
                      <td><?=$siswa;?></td>
                    </tr>
                    <?php } ?>
                  </tbody>
                </table>
              </div>
            </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
          

        </div>
      </div><!-- /.container-fluid -->
    </section>
  </div>
  <?php
include '../footer.php'
?>
</body>
</html>
