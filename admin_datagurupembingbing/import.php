<?php
error_reporting(0);
require_once '../database/config.php';
require "../asset_web/dist/phpexcel-xls-library/vendor/phpoffice/phpexcel/Classes/PHPExcel.php";

// Fungsi untuk generate UUID v4
function generate_uuid_v4() {
    $data = random_bytes(16);
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40); // Set versi menjadi 4
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80); // Set bit pertama menjadi 1
    return vsprintf('%s-%s-%s-%s-%s',
        str_split(bin2hex($data), 4)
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
              $NIK = $data_excel[$j]['A'];
              $nama = addslashes($data_excel[$j]['B']);
              $no_hp = $data_excel[$j]['C'];
              $alamat = $data_excel[$j]['D'];


              $query_check = mysqli_query($koneksi, "SELECT * FROM tbl_guru_pembingbing WHERE NIK = '$NIK'") or die(mysqli_error($koneksi));
              if (mysqli_num_rows($query_check) == 0) {
                  $sql = "INSERT INTO tbl_guru_pembingbing (NIK, nama, no_hp, alamat)
                               VALUES ('$NIK', '$nama', '$no_hp', '$alamat')";
                  mysqli_query($koneksi, $sql) or die(mysqli_error($koneksi));

                  $uuid = generate_uuid_v4();
                  $password = md5($NIK);
                  $peran = '1'; 

                  $sql_user = "INSERT INTO tbl_pengguna (id, user, password, nama, peran)
                               VALUES ('$uuid', '$NIK', '$password', '$nama', '$peran')";
                  mysqli_query($koneksi, $sql_user) or die(mysqli_error($koneksi));
            }
            }
        unlink($target_file);
          echo "<script>alert('Data berhasil diimport.')</script>";
          echo "<script>window.location='index.php'</script>";
      } else {
          echo "<script>alert('Data sudah ada pada database.')</script>";
      }
  }
  ?>
