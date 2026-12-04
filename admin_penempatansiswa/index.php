<?php
require_once '../database/config.php';
$halaman = 'admin_penempatansiswa';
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
                <h3 class="card-title"><i class="nav-icon fas fa-school"></i> Penempatan Siswa</h3>
              </div>

              <div class="card-body">
                <?php
                $query_pgl_penempatan = mysqli_query($koneksi, "SELECT id FROM tbl_penempatan") or die (mysqli_error($koneksi));
                $jumlah_penempatan=mysqli_num_rows($query_pgl_penempatan);
                $data_penempatan=mysqli_fetch_array($query_pgl_penempatan);
                ?>
                <button type="button" class="btn btn-sm btn-warning" style="background-color: #FFDE21" data-toggle="modal" data-target="#modal-tambah-data"><i class="nav-icon fas fa-download" ></i> Tambah Data</button>

                <button class="btn btn-sm btn-danger" style="background-color: #8B0000" onclick="('<?= $data_penempatan['id']; ?>')" data-toggle="modal" data-target="#modal-reset"><i class="nav-icon fas fa-sync" ></i> Reset Data</button>

                <a href="export.php" class="btn btn-sm btn-success" ><i class="nav-icon fas fa-file-excel" ></i> Export Excel</a>

                <a href="export_pdf2.php" class="btn btn-sm btn-danger"><i class="nav-icon fas fa-file-pdf"></i> Export Pdf</a>
                
                <?php
                $sql = "SELECT 
                          p.id AS id, 
                          p.kode_dudi,
                          p.kode_guru, 
                          p.mulai AS mulai, 
                          p.selesai AS selesai, 
                          COALESCE(COUNT(dp.nis), 0) AS jumlah_siswa
                        FROM 
                          tbl_penempatan p
                        LEFT JOIN 
                          tbl_detail_penempatan dp ON p.id = dp.id_penempatan
                        GROUP BY 
                          p.id, p.kode_dudi, p.kode_guru, p.mulai, p.selesai";

                $query_pgl_penempatan = $koneksi->query($sql);
                ?>

                <table id="example1" class="table table-bordered table-striped table-sm">
                <thead>
                  <tr>
                    <th><center>No</center></th>
                    <th><center>DUDI</center></th>
                    <th><center>Guru</center></th>
                    <th><center>Mulai</center></th>
                    <th><center>Selesai</center></th>
                    <th><center>Jumlah Siswa</center></th>
                    <th style="width: 15%;"><center>Aksi</center></th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  if ($query_pgl_penempatan->num_rows > 0) {
                      $no = 1; 
                      while ($data_penempatan = $query_pgl_penempatan->fetch_assoc()) {
                        $id =$data_penempatan['id'];
                          ?>
                          <tr>
                              <td><?=$no++;?></td>
                              <td>
                                <?php
                                $DUDI = $data_penempatan['kode_dudi'];
                                $querydudi = mysqli_query($koneksi, "SELECT nama FROM tbl_dudi WHERE id='$DUDI'") or die (mysqli_error ($koneksi));
                                $cek = mysqli_fetch_array($querydudi);
                                echo $cek['nama'];
                                ?>
                              </td>
                              <td>
                                <?php
                                $GURU = $data_penempatan['kode_guru'];
                                $queryguru = mysqli_query($koneksi, "SELECT nama FROM tbl_guru_pembingbing WHERE NIK='$GURU'") or die (mysqli_error ($koneksi));
                                $chek = mysqli_fetch_array($queryguru);
                                echo $chek['nama'];
                                ?>
                              </td>
                              <td><?php 
                              $tglmulai = $data_penempatan['mulai'];
                              $newmulai = date('d F Y',strtotime($tglmulai));
                              ?>
                              <?=$newmulai;?></td>
                              </td>
                              <td><?php 
                              $tglselesai = $data_penempatan['selesai'];
                              $newselesai = date('d F Y',strtotime($tglselesai));
                              ?>
                              <?=$newselesai;?></td>
                              <td><?=$data_penempatan['jumlah_siswa'];?></td>
                              <td>
                                <center>
                                  <a href="export_pdf.php?id=<?=$data_penempatan['id'];?>" class="btn btn-xs btn-danger"><i class="nav-icon fas fa-file-pdf"></i> Pdf</a>
                                  
                                  <a href="detail.php?id=<?=$data_penempatan['id'];?>" class="btn btn-xs btn-primary"><i class="nav-icon fas fa-eye"></i> Detail</a>

                                  <button type="button" class="btn btn-xs btn-info" data-toggle="modal" data-target="#modal-edit" 
                                      data-id="<?= $data_penempatan['id']; ?>" 
                                      data-dudi="<?= $cek['nama']; ?>"
                                      data-guru="<?= $chek['nama']; ?>"
                                      data-mulai="<?= $data_penempatan['mulai']; ?>" 
                                      data-selesai="<?= $data_penempatan['selesai']; ?>"
                                      onclick="setEditData('<?= $data_penempatan['id']; ?>', '<?= $cek['nama']; ?>', '<?= $chek['nama']; ?>', '<?= $data_penempatan['mulai']; ?>', '<?= $data_penempatan['selesai']; ?>')">
                                      <i class="nav-icon fas fa-edit"></i> 
                                  </button>


                                  <?php
                                  $pgl_detail = mysqli_query($koneksi, "SELECT * FROM tbl_detail_penempatan WHERE id_penempatan='$id'")or die(mysqli_error($koneksi));
                                    $nilai_kembali=mysqli_num_rows($pgl_detail);
                                    if($nilai_kembali==0){
                                      ?>
                                  <button class="btn btn-xs btn-danger" onclick="showModalHapus('<?= $data_penempatan['id']; ?>')" data-toggle="modal" data-target="#modal-hapus"><i class="nav-icon fas fa-trash" ></i></button>
                                  <?php
                                }
                                  ?>
                                </center>
                              </td>
                          </tr>
                          <?php
                      }
                  } else {
                      echo "<tr><td colspan='6'><center>Tidak ada data</center></td></tr>";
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
              <h4 class="modal-title"><i class="nav-icon fas fa-download"></i><b>Tambah Data Penempatan</b></h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="proses_tambah.php" method="post">
            <div class="modal-body">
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
                    <label for="exampleInputEmail1">Guru Pembimbing</label>
                    <select class="custom-select form-control-border" name="guru">
                    <?php
                    $query1=mysqli_query ($koneksi,"SELECT * FROM tbl_guru_pembingbing ORDER BY nama ASC")or die (mysqli_error($koneksi));
                    while($hasil1 = mysqli_fetch_array($query1))
                    {
                      echo "<option value='$hasil1[NIK]'>$hasil1[nama]</option>";
                    }
                    ?>
                  </select>
                  </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Mulai</label>
                    <input type="date" class="form-control" name="mulai" required>
                  </div>
                <div class="form-group">
                    <label for="exampleInputEmail1">Selesai</label>
                    <input type="date" class="form-control" name="selesai" required>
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
    <!-- Modal for Edit -->
<div class="modal fade" id="modal-edit">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #FFDE21">
                <h4 class="modal-title"><i class="nav-icon fas fa-edit"></i><b>Edit Data Penempatan Siswa</b></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="proses_edit.php" method="post">
                <div class="modal-body">
                    <!-- Input Hidden untuk ID -->
                    <input type="hidden" name="id" id="id-edit"> <!-- Use unique ID 'id-edit' -->

                    <!-- DUDI Select -->
                    <div class="form-group">
                        <label for="dudi">DUDI</label>
                        <select class="custom-select form-control-border" name="dudi" id="edit_dudi" required> <!-- Use unique ID 'edit_dudi' -->
                            <?php
                            // Get all DUDI
                            $query = mysqli_query($koneksi, "SELECT * FROM tbl_dudi ORDER BY nama ASC");
                            while ($hasil = mysqli_fetch_array($query)) {
                                echo "<option value='$hasil[id]'>$hasil[nama]</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Guru Pembimbing Select -->
                    <div class="form-group">
                        <label for="guru">Guru Pembimbing</label>
                        <select class="custom-select form-control-border" name="guru" id="edit_guru" required> <!-- Use unique ID 'edit_guru' -->
                            <?php
                            // Get all Guru Pembimbing
                            $query1 = mysqli_query($koneksi, "SELECT * FROM tbl_guru_pembingbing ORDER BY nama ASC");
                            while ($hasil1 = mysqli_fetch_array($query1)) {
                                echo "<option value='$hasil1[NIK]'>$hasil1[nama]</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <!-- Mulai Date -->
                    <div class="form-group">
                        <label for="mulai">Mulai</label>
                        <input type="date" class="form-control" name="mulai" id="edit_mulai" required> <!-- Use unique ID 'edit_mulai' -->
                    </div>

                    <!-- Selesai Date -->
                    <div class="form-group">
                        <label for="selesai">Selesai</label>
                        <input type="date" class="form-control" name="selesai" id="edit_selesai" required> <!-- Use unique ID 'edit_selesai' -->
                    </div>
                </div>
                <div class="modal-footer pull-right">
                    <button type="submit" class="btn btn-info" name="edit_penempatan">Edit</button>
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
                    Apakah anda yakin akan menghapus data ini <span id="data-id"></span>?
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
                          <p id="id">Apakah anda yakin akan menghapus semua data ?</p>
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
function showModalHapus(id) {
    document.getElementById('data-id').textContent = id;
    document.getElementById('hapus-link').href = 'proses_hapus.php?id=' + id;
}
</script>
<script type="text/javascript">
  function setEditData(id, dudi, guru, mulai, selesai) {
    console.log(id + "|" + dudi + "|" + guru + "|" + mulai + "|" + selesai);

    // Masukkan ID ke dalam hidden input
    document.getElementById('id-edit').value = id; // Changed to 'id-edit'

    // Masukkan nilai lainnya ke form
    document.getElementById('edit_dudi').value = dudi; // Use a unique ID for DUDI
    document.getElementById('edit_guru').value = guru; // Use a unique ID for Guru
    document.getElementById('edit_mulai').value = convertDatetimeToDate(mulai); // Ensure date format conversion
    document.getElementById('edit_selesai').value = convertDatetimeToDate(selesai); // Ensure date format conversion
}

function convertDatetimeToDate(datetime) {
    var date = new Date(datetime);

    var year = date.getFullYear();
    var month = ("0" + (date.getMonth() + 1)).slice(-2); // Add leading zero if necessary
    var day = ("0" + date.getDate()).slice(-2); // Add leading zero if necessary

    var formattedDate = year + "-" + month + "-" + day;
    return formattedDate;
}
</script>



</body>
</html>
