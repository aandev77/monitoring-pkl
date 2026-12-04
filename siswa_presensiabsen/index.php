<?php
require_once '../database/config.php';
$halaman = 'siswa_presensiabsen';

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/");
    exit;
}

$nis = $_SESSION['user'];

$query = "SELECT * FROM tbl_presensi WHERE nis = '$nis' ORDER BY tgl DESC";
$result = mysqli_query($koneksi, $query);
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
 include '../sidebar_siswa.php';
 ?>
  </aside>
  <div class="content-wrapper">
    <br>
    <section class="content">
      <div class="container-fluid">
        <div class="row">
         <div class="col-lg-12">
          <div class="card">
            <div class="card-header" style="background-color: #FFDE21">
                <h3 class="card-title"><i class="nav-icon fas fa-file"></i> Presensi Absen</h3>
            </div>
            <div class="card-body">
              <button type="button" class="btn btn-sm btn-warning" style="background-color: #FFDE21" data-toggle="modal" data-target="#modal-tambah-data"><i class="nav-icon fas fa-download" ></i> Tambah Data</button><br>
              <br><table class="table table-bordered">
                <thead>
                  <tr>
                    <th style="width: 7%;">No</th>
                    <th><center>Tanggal</center></th>
                    <th><center>Bukti Foto</center></th>
                    <th style="width: 7%;"><center>Aksi</center></th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $no = 1;
                  while ($row = mysqli_fetch_assoc($result)) {
                      $tgl_presensi = $row['tgl'];
                      $bukti_foto = $row['bukti_foto'];

                      $foto_path = "absensi/" . $bukti_foto;
                  ?>
                  <tr>
                    <td><?= $no++; ?></td>
                    <td><?= date('d F Y', strtotime($tgl_presensi)); ?></td>
                    <td><center>
                      <?php if ($bukti_foto != ""): ?>
                        <a href="<?= $foto_path; ?>" target="_blank">
                          <img src="absensi/<?= $bukti_foto;?>" alt="Bukti Foto" style="width: 100px; height: auto;">
                        </a>
                      <?php else: ?>
                        <span>No Photo</span>
                      <?php endif; ?></center>
                    </td>
                    <td>
                      <center>
                        <button type="button" class="btn btn-info btn-xs" data-toggle="modal" data-target="#modal-edit"
                            onclick="setEditData('<?= $row['id']; ?>', '<?= $tgl_presensi; ?>', '<?= $bukti_foto; ?>')"><i class="nav-icon fas fa-edit" ></i>
                          </button>
                    </center>
                  </td>
                  </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
         </div>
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
<div class="modal fade" id="modal-tambah-data">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #FFDE21">
                <h4 class="modal-title"><i class="nav-icon fas fa-download"></i><b>Tambah Data Presensi</b></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="proses_tambah.php" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="tanggal">Tanggal</label>
                        <input type="date" class="form-control" name="tanggal" required>
                    </div>
                    <div class="form-group">
                        <label for="bukti_foto">Bukti Foto</label>
                        <input type="file" class="form-control" name="bukti_foto" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer pull-right">
                    <button type="submit" class="btn btn-warning" name="tambah_presensi">Tambah</button>
                </div>
            </form>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<div class="modal fade" id="modal-edit">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #FFDE21">
                <h4 class="modal-title"><i class="nav-icon fas fa-edit"></i><b>Edit Data Presensi</b></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="proses_edit.php" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="id_presensi" id="id_presensi">
                    
                    <div class="form-group">
                        <label for="edit_tanggal">Tanggal</label>
                        <input type="date" class="form-control" name="tanggal" id="edit_tanggal" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_bukti_foto">Bukti Foto</label>
                        <input type="file" class="form-control" name="bukti_foto" id="edit_bukti_foto" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer pull-right">
                    <button type="submit" class="btn btn-warning" name="edit_presensi">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>


<?php
include '../script.php';
?>
<script>
    function setEditData(id, tanggal, bukti_foto) {
        console.log(id + "|"+tanggal+"|"+bukti_foto);
        document.getElementById('id_presensi').value = id;
        document.getElementById('edit_tanggal').value = convertDatetimeToDate(tanggal);
        if (bukti_foto) {
            var currentPhotoPath = "absensi/" + bukti_foto;
            document.getElementById('edit_bukti_foto').setAttribute('data-current', currentPhotoPath);
        }
    }
    function convertDatetimeToDate(datetime) {
            // Buat objek Date dari string datetime
            var date = new Date(datetime);

            // Dapatkan tahun, bulan, dan hari
            var year = date.getFullYear();
            var month = ("0" + (date.getMonth() + 1)).slice(-2); // tambahkan nol jika perlu
            var day = ("0" + date.getDate()).slice(-2); // tambahkan nol jika perlu

            // Gabungkan menjadi format YYYY-MM-DD
            var formattedDate = year + "-" + month + "-" + day;

            return formattedDate;
        }
</script>

</body>
</html>
