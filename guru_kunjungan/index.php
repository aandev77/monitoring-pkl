<?php
require_once '../database/config.php';
$halaman = 'guru_kunjungan';
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/");
    exit;
}
$no=1;
 $nik = $_SESSION['user'];
 $sql = mysqli_query($koneksi, "SELECT * FROM tbl_kunjungan WHERE nik='$nik' ORDER BY tgl ASC")or die (mysqli_error($koneksi));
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
 include '../sidebar_guru.php';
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
                <h3 class="card-title"><i class="nav-icon fas fa-hiking"></i> Kunjungan</h3>
              </div>
              <div class="card-body">
              <button type="button" class="btn btn-sm btn-warning" style="background-color: #FFDE21" data-toggle="modal" data-target="#modal-tambah-data"><i class="nav-icon fas fa-download" ></i> Tambah Data</button><br>
               <table id="example1" class="table table-bordered table-striped table-sm">
                <thead>
                   <tr>
                    <th>NO</th>
                    <th><center>Tanggal</center></th>
                    <th><center>Catatan</center></th>
                    <th><center>Bukti Foto</center></th>
                    <th><center>Aksi</center></th>
                   </tr>
                </thead>
                <tbody>
                  <?php
                  while ($row = mysqli_fetch_assoc($sql)) {
                      $tgl = $row['tgl'];
                      $catatan = $row['catatan'];
                      $bukti_foto = $row['bukti_foto'];

                      $foto_path = "foto/" . $bukti_foto;
                     
                  ?>
                  <tr>
                    <td><?=$no++;?></td>
                    <td><?=date('d F Y', strtotime($tgl));?></td>
                    <td><?=$catatan;?></td>
                    <td><center>
                      <?php if ($bukti_foto != ""): ?>
                        <a href="<?= $foto_path; ?>" target="_blank">
                          <img src="<?= $foto_path; ?>" alt="Bukti Foto" style="width: 100px; height: auto;">
                        </a>
                      <?php else: ?>
                        <span>No Photo</span>
                      <?php endif; ?></center></td>
                      <td>
                      <center>
                        <button type="button" class="btn btn-info btn-xs" data-toggle="modal" data-target="#modal-edit"
                            onclick="setEditData('<?= $row['id']; ?>', '<?= $tgl; ?>', '<?= $catatan; ?>', '<?= $bukti_foto; ?>')"><i class="nav-icon fas fa-edit" ></i>
                          </button>
                    </center>
                  </td>
                </tr>
                    <?php
                    }
                    ?>
                </tbody>
              </table>
              </div>
            </div>
        </div>
      </div>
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
                <h4 class="modal-title"><i class="nav-icon fas fa-download"></i><b>Tambah Data Kunjungan</b></h4>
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
                        <label for="tanggal">Catatan</label>
                        <input type="text" class="form-control" name="catatan" required>
                    </div>
                    <div class="form-group">
                        <label for="bukti_foto">Bukti Foto</label>
                        <input type="file" class="form-control" name="bukti_foto" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer pull-right">
                    <button type="submit" class="btn btn-warning" name="tambah_kunjungan">Tambah</button>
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
                <h4 class="modal-title"><i class="nav-icon fas fa-edit"></i><b>Edit Data Kunjungan</b></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="proses_edit.php" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="text" name="id" id="id" hidden>
                    
                    <div class="form-group">
                        <label for="edit_tanggal">Tanggal</label>
                        <input type="date" class="form-control" name="tanggal" id="edit_tanggal" required>
                    </div>

                    <div class="form-group">
                        <label for="edit_tanggal">Catatan</label>
                        <input type="text" class="form-control" name="catatan" id="edit_catatan" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_bukti_foto">Bukti Foto</label>
                        <input type="file" class="form-control" name="bukti_foto" id="edit_bukti_foto" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer pull-right">
                    <button type="submit" class="btn btn-warning" name="edit_kunjungan">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
include '../script.php';
?>
<script>
    function setEditData(id, tanggal, catatan, bukti_foto) {
        console.log(id + "|"+tanggal+"|"+catatan+"|"+bukti_foto);
        document.getElementById('id').value = id;
        document.getElementById('edit_tanggal').value = convertDatetimeToDate(tanggal);
        document.getElementById('edit_catatan').value = catatan;

        if (bukti_foto) {
            var currentPhotoPath = "foto/" + bukti_foto;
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

