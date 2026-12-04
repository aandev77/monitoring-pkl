<?php
require_once '../database/config.php';
$halaman = 'dudi_aduan';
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
 include '../sidebar_dudi.php';
 ?>
  </aside>
  <div class="content-wrapper">
    <br>
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card">
              <div class="card-header" style="background-color: #FFDE21">
                <h3 class="card-title"><i class="nav-icon fas fa-bullhorn"></i> Aduan DUDI</h3>
              </div>
              <div class="card-body">
                <button type="button" class="btn btn-sm btn-warning" style="background-color: #FFDE21" data-toggle="modal" data-target="#modal-tambah-data"><i class="nav-icon fas fa-download"></i> Tambah Data</button>
                <table id="example1" class="table table-bordered table-striped table-sm">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th><center>Tanggal</center></th>
                      <th><center>Siswa</center></th>
                      <th><center>Catatan</center></th>
                      <th><center>Aksi</center></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $nipl = $_SESSION['user'];
                    $No = 1;

                    $qr_pgl_pembingbing = mysqli_query($koneksi, "SELECT * FROM tbl_pembimbing_lapangan WHERE NIPL = '$nipl'") or die(mysqli_error($koneksi));
                    $data = mysqli_fetch_array($qr_pgl_pembingbing);
                    $kode_dudi = $data['kode_dudi'];

                    $qr_ambil_penempatan = mysqli_query($koneksi, "SELECT * FROM tbl_penempatan WHERE kode_dudi = '$kode_dudi'") or die(mysqli_error($koneksi));
                    $data_penempatan = mysqli_fetch_array($qr_ambil_penempatan);
                    $id_penempatan = $data_penempatan['id'];

                    // Ambil daftar siswa berdasarkan penempatan yang terkait dengan kode_dudi
                    $qr_ambil_siswa = mysqli_query($koneksi, "SELECT * FROM tbl_detail_penempatan WHERE id_penempatan = '$id_penempatan'") or die(mysqli_error($koneksi));

                    while ($data_siswa = mysqli_fetch_array($qr_ambil_siswa)) {
                        $nis = $data_siswa['NIS'];

                        $qr_ambil_nama_siswa = mysqli_query($koneksi, "SELECT nama FROM tbl_siswa WHERE NIS = '$nis'") or die(mysqli_error($koneksi));
                        $data_nama_siswa = mysqli_fetch_array($qr_ambil_nama_siswa);
                        $nama_siswa = $data_nama_siswa['nama'];

                        $qr_ambil_aduan = mysqli_query($koneksi, "SELECT * FROM tbl_aduan WHERE nis = '$nis'") or die(mysqli_error($koneksi));
                        while ($data3 = mysqli_fetch_array($qr_ambil_aduan)) {
                            $tanggal = $data3['tgl'];
                            $catatan = $data3['catatan'];
                            ?>
                            <tr>
                              <td><?= $No++; ?></td>
                              <td><?= date('d F Y', strtotime($tanggal)); ?></td>
                              <td><b><?= $nis; ?></b><br> <?= $nama_siswa; ?></td>
                              <td><?= $catatan; ?></td>
                              <td><center>
                                <button type="button" class="btn btn-xs btn-info" 
                                        data-toggle="modal" 
                                        data-target="#modal-edit"
                                        onclick="setModalEdit('<?= $data3['id']; ?>', '<?= $tanggal; ?>', '<?= $catatan; ?>')">
                                    <i class="nav-icon fas fa-edit"></i> Edit
                                </button>

                                <button class="btn btn-xs btn-danger" onclick="showModalHapus('<?= $data3['id']; ?>')" data-toggle="modal" data-target="#modal-hapus"><i class="nav-icon fas fa-trash" ></i></button>
                              </center>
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

<!-- Modal Tambah Data -->
<div class="modal fade" id="modal-tambah-data">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #FFDE21">
                <h4 class="modal-title"><i class="nav-icon fas fa-download"></i><b>Tambah Data Aduan</b></h4>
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

                    <!-- Dropdown Siswa -->
                    <div class="form-group">
                        <label for="siswa">Siswa</label>
                        <select class="custom-select form-control-border" name="siswa" required>
                        <?php
                          $qr_pgl_siswa = mysqli_query($koneksi, "SELECT * FROM tbl_pembimbing_lapangan WHERE NIPL = '$nipl'") or die(mysqli_error($koneksi));
                          $data_pembimbing = mysqli_fetch_array($qr_pgl_siswa);
                          $kode_dudi = $data_pembimbing['kode_dudi'];

                          $qr_ambil_penempatan = mysqli_query($koneksi, "SELECT * FROM tbl_penempatan WHERE kode_dudi = '$kode_dudi'") or die(mysqli_error($koneksi));
                          $data_penempatan = mysqli_fetch_array($qr_ambil_penempatan);
                          $id_penempatan = $data_penempatan['id'];

                          $qr_ambil_siswa = mysqli_query($koneksi, "SELECT * FROM tbl_detail_penempatan WHERE id_penempatan = '$id_penempatan'") or die(mysqli_error($koneksi));
                          while ($data_siswa = mysqli_fetch_array($qr_ambil_siswa)) {
                              $nis_siswa = $data_siswa['NIS'];

                              $qr_nama_siswa = mysqli_query($koneksi, "SELECT nama FROM tbl_siswa WHERE NIS = '$nis_siswa'") or die(mysqli_error($koneksi));
                              $data_nama = mysqli_fetch_array($qr_nama_siswa);
                              $nama_siswa = $data_nama['nama'];

                              echo "<option value='$nis_siswa'>$nama_siswa</option>";
                          }
                        ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="catatan">Catatan</label>
                        <input type="text" class="form-control" name="catatan" required>
                    </div>
                </div>
                <div class="modal-footer pull-right">
                    <button type="submit" class="btn btn-warning" name="tambah_aduan">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Modal Edit Data -->
<div class="modal fade" id="modal-edit">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #FFDE21">
                <h4 class="modal-title"><i class="nav-icon fas fa-edit"></i><b>Edit Aduan</b></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="proses_edit.php" method="post">
                <div class="modal-body">
                    <!-- Hidden field for ID -->
                    <input type="hidden" name="id_aduan" id="id_aduan">

                    <div class="form-group">
                        <label for="edit_tanggal">Tanggal</label>
                        <input type="date" class="form-control" name="tanggal" id="edit_tanggal" required>
                    </div>

                    <div class="form-group">
                        <label for="edit_catatan">Catatan</label>
                        <textarea class="form-control" name="catatan" id="edit_catatan" required></textarea>
                    </div>
                </div>
                <div class="modal-footer pull-right">
                    <button type="submit" class="btn btn-warning" name="edit_aduan">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="modal-hapus">
          <div class="modal-dialog">
              <div class="modal-content">
                  <div class="modal-header" style="background-color: #FFDE21">
                      <h4 class="modal-title"><b> </b></h4>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                      </button>
                  </div>
                  <div class="modal-body">
                      <div class="form-group"> 
                          Apakah anda yakin akan menghapus data ini ?<span id="data-id" hidden>
                      </div>
                  </div>
                  <div class="modal-footer pull-right">
                      <a href="proses_hapus.php" id="hapus-link" class="btn btn-sm btn-danger"><i class="nav-icon fas fa-trash"></i> Hapus</a>
                  </div>
              </div>
              <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
      </div>
<?php
include '../script.php';
?>
<script>
    function setModalEdit(id, tanggal, catatan) {
        document.getElementById('id_aduan').value = id;
        document.getElementById('edit_tanggal').value = convertDatetimeToDate(tanggal);
        document.getElementById('edit_catatan').value = catatan;
    }

    function convertDatetimeToDate(datetime) {
        var date = new Date(datetime);
        var year = date.getFullYear();
        var month = ("0" + (date.getMonth() + 1)).slice(-2);
        var day = ("0" + date.getDate()).slice(-2);
        return year + "-" + month + "-" + day;
    }

    function showModalHapus(id) {
        document.getElementById('data-id').textContent = id;
        document.getElementById('hapus-link').href = 'proses_hapus.php?id=' + id;
    }
</script>
</body>
</html>
