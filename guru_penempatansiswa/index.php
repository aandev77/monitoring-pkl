<?php
require_once '../database/config.php';
$halaman = 'guru_penempatansiswa';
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
                <h3 class="card-title"><i class="nav-icon fas fa-school"></i> Penempatan Siswa</h3>
              </div>
            <div class="card-body">
              <div class="container">
                <table id="example1" class="table table-bordered table-striped table-sm">
                  <thead>
                     
                    <tr>
                    <th>No</th>
                    <th><center>Siswa</center></th>
                    <th><center>Penempatan</center></th>
                    <th><center>Alamat</center></th>
                    <th><center>Pembimbing Lapangan</center></th>
                    <th><center>No HP</center></th>
                  </tr>
                </thead>
                <tbody>
                   <?php
                   //session user (nik)
                      $nik=$_SESSION['user'];
                       $no = 1;

                      $qr_ambil_idpenempatan= mysqli_query($koneksi, "SELECT * FROM tbl_penempatan WHERE kode_guru='$nik'")or die (mysqli_error($koneksi));

                      //cek isi data ada atau tidak
                      if (mysqli_num_rows($qr_ambil_idpenempatan)>0) {

                        //perulangan data penempatan
                        while ( $data=mysqli_fetch_array($qr_ambil_idpenempatan)) {

                          //deklarasi id
                           $id=$data['id'];

                           //ambil nis berdasrkan id penempatan
                           $qr_ambil_datasiswa= mysqli_query($koneksi, "SELECT * FROM tbl_detail_penempatan WHERE id_penempatan='$id'")or die (mysqli_error($koneksi));

                            //cek isi data ada atau tidak
                           if (mysqli_num_rows($qr_ambil_idpenempatan)>0) {
                            //perulangan data siswa jika ada
                             while ($data2= mysqli_fetch_array($qr_ambil_datasiswa)) {
                              //deklarasi nis
                                $nis=$data2['NIS'];
                                //ambil nama berdasrkan nisnya
                                $qr_ambil_nama_siswa= mysqli_query($koneksi, "SELECT nama FROM tbl_siswa WHERE NIS='$nis'")or die (mysqli_error($koneksi));
                                $data4=mysqli_fetch_assoc($qr_ambil_nama_siswa);
                                //deklarasi nama siswa
                                $siswa=$data4['nama'];
                                //tampilkan table row(baris) tiap data
                                ?>
                                
                              <tr>
                             <td><?=$no++;?></td>
                             <td>
                              <b><?= $nis;?></b> <br> <?= $siswa ;?>
                             </td>
                              <td>
                               <?php 
                                $kode_dudi=$data['kode_dudi'];
                                $qr_ambil_dudi= mysqli_query($koneksi, "SELECT * FROM tbl_dudi WHERE id='$kode_dudi'")or die (mysqli_error($koneksi));
                                $data3=mysqli_fetch_array($qr_ambil_dudi);
                                echo $nama_dudi=$data3['nama'];
                               ?>
                             </td>
                              <td>
                               <?= $alamat=$data3['alamat'];?>
                             </td>
                              <td>
                               <?php
                                $qr_ambil_pembimbing= mysqli_query($koneksi, "SELECT * FROM tbl_pembimbing_lapangan WHERE kode_dudi='$kode_dudi'")or die (mysqli_error($koneksi));
                                $data10=mysqli_fetch_array($qr_ambil_pembimbing);
                                echo $nama_pembimbing= $data10['nama'];

                               ?>
                             </td>
                             <td><center>
                              <a href="https://api.whatsapp.com/send?phone=<?=$data10['no_hp'];?>&text=Assalamualaikum, <?=$nama_pembimbing;?>" class="btn btn-xs btn-success" target="_blank"><i class="nav-icon fas fa-address-book"></i> <?=$data10['no_hp'];?></a>
                             </td></center>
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
