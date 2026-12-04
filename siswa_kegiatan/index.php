<?php
require_once '../database/config.php';
$halaman = 'siswa_kegiatan';
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/");
    exit;
}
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
                <h3 class="card-title"><i class="nav-icon fas fa-calendar-alt"></i> Kegiatan Siswa</h3>
            </div>
            <div class="card-body">
              <button type="button" class="btn btn-sm btn-warning" style="background-color: #FFDE21" data-toggle="modal" data-target="#modal-tambah-data"><i class="nav-icon fas fa-download" ></i> Tambah Data</button>
              <table id="example1" class="table table-bordered table-striped table-sm">
              <thead>
                <tr>
                  <th style="width: 7%;"><center>No</center></th>
                  <th><center>Tanggal</center></th>
                  <th><center>Kegiatan</center></th>
                  <th style="width: 7%;"><center>Aksi</center></th>
                </tr>
              </thead>
              <tbody>
                <?php
                $No=1;
                $nis = $_SESSION['user'];

                $qr_pgl_tgl=mysqli_query($koneksi, "SELECT * FROM tbl_kegiatan WHERE nis='$nis' ORDER BY tgl DESC")or die (mysqli_error($koneksi));
                if (mysqli_num_rows($qr_pgl_tgl)>0) {
                  while ($data=mysqli_fetch_array($qr_pgl_tgl)) {
                    $tanggal = $data['tgl'];
                    $kegiatan = $data['kegiatan'];
                    $id_kegiatan = $data['id'];
                    ?>
                <tr>
                  <td><?=$No++;?></td>
                  <td><?= date('d F Y', strtotime($tanggal)); ?></td>
                  <td><?=$kegiatan;?></td>
                  <td>
                    <center>
                    <button type="button" class="btn btn-info btn-xs" data-toggle="modal" data-target="#modal-edit"
                            onclick="setEditData('<?=$id_kegiatan;?>', '<?=$tanggal;?>', '<?=$kegiatan;?>')"><i class="nav-icon fas fa-edit" ></i>
                    </button></center>
                  </td>
                </tr>
                <?php
              }
            }
                ?>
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

<!-- Modal for Adding Data -->
<div class="modal fade" id="modal-tambah-data">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #FFDE21">
                <h4 class="modal-title"><i class="nav-icon fas fa-download"></i><b>Tambah Data Kegiatan</b></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="proses_tambah.php" method="post">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="tanggal">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                    </div>
                    <div class="form-group">
                        <label for="kegiatan">Kegiatan</label>
                        <input type="text" class="form-control" id="kegiatan" placeholder="Inputkan Kegiatan" name="kegiatan" required>
                    </div>
                </div>
                <div class="modal-footer pull-right">
                    <button type="submit" class="btn btn-warning" name="tambah_kegiatan">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal for Editing Data -->
<div class="modal fade" id="modal-edit">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #FFDE21">
                <h4 class="modal-title"><i class="nav-icon fas fa-edit"></i><b>Edit Data Kegiatan</b></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="proses_edit.php" method="post">
                <div class="modal-body">
                    <input type="hidden" name="id_kegiatan" id="id_kegiatan">
                    
                    <div class="form-group">
                        <label for="edit_tanggal">Tanggal</label>
                        <input type="date" class="form-control" id="edit_tanggal" name="tanggal" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_kegiatan">Kegiatan</label>
                        <input type="text" class="form-control" id="edit_kegiatan" name="kegiatan" placeholder="Inputkan Kegiatan" required>
                    </div>
                </div>
                <div class="modal-footer pull-right">
                    <button type="submit" class="btn btn-warning" name="edit_kegiatan">Edit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
include '../script.php';
?>

<script>
    function setEditData(id_kegiatan, tanggal, kegiatan) {
        console.log(id_kegiatan + "|" + tanggal + "|" + kegiatan);
        document.getElementById('id_kegiatan').value = id_kegiatan;
        document.getElementById('edit_tanggal').value = convertDatetimeToDate(tanggal);
        document.getElementById('edit_kegiatan').value = kegiatan;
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
