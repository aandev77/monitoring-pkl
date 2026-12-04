<?php
error_reporting(0);
require_once '../database/config.php';
require "../asset_web/dist/phpexcel-xls-library/vendor/phpoffice/phpexcel/Classes/PHPExcel.php";
?>

  <?php
  function generate_uuid_v4() {
      $data = random_bytes(16);
      $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
      $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
      return sprintf('%s-%s-%s-%s-%s',
          bin2hex(substr($data, 0, 4)),
          bin2hex(substr($data, 4, 2)),
          bin2hex(substr($data, 6, 2)),
          bin2hex(substr($data, 8, 2)),
          bin2hex(substr($data, 10, 6))
      );
  }

  if (isset($_POST['import_data'])) {
      $file = $_FILES['file']['name'];
      $ekstensi = explode(".", $file);
      $file_name = "file".round(microtime(true)).".".end($ekstensi);
      $sumber = $_FILES['file']['tmp_name'];
      $target_dir = "template/";
      $target_file = $target_dir.$file_name;
      $upload = move_uploaded_file($sumber, $target_file);

      if ($upload) {
          $file_excel = PHPExcel_IOFactory::load($target_file);
          $data_excel = $file_excel->getActiveSheet()->toArray(null, true, true, true);

          for ($j = 2; $j <= count($data_excel); $j++) {
              $nama = $data_excel[$j]['A'];
              $alamat = addslashes($data_excel[$j]['B']);
              $pimpinan = $data_excel[$j]['C'];
              $kontak = $data_excel[$j]['D'];

              $query_check = mysqli_query($koneksi, "SELECT * FROM tbl_dudi WHERE nama = '$nama'") or die(mysqli_error($koneksi));
              if (mysqli_num_rows($query_check) == 0) {
                  $sql_dudi = "INSERT INTO tbl_dudi (nama, alamat, pimpinan, kontak)
                               VALUES ('$nama', '$alamat', '$pimpinan', '$kontak')";
                  mysqli_query($koneksi, $sql_dudi) or die(mysqli_error($koneksi));
              }
          }

          unlink($target_file);
          echo "<script>alert('Data berhasil diimport.')</script>";
          echo "<script>window.location='../admin_datadudi'</script>";
      } else {
          echo "<script>alert('Data sudah ada pada database.')</script>";
      }
  }
  ?>