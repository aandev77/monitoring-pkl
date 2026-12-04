<?php
require_once '../database/config.php';
$nipl = $_SESSION['user'];
$qr_pgl_pembingbing = mysqli_query($koneksi, "SELECT * FROM tbl_pembimbing_lapangan WHERE NIPL = '$nipl'") or die(mysqli_error($koneksi));
$data = mysqli_fetch_array($qr_pgl_pembingbing);
$kode_dudi = $data['kode_dudi'];


          $tanggal = trim(mysqli_real_escape_string($koneksi, $_POST['tanggal']));
          $siswa = trim(mysqli_real_escape_string($koneksi, $_POST['siswa']));
          $catatan = trim(mysqli_real_escape_string($koneksi, $_POST['catatan']));
          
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
            
             mysqli_query($koneksi, "INSERT INTO tbl_aduan VALUES 
              ('$uuid',
               '$tanggal',
               '$siswa',
               '$kode_dudi',
               '$catatan')")or die (mysqli_error($koneksi));

            echo "<script>alert('Data berhasil ditambahkan')</script>";
            echo "<script>window.location='index.php'</script>";
        ?>