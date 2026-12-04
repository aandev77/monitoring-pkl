<?php
require_once '../database/config.php';
$halaman = 'admin_pembingbing';
?>

        <?php
          $nipl = trim(mysqli_real_escape_string($koneksi, $_POST['nipl']));
          $nama = trim(mysqli_real_escape_string($koneksi, $_POST['nama']));
          $kode_dudi = trim(mysqli_real_escape_string($koneksi, $_POST['dudi']));
          $no_hp = trim(mysqli_real_escape_string($koneksi, $_POST['no_hp']));
          
          $query_cek_id =mysqli_query($koneksi, "SELECT kode_dudi FROM tbl_pembimbing_lapangan WHERE kode_dudi='$kode_dudi'")or die (mysqli_error($koneksi));
          $nilai_kembali=mysqli_num_rows($query_cek_id);

            mysqli_query($koneksi, "INSERT INTO tbl_pembimbing_lapangan VALUES 
              (NULL,
               '$nipl',
               '$nama',
               '$kode_dudi',
               '$no_hp')")or die (mysqli_error($koneksi));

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
            $pswd = md5($nipl);
            $peran = '3';
             mysqli_query($koneksi, "INSERT INTO tbl_pengguna VALUES 
              ('$uuid',
               '$nipl',
               '$pswd',
               '$nama',
               '$peran',
                '')")or die (mysqli_error($koneksi));

            echo "<script>alert('Data berhasil ditambahkan')</script>";
            echo "<script>window.location='index.php'</script>";
        ?>
        