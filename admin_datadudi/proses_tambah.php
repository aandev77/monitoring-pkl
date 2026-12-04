<?php
require_once '../database/config.php';
$halaman = 'admin_datadudi';
?>

        <?php
        if(isset($koneksi, $_POST['tambah_dudi'])){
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
          
          $nama = trim(mysqli_real_escape_string($koneksi, $_POST['nama']));
          $alamat = trim(mysqli_real_escape_string($koneksi, $_POST['alamat']));
          $pimpinan = trim(mysqli_real_escape_string($koneksi, $_POST['pimpinan']));
          $kontak = trim(mysqli_real_escape_string($koneksi, $_POST['kontak']));

          $query_cek_id =mysqli_query($koneksi, "SELECT nama FROM tbl_dudi WHERE id='$uuid'")or die (mysqli_error($koneksi));
          $nilai_kembali=mysqli_num_rows($query_cek_id);
          //jika belum ada data dalam databse
          if($nilai_kembali==0){
            mysqli_query($koneksi, "INSERT INTO tbl_dudi VALUES 
              ('$uuid',
               '$nama',
               '$alamat',
               '$pimpinan',
               '$kontak')")or die (mysqli_error($koneksi));

            echo "<script>alert('Data dudi $nama berhasil ditambahkan')</script>";
            echo "<script>window.location='../admin_datadudi'</script>";
          }
          //jika sudah ada data dalam database
          else{
            echo "<script>alert('Data dudi dengan id $id sudah ada dalam database')</script>";
            echo "<script>window.location='../admin_datadudi'</script>";
          }
        }
        
        ?>
       