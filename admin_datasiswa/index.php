<?php
require_once '../database/config.php';
$halaman = 'admin_datasiswa';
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
 include '../sidebar_admin.php';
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
                <h3 class="card-title"><i class="nav-icon fas fa-users"></i> Data Siswa</h3>
              </div>
              <!-- /.card-header -->
              <?php
                $query_pgl_siswa = mysqli_query($koneksi, "SELECT * FROM tbl_siswa") or die (mysqli_error($koneksi));
                $jumlah_siswa=mysqli_num_rows($query_pgl_siswa);
                $data_siswa=mysqli_fetch_array($query_pgl_siswa);
                ?>

              <div class="card-body">
                <button type="button" class="btn btn-sm btn-warning" style="background-color: #FFDE21" data-toggle="modal" data-target="#modal-tambah-data"><i class="nav-icon fas fa-download" ></i> Tambah Data</button>

                <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#modal-import-data"><i class="nav-icon fas fa-file-excel" ></i> Import Data</button>

                <!-- <a href="proses_restart.php?nis=<?=$data_siswa['NIS'];?>" class="btn btn-sm btn-danger" onclick="return confirm('Anda yakin akan menghapus semua data siswa?')"><i class="nav-icon fas fa-sync" ></i> Reset Data</a> -->
                
                <button class="btn btn-sm btn-danger" onclick="('<?= $data_siswa['NIS']; ?>')" data-toggle="modal" data-target="#modal-reset"><i class="nav-icon fas fa-sync" ></i> Reset Data</button>

                <table id="example1" class="table table-bordered table-striped table-sm">
                  <thead>
                  <tr>
                    <th width="7%">No</th>
                    <th><center>Siswa</center></th>
                    <th><center>Jurusan</center></th>
                    <th width="15%"><center>Kelamin</center></th>
                    <th><center>No HP</center></th>
                    <th><center>Aksi</center></th>
                  </tr>
                  </thead>
                  <tbody>
                  <?php
                  $no = 1;
                  $query_pgl_siswa = mysqli_query($koneksi, "SELECT * FROM tbl_siswa") or die (mysqli_error($koneksi));
                  $jumlah_siswa=mysqli_num_rows($query_pgl_siswa);
                  if($jumlah_siswa>0){
                    while($data_siswa=mysqli_fetch_array($query_pgl_siswa)){
                     ?>
                     <tr>
                      <td><?=$no++;?></td>

                      <td><b><?=$data_siswa['NIS'];?></b>
                          <br><?=$data_siswa['nama'];?>
                      </td>

                      <td><b><?=$data_siswa['kode_jurusan'];?></b>
                      </td>

                      <td>
                        <?php
                         $kelamin=$data_siswa['kelamin'];
                         if($kelamin=="L"){
                          $kl="Laki-laki";
                         }
                         else{
                          $kl="Perempuan";
                         }
                        ?>
                       <?=$kl;?>
                      </td>

                      <td>
                        <center>
                        <a href="https://api.whatsapp.com/send?phone=<?=$data_siswa['no_hp'];?>&text=Assalamualaikum, <?=$data_siswa['nama'];?>" class="btn btn-xs btn-success" target="_blank"><i class="nav-icon fas fa-address-book"></i> <?=$data_siswa['no_hp'];?></a>
                      </center>
                      </td>

                      <td>
                        <center>
                        <button class="btn btn-xs btn-info" 
                            data-toggle="modal" data-target="#modal-edit"
                            onclick="setEditData('<?= $data_siswa['NIS']; ?>', '<?= $data_siswa['nama']; ?>', '<?= $data_siswa['no_hp']; ?>', '<?= $data_siswa['kode_jurusan']; ?>', '<?= $data_siswa['kelamin']; ?>')">
                            <i class="nav-icon fas fa-edit"></i> Edit
                        </button>

                        <!-- <a href="proses_hapus.php?nis=<?=$data_siswa['NIS'];?>" class="btn btn-xs btn-danger" onclick="return confirm('Anda Yakin akan menghapus siswa dengan NIS [<?=$data_siswa['NIS'];?>] - <?=$data_siswa['nama'];?>')"><i class="nav-icon fas fa-trash"></i>
                        </a> -->

                        <button class="btn btn-xs btn-danger" onclick="showModalHapus('<?= $data_siswa['NIS']; ?>', '<?= $data_siswa['nama']; ?>')" data-toggle="modal" data-target="#modal-hapus"><i class="nav-icon fas fa-trash" ></i></button>
                      </center>
                      </td>
                     </tr>
                     <?php
                    }
                  }
                  else{
                    ?>
                    <tr>
                      <td colspan="5"><center>-- Data Tidak Ditemukan --</center> 
                      </td>
                    </tr>
                    <?php
                  }           
                  ?>
                
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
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
              <h4 class="modal-title"><i class="nav-icon fas fa-download"></i><b>Tambah Data Siswa</b></h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="proses_tambah.php" method="post">
            <div class="modal-body">
              <div class="form-group">
                    <label for="exampleInputEmail1">NIS</label>
                    <input type="text" maxlength="15" class="form-control" id="nonis" placeholder="Inputkan NIS" name="nis" required autofocus>
                  </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Nama</label>
                    <input type="text" maxlength="200" class="form-control" id="text" placeholder="Inputkan Nama" name="nama" required>
                  </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">No HP</label>
                    <input type="text" maxlength="15" class="form-control" id="text" placeholder="Inputkan No HP" name="no_hp" id="nohp" required>
                  </div>
                <div class="form-group">
                  <label for="exampleSelectBorder">Jurusan</label>
                  <select class="custom-select form-control-border" id="exampleSelectBorder" name="jurusan">
                    <option>RPL</option>
                    <option>PG</option>
                    <option>TSM</option>
                    <option>TOT</option>
                  </select>
                </div>
                <div class="form-group">
                  <label for="exampleSelectBorder">Kelamin</label>
                  <select class="custom-select form-control-border" id="exampleSelectBorder" name="kelamin">
                    <option>Laki-laki</option>
                    <option>Perempuan</option>
                  </select>
                </div>
            </div>
            <div class="modal-footer pull-right">
            <button type="submit" class="btn btn-warning" name="tambah_siswa">Tambah</button>
            </div>
          </form>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- Modal Edit Data Siswa -->
