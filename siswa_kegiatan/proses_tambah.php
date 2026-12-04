<?php
require_once '../database/config.php';
        $nis = $_SESSION['user'];
        if(isset($koneksi, $_POST['tambah_kegiatan'])){
          $tanggal = trim(mysqli_real_escape_string($koneksi, $_POST['tanggal']));
          $kegiatan = trim(mysqli_real_escape_string($koneksi, $_POST['kegiatan']));
          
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
             mysqli_query($koneksi, "INSERT INTO tbl_kegiatan VALUES 
              ('$uuid',
               '$tanggal',
               '$nis',
               '$kegiatan')")or die (mysqli_error($koneksi));

            echo "<script>alert('Data kegiatan berhasil ditambahkan')</script>";
            echo "<script>window.location='index.php'</script>";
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
