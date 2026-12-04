<?php
require_once '../database/config.php';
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
        <?php
// Pastikan file diunggah melalui metode POST dan tidak ada error
if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
    // Mendapatkan informasi file yang diunggah
    $fileName = $_FILES['file']['name']; // Nama asli file
    $fileTmpName = $_FILES['file']['tmp_name']; // Lokasi sementara file di server
    $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION); // Ekstensi file (csv)

    // Memeriksa apakah ekstensi file adalah CSV
    if ($fileExtension === 'csv') {

        if (($handle = fopen($fileTmpName, 'r')) !== FALSE) {
            fgetcsv($handle, 1000, ","); // Lewati header CSV
            
            // Membaca data baris per baris
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                // Menangani data dengan mysqli_real_escape_string untuk keamanan
                $nis = mysqli_real_escape_string($koneksi, $data[0]);
                $nama = mysqli_real_escape_string($koneksi, $data[1]);
                $no_hp = mysqli_real_escape_string($koneksi, $data[2]);
                $kode_jurusan = mysqli_real_escape_string($koneksi, $data[3]);
                $kelamin = mysqli_real_escape_string($koneksi, $data[4]);

                // Memeriksa apakah NIS sudah ada dalam database
                $query_check = mysqli_query($koneksi, "SELECT NIS FROM tbl_siswa WHERE NIS = '$nis'");
                if (mysqli_num_rows($query_check) == 0) {
                    // Jika NIS belum ada, masukkan data ke database
                    $query_insert = "INSERT INTO tbl_siswa (NIS, nama, no_hp, kode_jurusan, kelamin) 
                                     VALUES ('$nis', '$nama', '$no_hp', '$kode_jurusan', '$kelamin')";
                    if (!mysqli_query($koneksi, $query_insert)) {
                        echo "Error: " . mysqli_error($koneksi);
                    }
                }
            }

            fclose($handle); // Tutup file CSV setelah diproses
            echo "<script>alert('Data berhasil di import');</script>";
            echo "<script>window.location='../datasiswa_admin';</script>"; // Mengarahkan ke halaman data siswa
        } else {
            echo "<script>alert('Error pada saat membuka file.');</script>";
            echo "<script>window.location='../datasiswa_admin';</script>";
        }
    } else {
        // Jika file yang diunggah bukan CSV
        echo "<script>alert('Tolong unggah file CSV.');</script>";
        echo "<script>window.location='../datasiswa_admin';</script>";
    }
} else {
    // Jika file tidak diunggah atau ada error
    echo "<script>alert('Error saat mengunggah file.');</script>";
    echo "<script>window.location='../datasiswa_admin';</script>";
}
?>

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
