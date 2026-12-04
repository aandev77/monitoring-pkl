<?php
require_once "../database/config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Google Font: Source Sans Pro -->
<?php include '../header.php'; ?>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <!-- /.login-logo -->
  <div class="card card-outline card-warning">
    <div class="card-header text-center">
      <a href="../auth" class="h4"><b>Monitoring Kegiatan PKL</b></a>
    </div>
    <div class="card-body">
      <center>
      <img src="../asset_gambar/logo_aplikasi.png" width="125px" height="125px">
    </center>
    <br>
      <form action="" method="post">
        <div class="input-group mb-3">
          <input type="text" name="mbe" class="form-control" placeholder="Pengguna" required autofocus>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="mooh" class="form-control" placeholder="Password" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
       <div class="social-auth-links text-center mt-2 mb-3">
        <button type="submit" name="meong" class="btn btn-block btn-warning">
          <i class="fas fa-sign-out-alt"></i> Masuk ke sistem
        </button>
      </div>
      </form>
      <center>
        <strong>Copyright &copy; <?php echo date('Y');?> <a href="https://smkislamalamanah.com">SMK Islam Al Amanah Salem</a>.</strong>
      </center>
      <?php
      // 1. trigger(di pencet) button dengan nama elemen meong
      if(isset($koneksi, $_POST['meong'])){
      
      // 2. menyimpan value dari elemen bernama mbe dan mooh ke dalam variable php (variable pengguna di wakili $pengguna dan password di wakili $password)
        $pengguna=trim(mysqli_real_escape_string($koneksi,$_POST['mbe']));
        $password=md5(trim(mysqli_real_escape_string($koneksi,$_POST['mooh'])));
      
      // 3. mengecek pada database value pengguna dan password yang di inputkan
        $query_cek_pengguna=mysqli_query($koneksi,"SELECT * FROM tbl_pengguna WHERE user='$pengguna' AND password='$password'") or die (mysqli_error($koneksi));

      // 4.apabila query mengembalikan nilai 1 (terdapat data dalam database yang sesuai dengan isisan pengguna)
        $nilai_kembali=mysqli_num_rows($query_cek_pengguna);
        
      // 5.memanfaatkan kondisi apabila terdapat data dalam database sesuai isian pengguna
        if($nilai_kembali==1){

      // 6.mengidentifikasi peran pengguna sesuai pada kolom peran    
          $data_pengguna=mysqli_fetch_assoc($query_cek_pengguna);
          $peran_pengguna=$data_pengguna['peran'];
          $nama_pengguna=$data_pengguna['nama'];
          $username=$data_pengguna['user'];

      // 7.1 apabila peran pengguna adalah administrator
          if($peran_pengguna==0){
      // 7.1.1 membuat session berisi nama pengguna yang valuenya di ambil dari $nama_pengguna
            $_SESSION['user']=$username;
            $_SESSION['nama_pengguna']=$nama_pengguna;
            echo "<script>window.location='../admin_dashboard'</script>";
          }

      // 7.2 apabila peran penggunanya adalah guru
          elseif($peran_pengguna==1){
      // 7.2.1 membuat session berisi nama pengguna yang valuenya di ambil dari $nama_pengguna
            $_SESSION['user']=$username;
            $_SESSION['nama_pengguna']=$nama_pengguna;
            echo "<script>window.location='../guru_dashboard'</script>";
          }

      // 7.3 apabila peran penggunanya adalah siswa
          elseif($peran_pengguna==2){
      // 7.3.1 membuat session berisi nama pengguna yang valuenya di ambil dari $nama_pengguna
            $_SESSION['user']=$username;
            $_SESSION['nama_pengguna']=$nama_pengguna;
            echo "<script>window.location='../siswa_dashboard'</script>";
          }

          elseif($peran_pengguna==3){
      // 7.3.1 membuat session berisi nama pengguna yang valuenya di ambil dari $nama_pengguna
            $_SESSION['user']=$username;
            $_SESSION['nama_pengguna']=$nama_pengguna;
            echo "<script>window.location='../dudi_dashboard'</script>";
          }

      // 8. kondisi apabila tidak terdapat data dalam database sesuai isian
        }else{
          echo "<script>window.location='../gagal_login/'</script>";
        }
      }

      ?>
      <!-- /.social-auth-links --> 
    </div>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div>
<!-- /.login-box -->
<div class="modal fade" id="modal-default">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h4 class="modal-title">Terjadi Kesalahan!</h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <p>Pengguna tidak ditemukan pada database atau password yang diinputkan salah</p>
            </div>
            <div class="modal-footer pull-right">
              <button type="button" class="btn btn-warning" data-dismiss="modal">TUTUP</button>
              
            </div>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
<!-- jQuery -->
<?php include '../script.php'; ?>
<!-- AdminLTE App -->
<script>
        $(document).ready(function() {
            $('#modal-default').modal('show'); // Menampilkan modal saat halaman diload
        });
  </script>
</body>
</html>
