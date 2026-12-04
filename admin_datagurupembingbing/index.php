<?php
require_once '../database/config.php';
$halaman = 'datagurupembingbing';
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
                <h3 class="card-title"><i class="nav-icon fas fa-users"></i> Data Guru Pembingbing</h3>
              </div>
              <!-- /.card-header -->
              <?php
              $query_pgl_guru =mysqli_query($koneksi ,"SELECT * FROM tbl_guru_pembingbing ")or die (mysqli_error($koneksi));
              $jumlah_guru=mysqli_num_rows($query_pgl_guru);
              $data_guru=mysqli_fetch_array($query_pgl_guru);
              ?>

              <div class="card-body">
                <button type="button" class="btn btn-sm btn-warning" style="background-color: #FFDE21"data-toggle="modal" data-target="#modal-tambah-data"><i class="nav-icon fas fa-download" ></i> Tambah Data</button>

                <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#modal-import-data"><i class="nav-icon fas fa-file-excel" ></i> Import Data</button>

                <button class="btn btn-sm btn-danger" onclick="('<?= $data_guru['NIK']; ?>')" data-toggle="modal" data-target="#modal-reset"><i class="nav-icon fas fa-sync" ></i> Reset Data</button>

                <!-- <a href="export.php" class="btn btn-sm btn-primary" ><i class="nav-icon fas fa-file-excel" ></i> Export Data</a> -->

                <table id="example1" class="table table-bordered table-striped table-sm">
                  <thead>
                  <tr>
                    <th width="7%"><center>No</center></th>
                    <th><center>Nama</center></th>
                    <th><center>Alamat</center></th>
                    <th><center>No HP</center></th>
                    <th><center>Aksi</center></th>
                  </tr>
                  </thead>
                  <tbody>
                  <?php
                  $no = 1;
                  $query_pgl_guru =mysqli_query($koneksi ,"SELECT * FROM tbl_guru_pembingbing ")or die (mysqli_error($koneksi));
                  $jumlah_guru=mysqli_num_rows($query_pgl_guru);
                  if($jumlah_guru>0){
                    while($data_guru=mysqli_fetch_array($query_pgl_guru)){
                     ?>
                  <tr>
                  <td><?=$no++;?></td>
                      <td><b><?=$data_guru['NIK'];?></b>
                          <br><?=$data_guru['nama'];?>
                      </td>
                      <td><b><?=$data_guru['alamat'];?></b>
                      </td>
                      <td>
                        <center>
                        <a href="https://api.whatsapp.com/send?phone=<?=$data_guru['no_hp'];?>&text=Assalamualaikum, <?=$data_guru['nama'];?>" class="btn btn-xs btn-success" target="_blank"><i class="nav-icon fas fa-address-book"></i> <?=$data_guru['no_hp'];?></a>
                      </center>
                      </td>
                      <td>
                        <center>
                        <!-- <a href="proses_edit.php?nik=<?=$data_guru['NIK'];?>&nama=<?=$data_guru['nama'];?>&alamat=<?=$data_guru['alamat'];?>&no_hp=<?=$data_guru['no_hp'];?>" class="btn btn-xs btn-info"><i class="nav-icon fas fa-edit"></i> Edit
                        </a> -->
                        <button type="button" class="btn btn-xs btn-info" data-toggle="modal" data-target="#modal-edit" data-nik="<?=$data_guru['NIK'];?>" data-nama="<?=$data_guru['nama'];?>" data-alamat="<?=$data_guru['alamat'];?>" data-no_hp="<?=$data_guru['no_hp'];?>"><i class="nav-icon fas fa-edit" ></i> Edit</button>

                        <!-- <a href="proses_hapus.php?nik=<?=$data_guru['NIK'];?>" class="btn btn-xs btn-danger" onclick="return confirm('Anda Yakin akan menghapus guru dengan NIK [<?=$data_guru['NIK'];?>] - <?=$data_guru['nama'];?>')"><i class="nav-icon fas fa-trash"></i>
                        </a> -->
                        <button class="btn btn-xs btn-danger" onclick="showModalHapus('<?= $data_guru['NIK']; ?>', '<?= $data_guru['nama']; ?>')" data-toggle="modal" data-target="#modal-hapus"><i class="nav-icon fas fa-trash" ></i></button>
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
              <h4 class="modal-title"><i class="nav-icon fas fa-download"></i><b>Tambah Data Guru Pembingbing</b></h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="proses_tambah.php" method="post">
            <div class="modal-body">
              <div class="form-group">
                    <label for="exampleInputEmail1">NIK</label>
                    <input type="text" maxlength="15" class="form-control" id="nonik" placeholder="Inputkan NIK" name="nik" required autofocus>
                  </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Nama Guru</label>
                    <input type="text" maxlength="200" class="form-control" id="text" placeholder="Inputkan Nama" name="nama" required>
                  </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">No HP</label>
                    <input type="text" maxlength="15" class="form-control" id="text" placeholder="Inputkan No HP" name="no_hp" id="nohp" required>
                  </div>
                <div class="form-group">
                  <label for="exampleSelectBorder">Alamat</label>
                  <input type="text" maxlength="200" class="form-control" id="text" placeholder="Inputkan Alamat" name="alamat" id="alamat" required>
                </div>
            </div>
            <div class="modal-footer pull-right">
            <button type="submit" class="btn btn-warning" name="tambah_guru">Tambah</button>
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
              <h4 class="modal-title"><i class="nav-icon fas fa-edit"></i><b>Edit Data Guru Pembingbing</b></h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="proses_edit.php" method="post">
            <div class="modal-body">
              <div class="form-group">
                    <label for="exampleInputEmail1">NIK</label>
                    <input type="text" maxlength="15" class="form-control" id="nonik" placeholder="Inputkan NIK" name="nik" disabled>
                    <input type="text" maxlength="15" class="form-control" id="nonik" placeholder="Inputkan NIK" name="nik2" hidden>
                  </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Nama Guru</label>
                    <input type="text" maxlength="200" class="form-control" id="text" placeholder="Inputkan Nama" name="nama" required>
                  </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">No HP</label>
                    <input type="text" maxlength="15" class="form-control" id="text" placeholder="Inputkan No HP" name="no_hp" id="nohp" required>
                  </div>
                <div class="form-group">
                  <label for="exampleSelectBorder">Alamat</label>
                  <input type="text" maxlength="200" class="form-control" id="text" placeholder="Inputkan Alamat" name="alamat" id="alamat" required>
                </div>
            </div>
            <div class="modal-footer pull-right">
            <button type="submit" class="btn btn-info" name="edit_guru">Edit</button>
            </div>
          </form>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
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
                  <form action="import.php" method="post" enctype="multipart/form-data">
                      <div class="modal-body">
                          <div class="form-group">
                              <label for="file">Pilih File</label><br>
                              <input type="file" name="file" required>
                          </div>
                          <div class="form-group">
                            <label for="exampleInputEmail1">Template</label><br>
                            <a href="download.php?filename=guru.xls" class="btn btn-sm btn-info" style="width: 40%;"><i class="nav-icon fas fa-download"></i></a>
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
                          Apakah anda yakin akan menghapus data guru dengan NIK <span id="data-NIK"></span> - <span id="data-nama"></span>?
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
                          <p id="data-NIK">Apakah anda yakin akan menghapus semua data guru?</p>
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
<script>
// Attach event listener to the delete button
function showModalHapus(NIK, nama) {
    document.getElementById('data-NIK').textContent = NIK;
    document.getElementById('data-nama').textContent = nama;
    document.getElementById('hapus-link').href = 'proses_hapus.php?NIK=' + NIK;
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
        const numberInput = document.getElementById('nonik');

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
  $('#modal-edit').on('show.bs.modal', function(e){
    var nik = $(e.relatedTarget).data('nik');
    var nama = $(e.relatedTarget).data('nama');
    var no_hp = $(e.relatedTarget).data('no_hp');
    var alamat = $(e.relatedTarget).data('alamat');

    $(e.currentTarget).find('input[name="nik"]').val(nik);
    $(e.currentTarget).find('input[name="nik2"]').val(nik);
    $(e.currentTarget).find('input[name="nama"]').val(nama);
    $(e.currentTarget).find('input[name="no_hp"]').val(no_hp);
    $(e.currentTarget).find('input[name="alamat"]').val(alamat);
  })
</script>
</body>
</html>
