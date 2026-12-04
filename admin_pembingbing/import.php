<?php
require_once '../database/config.php';
require "../asset_web/dist/phpexcel-xls-library/vendor/phpoffice/phpexcel/Classes/PHPExcel.php";
error_reporting(0);

function generate_uuid_v4() {
    $data = random_bytes(16);
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40); // set the version to 0100
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80); // set the variant to 10xx
    return sprintf('%s-%s-%s-%s-%s',
        bin2hex(substr($data, 0, 4)),
        bin2hex(substr($data, 4, 2)),
        bin2hex(substr($data, 6, 2)),
        bin2hex(substr($data, 8, 2)),
        bin2hex(substr($data, 10, 6))
    );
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
  <!-- <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../asset_gambar/logo_aplikasi.png" alt="AdminLTELogo" height="60" width="60">
  </div> -->
 
  <?php

    if (isset($_POST['import_data'])){
        $file = $_FILES['file']['name'];
        $ekstensi = explode(".", $file);
        $file_name = "file".round(microtime(true)).".".end($ekstensi);
        $sumber = $_FILES['file']['tmp_name'];
        $target_dir = "template/";
        $target_file = $target_dir.$file_name;
        $upload = move_uploaded_file($sumber, $target_file);      
        $file_excel = PHPExcel_IOFactory::load($target_file);
        $data_excel = $file_excel->getActiveSheet()->toArray(null, true, true, true);

        for ($j = 2; $j <= count($data_excel); $j++){
            $NIPL           = $data_excel[$j]['A'];
            $nama            = addslashes($data_excel[$j]['B']);
            $kode_dudi         = $data_excel[$j]['C'];
            $no_hp          = $data_excel[$j]['D'];
            $date          = date('Y-m-d H:i:s');
           
            $query_chek = mysqli_query($koneksi, "SELECT * FROM tbl_pembimbing_lapangan WHERE NIPL = '$NIPL'") or die(mysqli_error($koneksi));
            $cek = mysqli_query($koneksi, "SELECT user FROM tbl_pengguna WHERE user = '$NIS'") or die(mysqli_error($koneksi));  
            if (mysqli_num_rows($query_chek)== 0 && mysqli_num_rows($cek) == 0) {

                $sql  = "INSERT INTO tbl_pembimbing_lapangan
                         VALUES (NULL, '$NIPL','$nama', '$kode_dudi','$no_hp')";
                mysqli_query($koneksi, $sql) or die(mysqli_error($koneksi));

              $uuid = generate_uuid_v4();
              $pswd = md5($NIPL);
              $peran = '3';
              $sql_pengguna = "INSERT INTO tbl_pengguna (id, user, password, nama, peran) 
                               VALUES ('$uuid', '$NIPL', '$pswd', '$nama', '$peran')";
              mysqli_query($koneksi, $sql_pengguna) or die(mysqli_error($koneksi));

              echo "<script>alert('Data berhasil diimport.')</script>";
              echo "<script>window.location='../admin_pembingbing'</script>";
          }else {
              echo "<script>alert('Data sudah ada di database.')</script>";
              echo "<script>window.location='../admin_pembingbing'</script>";
          }
      }
  }
    ?>

       
<?php
include '../script.php';
?>
</body>
</html>
