<?php
require_once '../database/config.php';
$halaman = 'admin_datadudi';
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
            <h3 class="card-title"><i class="nac-icon fas fa-users"></i> Data Dudi </h3>
          </div>

          <?php
          $query_pgl_dudi =mysqli_query($koneksi ,"SELECT * FROM tbl_dudi")or die (mysqli_error($koneksi));
          $jumlah_dudi=mysqli_num_rows($query_pgl_dudi);
          $data_dudi=mysqli_fetch_array($query_pgl_dudi);
          ?>
          <div class="card-body">
                <button type="button" class="btn btn-sm btn-warning" style="background-color: #FFDE21" data-toggle="modal" data-target="#modal-tambah-data"><i class="nav-icon fas fa-download" ></i> Tambah Data</button>

                <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#modal-import-data"><i class="nav-icon fas fa-file-excel" ></i> Import Data</button>

                <!-- <a href="proses_restart.php?nis=<?=$data_dudi['id'];?>" class="btn btn-sm btn-danger" onclick="return confirm('Anda yakin akan menghapus semua data dudi ?')"><i class="nav-icon fas fa-sync" ></i> Reset Data</a>
 -->
                <button class="btn btn-sm btn-danger" onclick="('<?= $data_dudi['id']; ?>')" data-toggle="modal" data-target="#modal-reset"><i class="nav-icon fas fa-sync" ></i> Reset Data</button>

                <table id="example1" class="table table-bordered table-striped table-sm">
                  <thead>
                    <tr>
                    <th width="5%"><center>No</center></th>
                    <th width="30%"><center>Nama</center></th>
                    <th width="25%"><center>Alamat</center></th>
                    <th width="20%"><center>Pimpinan</center></th>
                    <th width="20%"><center>Aksi</center></th>
                  </tr>
                  </thead>
                  <tbody>
                    <?php
                  $no = 1;
                  $query_pgl_dudi =mysqli_query($koneksi ,"SELECT * FROM tbl_dudi")or die (mysqli_error($koneksi));
                  $jumlah_dudi=mysqli_num_rows($query_pgl_dudi);
                  if($jumlah_dudi>0){
                    while($data_dudi=mysqli_fetch_array($query_pgl_dudi)){
                    ?>
                  <tr>
                    <td><?=$no++;?></td>
                    <td><?=$data_dudi['nama'];?></td>
                    <td><?=$data_dudi['alamat'];?></td>
                    <td><?=$data_dudi['pimpinan'];?></td>
                      <td>
                        <center>
                          <a href="https://api.whatsapp.com/send?phone=<?=$data_dudi['kontak'];?>&text=Assalamualaikum, <?=$data_dudi['nama'];?>" class="btn btn-xs btn-success" target="_blank"><i class="nav-icon fas fa-address-book"></i> <?=$data_dudi['kontak'];?></a>

                        <!-- <a href="proses_edit.php?id=<?=$data_dudi['id'];?>&nama=<?=$data_dudi['nama'];?>&alamat=<?=$data_dudi['alamat'];?>&pimpinan=<?=$data_dudi['pimpinan'];?>&kontak=<?=$data_dudi['kontak'];?>" class="btn btn-xs btn-info" ><i class="nav-icon fas fa-edit"></i>
                        </a> -->
                        <button type="button" class="btn btn-xs btn-info" 
                              data-toggle="modal" data-target="#modal-edit"
                              data-id="<?=$data_dudi['id'];?>"
                              data-nama="<?=$data_dudi['nama'];?>"
                              data-alamat="<?=$data_dudi['alamat'];?>"
                              data-pimpinan="<?=$data_dudi['pimpinan'];?>"
                              data-kontak="<?=$data_dudi['kontak'];?>">
                              <i class="nav-icon fas fa-edit"></i> Edit
                          </button>

                        <button class="btn btn-xs btn-danger" onclick="showModalHapus('<?= $data_dudi['id']; ?>', '<?= $data_dudi['nama']; ?>')" data-toggle="modal" data-target="#modal-hapus"><i class="nav-icon fas fa-trash" ></i></button>
                      </center>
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
              <h4 class="modal-title"><i class="nav-icon fas fa-download"></i><b>Tambah Data Dudi</b></h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="proses_tambah.php" method="post">
            <div class="modal-body">
              
                <div class="form-group">
                    <label for="exampleInputEmail1">Nama</label>
                    <input type="text" maxlength="200" class="form-control" id="text" placeholder="Inputkan Nama" name="nama" required>
                  </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Alamat</label>
                    <input type="text" maxlength="200" class="form-control" id="text" placeholder="Inputkan Alamat" name="alamat" id="alamat" required>
                  </div>
                <div class="form-group">
                  <label for="exampleSelectBorder">Pimpinan</label>
                  <input type="text" maxlength="200" class="form-control" id="text" placeholder="Inputkan Pimpinan" name="pimpinan" id="pimpinan" required>
                </div>
                <div class="form-group">
                  <label for="exampleSelectBorder">Kontak</label>
                  <input type="text" maxlength="15" class="form-control" id="text" placeholder="Inputkan Kontak" name="kontak" id="kontak" required>
                </div>
            </div>
            <div class="modal-footer pull-right">
            <button type="submit" class="btn btn-warning" name="tambah_dudi">Tambah</button>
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
                            <a href="download.php?filename=dudi.xls" class="btn btn-sm btn-info" style="width: 40%;"><i class="nav-icon fas fa-download"></i></a>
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
      <div class="modal fade" id="modal-edit">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #FFDE21">
                <h4 class="modal-title"><i class="nav-icon fas fa-edit"></i><b>Edit Data DUDI</b></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="proses_edit.php" method="post">
                <div class="modal-body">
                    <!-- Input hidden untuk id -->
                    <input type="text" class="form-control" name="id2" hidden>

                    <!-- Input nama -->
                    <div class="form-group">
                        <label for="nama">Nama DUDI</label>
                        <input type="text" class="form-control" name="nama" id="nama" required>
                    </div>

                    <!-- Input pimpinan -->
                    <div class="form-group">
                        <label for="pimpinan">Pimpinan</label>
                        <input type="text" class="form-control" name="pimpinan" id="pimpinan" required>
                    </div>

                    <!-- Input alamat -->
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <input type="text" class="form-control" name="alamat" id="alamat" required>
                    </div>

                    <!-- Input kontak -->
                    <div class="form-group">
                        <label for="kontak">Kontak</label>
                        <input type="text" class="form-control" name="kontak" id="kontak" required>
                    </div>
                </div>
                <div class="modal-footer pull-right">
                    <button type="submit" class="btn btn-info" name="edit_dudi">Edit</button>
                </div>
            </form>
        </div>
    </div>
</div>

      <?php
      $query_pgl_dudi =mysqli_query($koneksi ,"SELECT * FROM tbl_dudi")or die (mysqli_error($koneksi));
      $data_dudi=mysqli_fetch_array($query_pgl_dudi);
      ?>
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
                          Apakah anda yakin akan menghapus data dengan id <span id="data-id"></span> - <span id="data-nama"></span>?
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
                          <p id="data-id">Apakah anda yakin akan menghapus semua data dudi?</p>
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
function showModalHapus(id, nama) {
    document.getElementById('data-id').textContent = id;
    document.getElementById('data-nama').textContent = nama;
    document.getElementById('hapus-link').href = 'proses_hapus.php?id=' + id;
}
</script>
<script type="text/javascript">
        const numberInput = document.getElementById('kontak');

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
    var id = $(e.relatedTarget).data('id');
    var nama = $(e.relatedTarget).data('nama');
    var pimpinan = $(e.relatedTarget).data('pimpinan');
    var kontak = $(e.relatedTarget).data('kontak');
    var alamat = $(e.relatedTarget).data('alamat');

    // Pastikan nama input di modal sesuai dengan name yang ada di form
    $(e.currentTarget).find('input[name="id2"]').val(id);  // untuk id hidden
    $(e.currentTarget).find('input[name="nama"]').val(nama);  // untuk nama
    $(e.currentTarget).find('input[name="pimpinan"]').val(pimpinan);  // untuk pimpinan
    $(e.currentTarget).find('input[name="kontak"]').val(kontak);  // untuk kontak
    $(e.currentTarget).find('input[name="alamat"]').val(alamat);  // untuk alamat
  })
</script>

</body>
</html>
