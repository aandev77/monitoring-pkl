<?php
require_once '../database/config.php';
$halaman = 'admin_pembingbing';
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
        <div class="card-body">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-header" style="background-color: #FFDE21">
                <h3 class="card-title"><i class="nav-icon fas fa-users"></i> Data Pembingbing Lapangan</h3>
              </div>

              <?php
              $query_dudi =mysqli_query($koneksi ,"SELECT * FROM tbl_pembimbing_lapangan ")or die (mysqli_error($koneksi));
              $jumlah_dudi=mysqli_num_rows($query_dudi);
              $data_dudi=mysqli_fetch_array($query_dudi);
              ?>

              <div class="card-body">
                <button type="button" class="btn btn-sm btn-warning" style="background-color: #FFDE21"data-toggle="modal" data-target="#modal-tambah-data"><i class="nav-icon fas fa-download" ></i> Tambah Data</button>

                <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#modal-import-data"><i class="nav-icon fas fa-file-excel" ></i> Import Excel</button>

                <button class="btn btn-sm btn-danger" style="background-color: #8B0000" onclick="('<?= $data_dudi['NIPL']; ?>')" data-toggle="modal" data-target="#modal-reset"><i class="nav-icon fas fa-sync" ></i> Reset Data</button>

                <a href="export_pdf.php" class="btn btn-sm btn-danger"><i class="nav-icon fas fa-file-pdf"></i> Export Pdf</a>

                <table id="example1" class="table table-bordered table-striped table-sm">
                  <thead>
                  <tr>
                    <th width="7%"><center>No</center></th>
                    <th><center>Nama</center></th>
                    <th><center>Nama DUDI</center></th>
                    <th><center>No HP</center></th>
                    <th><center>Aksi</center></th>
                  </tr>
                  </thead>
                  <tbody>
                  <?php
                  $no = 1;
                  $query_dudi =mysqli_query($koneksi ,"SELECT * FROM tbl_pembimbing_lapangan")or die (mysqli_error($koneksi));
                  $jumlah_dudi=mysqli_num_rows($query_dudi);
                  if($jumlah_dudi>0){
                  while($data_dudi=mysqli_fetch_array($query_dudi)){
                     ?>
                  <tr>
                  <td><?=$no++;?></td>
                      <td><b>NIPL : <?=$data_dudi['NIPL'];?></b>
                          <br><?=$data_dudi['nama'];?>
                      </td>
                      <td><b><?php
                      $DUDI = $data_dudi['kode_dudi'];
                      $pgl_dudi=mysqli_query($koneksi, "SELECT nama FROM tbl_dudi WHERE id='$DUDI'")or die (mysqli_error($koneksi));
                      $cek = mysqli_fetch_array($pgl_dudi);
                      echo $cek['nama'];
                      ?></b>
                      </td>
                      <td>
                        <center>
                        <a href="https://api.whatsapp.com/send?phone=<?=$data_dudi['no_hp'];?>&text=Assalamualaikum, <?=$data_dudi['nama'];?>" class="btn btn-xs btn-success" target="_blank"><i class="nav-icon fas fa-address-book"></i> <?=$data_dudi['no_hp'];?></a>
                      </center>
                      </td>
                      <td>
                        <center>
                      <button type="button" class="btn btn-xs btn-info" data-toggle="modal" data-target="#modal-edit"
                            data-id="<?= $data_dudi['id']; ?>" 
                            data-nipl="<?= $data_dudi['NIPL']; ?>" 
                            data-nama="<?= $data_dudi['nama']; ?>"
                            data-dudi="<?= $data_dudi['kode_dudi']; ?>"
                            data-no_hp="<?= $data_dudi['no_hp']; ?>">
                            <i class="nav-icon fas fa-edit"></i> Edit
                        </button>


                        <button class="btn btn-xs btn-danger" onclick="showModalHapus('<?= $data_dudi['id']; ?>', '<?= $data_dudi['NIPL']; ?>')" data-toggle="modal" data-target="#modal-hapus"><i class="nav-icon fas fa-trash" ></i></button>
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
        </div>
      </div><!-- /.container-fluid -->
    </section>
  </div>
  <div class="modal fade" id="modal-tambah-data">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header" style="background-color: #FFDE21">
              <h4 class="modal-title"><i class="nav-icon fas fa-download"></i><b>Tambah Data Pembingbing Lapangan</b></h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="proses_tambah.php" method="post">
            <div class="modal-body">
              <div class="form-group">
                    <label for="exampleInputEmail1">NIPL</label>
                    <input type="text" maxlength="15" class="form-control" id="nonik" placeholder="Inputkan NIPL" name="nipl" required autofocus>
                  </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Nama</label>
                    <input type="text" maxlength="200" class="form-control" id="text" placeholder="Inputkan Nama" name="nama" required>
                  </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">DUDI</label>
                    <select class="custom-select form-control-border" name="dudi">
                    <?php
                    $query=mysqli_query ($koneksi,"SELECT * FROM tbl_dudi ORDER BY nama ASC")or die (mysqli_error($koneksi));
                    while($hasil = mysqli_fetch_array($query))
                    {
                      echo "<option value='$hasil[id]'>$hasil[nama]</option>";
                    }
                    ?>
                  </select>
                  </div>
                <div class="form-group">
                  <label for="exampleSelectBorder">No HP</label>
                  <input type="text" maxlength="15" class="form-control" id="text" placeholder="Inputkan No HP" name="no_hp" id="alamat" required>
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
      <!-- Modal Edit -->
<div class="modal fade" id="modal-edit">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #FFDE21">
                <h4 class="modal-title"><i class="nav-icon fas fa-edit"></i><b>Edit Data Pembimbing</b></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="proses_edit.php" method="post">
                <div class="modal-body">
                    <!-- Hapus input disabled untuk ID, hanya menggunakan hidden -->
                    <input type="hidden" name="id" id="id"> <!-- Hidden field untuk id -->

                    <div class="form-group">
                        <input type="hidden" name="nipl" id="nipl">
                    </div>

                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" class="form-control" name="nama" id="nama" required>
                    </div>

                    <div class="form-group">
                        <label for="kode_dudi">DUDI</label>
                        <select class="custom-select form-control-border" name="dudi" id="kode_dudi">
                            <?php
                            // Query untuk mengambil data DUDI
                            $query = mysqli_query($koneksi, "SELECT * FROM tbl_dudi ORDER BY nama ASC");
                            while ($hasil = mysqli_fetch_array($query)) {
                                echo "<option value='{$hasil['id']}'>{$hasil['nama']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="no_hp">No HP</label>
                        <input type="text" class="form-control" name="no_hp" id="no_hp" required>
                    </div>
                </div>

                <div class="modal-footer pull-right">
                    <button type="submit" class="btn btn-warning" name="edit_dudi">Simpan</button>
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
                    Apakah anda yakin akan menghapus data ini <span id="data-id"></span> - <span id="data-NIPL"></span> ?
                </div>
            </div>
            <div class="modal-footer pull-right">
                <!-- Update this link to use the correct deletion script -->
                <a href="proses_hapus.php" id="hapus-link" class="btn btn-sm btn-danger"><i class="nav-icon fas fa-trash"></i> Hapus</a>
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
include '../footer.php';
?>
  <aside class="control-sidebar control-sidebar-dark">
  </aside>
</div>
<?php
include '../script.php';
?>
<script>
// Attach event listener to the delete button
function showModalHapus(id, NIPL) {
    document.getElementById('data-id').textContent = id;
    document.getElementById('data-NIPL').textContent = NIPL;
    document.getElementById('hapus-link').href = 'proses_hapus.php?NIPL=' + NIPL;
}
</script>
<script type="text/javascript">
  $('#modal-edit').on('show.bs.modal', function(e){
    var id = $(e.relatedTarget).data('id');
    var nipl = $(e.relatedTarget).data('nipl');
    var nama = $(e.relatedTarget).data('nama');
    var dudi = $(e.relatedTarget).data('dudi');
    var no_hp = $(e.relatedTarget).data('no_hp');

    $(e.currentTarget).find('input[name="id"]').val(id);
    $(e.currentTarget).find('input[name="nipl"]').val(nipl);
    $(e.currentTarget).find('input[name="nama"]').val(nama);
    $(e.currentTarget).find('select[name="dudi"]').val(dudi);
    $(e.currentTarget).find('input[name="no_hp"]').val(no_hp);
  })
</script>

</body>
</html>
