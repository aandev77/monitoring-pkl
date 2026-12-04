<?php
require_once '../database/config.php';
$halaman = 'datagurupembingbing';
?>
        <?php
        if(isset($koneksi, $_POST['tambah_guru'])){
          $nik = trim(mysqli_real_escape_string($koneksi, $_POST['nik']));
          $nama = trim(mysqli_real_escape_string($koneksi, $_POST['nama']));
          $no_hp = trim(mysqli_real_escape_string($koneksi, $_POST['no_hp']));
          $alamat = trim(mysqli_real_escape_string($koneksi, $_POST['alamat']));

          $query_cek_nik =mysqli_query($koneksi, "SELECT NIK FROM tbl_guru_pembingbing WHERE NIK='$nik'")or die (mysqli_error($koneksi));
          $nilai_kembali=mysqli_num_rows($query_cek_nik);
          //jika belum ada data dalam databse
          if($nilai_kembali==0){
            mysqli_query($koneksi, "INSERT INTO tbl_guru_pembingbing VALUES 
              ('$nik',
               '$nama',
               '$no_hp',
               '$alamat')")or die (mysqli_error($koneksi));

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
            $pswd = md5($nik);
            $peran = '1';
             mysqli_query($koneksi, "INSERT INTO tbl_pengguna VALUES 
              ('$uuid',
               '$nik',
               '$pswd',
               '$nama',
               '$peran',
               '')")or die (mysqli_error($koneksi));

            echo "<script>alert('Data guru dengan NIK $nik berhasil ditambahkan')</script>";
            echo "<script>window.location='index.php'</script>";
          }
          //jika sudah ada data dalam database
          else{
            echo "<script>alert('Data guru dengan NIK $nik sudah ada dalam database')</script>";
            echo "<script>window.location='index.php'</script>";
          }
        }
        
        ?>
       