<div class="modal fade" id="modal-edit">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="background-color: #FFDE21">
        <h4 class="modal-title"><i class="nav-icon fas fa-edit"></i><b>Edit Data Siswa</b></h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="proses_edit.php" method="post">
        <div class="modal-body">
          <div class="form-group">
            <label for="nis">NIS</label>
            <input type="text" class="form-control" id="nis" name="nis" required readonly>
          </div>
          <div class="form-group">
            <label for="nama">Nama</label>
            <input type="text" class="form-control" id="nama" name="nama" required>
          </div>
          <div class="form-group">
            <label for="no_hp">No HP</label>
            <input type="text" class="form-control" id="no_hp" name="no_hp" required>
          </div>
          <div class="form-group">
            <label for="jurusan">Jurusan</label>
            <select class="form-control" name="jurusan" id="jurusan" required>
              <option value="RPL">RPL</option>
              <option value="PG">PG</option>
              <option value="TSM">TSM</option>
              <option value="TOT">TOT</option>
            </select>
          </div>
          <div class="form-group">
            <label for="kelamin">Kelamin</label>
            <select class="form-control" name="kelamin" id="kelamin" required>
              <option value="L">Laki-laki</option>
              <option value="P">Perempuan</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-warning" name="edit_siswa">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

            <div class="modal fade" id="modal-import-data">
          <div class="modal-dialog">
              <div class="modal-content">
                  <div class="modal-header" style="background-color: #FFDE21">
                      <h4 class="modal-title"><i class="nav-icon fas fa-file-excel"></i><b> Import Data</b></h4>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                          <span aria-hidden="true">&times;</span>
                      </button>
                  </div>
                  <form action="import2.php" method="post" enctype="multipart/form-data">
                      <div class="modal-body">
                          <div class="form-group">
                              <label for="file">Pilih File</label><br>
                              <input type="file" name="file" required>
                          </div>
                          <div class="form-group">
                            <label for="exampleInputEmail1">Template</label><br>
                            <a href="download.php?filename=coba.xlsx" class="btn btn-sm btn-info" style="width: 40%;"><i class="nav-icon fas fa-download"></i></a>
                          </div>
                      </div>
                      <div class="modal-footer pull-right">
                          <button type="submit" class="btn btn-success" name="import_data">Import</button>
                      </div>
                  </form>
              </div>
              <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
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
                          Apakah anda yakin akan menghapus data siswa dengan NIS <span id="data-NIS"></span> - <span id="data-nama"></span>?
                      </div>
                  </div>
                  <div class="modal-footer pull-right">
                      <a href="#" id="hapus-link" class="btn btn-sm btn-danger"><i class="nav-icon fas fa-trash"></i> Hapus</a>
                  </div>
              </div>
              <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
      </div>
      <div class="modal fade" id="modal-reset">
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
                          <p id="data-NIS">Apakah anda yakin akan menghapus semua data siswa?</p>
                      </div>
                  </div>
                  <div class="modal-footer pull-right">
                      <a href="proses_restart.php" id="hapus-link" class="btn btn-sm btn-danger"><i class="nav-icon fas fa-sync"></i> Reset</a>
                  </div>
              </div>
              <!-- /.modal-content -->
          </div>
          <!-- /.modal-dialog -->
      </div>
<?php
include '../script.php';
?>
<!-- <script>
// Attach event listener to the delete button
function showModalReset(NIS) {
    document.getElementById('data-NIS').textContent = NIS;
    document.getElementById('hapus-link').href = 'proses_restart.php?NIS=' + NIS;
}
</script> -->
<script>
// Attach event listener to the delete button
function showModalHapus(NIS, nama) {
    document.getElementById('data-NIS').textContent = NIS;
    document.getElementById('data-nama').textContent = nama;
    document.getElementById('hapus-link').href = 'proses_hapus.php?NIS=' + NIS;
}
</script>
<script type="text/javascript">
        const numberInput = document.getElementById('nohp');

        numberInput.addEventListener('input', function (event) {
            const value = event.target.value;
            // Remove any non-digit characters
            const sanitizedValue = value.replace(/[^0-9]/g, '');
            // Limit the length to 15 characters
            if (sanitizedValue.length > 15) {
                event.target.value = sanitizedValue.slice(0, 15);
            } else {
                event.target.value = sanitizedValue;
            }
        });
</script>
<script type="text/javascript">
        const numberInput = document.getElementById('nonis');

        numberInput.addEventListener('input', function (event) {
            const value = event.target.value;
            // Remove any non-digit characters
            const sanitizedValue = value.replace(/[^0-9]/g, '');
            // Limit the length to 15 characters
            if (sanitizedValue.length > 15) {
                event.target.value = sanitizedValue.slice(0, 15);
            } else {
                event.target.value = sanitizedValue;
            }
        });
</script>
<script>
  // Function to fill the Edit Modal with existing data
  function setEditData(nis, nama, no_hp, jurusan, kelamin) {
    document.getElementById('nis').value = nis;
    document.getElementById('nama').value = nama;
    document.getElementById('no_hp').value = no_hp;
    document.getElementById('jurusan').value = jurusan;
    document.getElementById('kelamin').value = kelamin;
  }
</script>

 --></body>
</html>
