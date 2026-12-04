<?php
require_once '../database/config.php';
$halaman = 'admin_datasiswa';
?>
        <?php
        if(isset($koneksi, $_POST['tambah_siswa'])){
          $nis = trim(mysqli_real_escape_string($koneksi, $_POST['nis']));
          $nama = trim(mysqli_real_escape_string($koneksi, $_POST['nama']));
          $no_hp = trim(mysqli_real_escape_string($koneksi, $_POST['no_hp']));
          $jurusan = trim(mysqli_real_escape_string($koneksi, $_POST['jurusan']));
          $kelamin = trim(mysqli_real_escape_string($koneksi, $_POST['kelamin']));

          $query_cek_nis =mysqli_query($koneksi, "SELECT NIS FROM tbl_siswa WHERE NIS='$nis'")or die (mysqli_error($koneksi));
          $nilai_kembali=mysqli_num_rows($query_cek_nis);
          //jika belum ada data dalam databse
          if($nilai_kembali==0){
            mysqli_query($koneksi, "INSERT INTO tbl_siswa VALUES 
              ('$nis',
               '$nama',
               '$jurusan',
               '$no_hp',
               '$kelamin')")or die (mysqli_error($koneksi));

            function generate_uuid_v4() {
                $data = random_bytes(16);
                // Set the version to 0100
                $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
                // Set the variant to 10xx
                $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
                return sprintf('%s-%s-%s-%s-%s',
                    bin2hex(substr($data, 0, 4)),
                    bin2hex(substr($data, 4, 2)),
                    bin2hex(substr($data, 6, 2)),
                    bin2hex(substr($data, 8, 2)),
                    bin2hex(substr($data, 10, 6))
                );
            }

            $uuid = generate_uuid_v4();
            $pswd = md5($nis);
            $peran = '2';
             mysqli_query($koneksi, "INSERT INTO tbl_pengguna VALUES 
              ('$uuid',
               '$nis',
               '$pswd',
               '$nama',
               '$peran',
              '')")or die (mysqli_error($koneksi));


            echo "<script>alert('Data siswa dengan NIS $nis berhasil ditambahkan')</script>";
            echo "<script>window.location='../admin_datasiswa'</script>";
          }
          //jika sudah ada data dalam database
          else{
            echo "<script>alert('Data siswa dengan NIS $nis sudah ada dalam database')</script>";
            echo "<script>window.location='../admin_datasiswa'</script>";
          }
        }
        
        ?>
       