<?php
require_once '../database/config.php';
require "../asset_web/dist/phpexcel-xls-library/vendor/phpoffice/phpexcel/Classes/PHPExcel.php";
// error_reporting(0);
$halaman = 'dashboard_admin';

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
  <?php include '../header.php'; ?>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  <!-- Preloader -->
  <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../asset_gambar/logo_aplikasi.png" alt="AdminLTELogo" height="60" width="60">
  </div>

  <!-- Form to upload Excel file with checkbox to skip empty rows -->
  <form method="post" enctype="multipart/form-data">
    <input type="file" name="file" required>
    <input type="checkbox" name="skip_empty" id="skip_empty" value="1">
    <label for="skip_empty">Skip empty rows</label>
    <button type="submit" name="import_data">Import Data</button>
  </form>

  <?php
  if (isset($_POST['import_data'])) {
      $file = $_FILES['file']['name'];
      $ekstensi = explode(".", $file);
      $file_name = "file".round(microtime(true)).".".end($ekstensi);
      $sumber = $_FILES['file']['tmp_name'];
      $target_dir = "template/";
      $target_file = $target_dir.$file_name;
      $upload = move_uploaded_file($sumber, $target_file);
      $file_excel = PHPExcel_IOFactory::load($target_file);
      $data_excel = $file_excel->getActiveSheet()->toArray(null, true, true, true);

      for ($j = 2; $j <= count($data_excel); $j++) {
          $NIS = $data_excel[$j]['A'];
          $nama = addslashes($data_excel[$j]['B']);
          $no_hp = $data_excel[$j]['C'];
          $kode_jurusan = $data_excel[$j]['D'];
          $kelamin = $data_excel[$j]['E'];
          $date = date('Y-m-d H:i:s');

          $query_check = mysqli_query($koneksi, "SELECT NIS FROM tbl_siswa WHERE NIS = '$NIS'") or die(mysqli_error($koneksi));
          $cek = mysqli_query($koneksi, "SELECT user FROM tbl_pengguna WHERE user = '$NIS'") or die(mysqli_error($koneksi));
          
          if (mysqli_num_rows($query_check) == 0 && mysqli_num_rows($cek) == 0) {
              $sql = "INSERT INTO tbl_siswa (NIS, nama, kode_jurusan, no_hp, kelamin)
                      VALUES ('$NIS', '$nama', '$kode_jurusan', '$no_hp', '$kelamin')";
              mysqli_query($koneksi, $sql) or die(mysqli_error($koneksi));

              $uuid = generate_uuid_v4();
              $pswd = md5($NIS);
              $peran = '2';
              $sql_pengguna = "INSERT INTO tbl_pengguna (id, user, password, nama, peran) 
                               VALUES ('$uuid', '$NIS', '$pswd', '$nama', '$peran')";
              mysqli_query($koneksi, $sql_pengguna) or die(mysqli_error($koneksi));

              echo "<script>alert('Data berhasil diimport.')</script>";
              echo "<script>window.location='../admin_datasiswa'</script>";
          } else {
              echo "<script>alert('Data sudah ada di database.')</script>";
              echo "<script>window.location='../admin_datasiswa'</script>";
          }
      }
  }
  ?>