
<?php 
require_once '../database/config.php'; 
$halaman = 'admin_penempatansiswa'; 
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="utf-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1"> 
    <title>PKL Penempatan iswa</title> 
    <?php include '../header.php'; ?> 
</head> 
<body class="hold-transition sidebar-mini layout-fixed"> 
    <div class="wrapper"> 
        <!-- Preloader --> 
        <div class="preloader flex-column justify-content-center align-items-center"> 
            <img class="animation__shake" src="../asset_gambar/logo_aplikasi.png" alt="AdminLTELogo" height="60" width="60"> 
        </div> 
        <?php include '../navbar.php';
         include '../sidebar_admin.php'; ?> 
        </aside> 
        <div class="content-wrapper"> 
            <br> 
            <section class="content"> 
                <div class="container-fluid"> 
                    <div class="row"> 
                        <div class="col-lg-12"> 
                            <div class="card"> 
                                <div class="card-header" style="background-color: #FFDE21"> 
                                    <h5 class="judul-kartu"><i class="nav-icon fas fa-eye"></i> Detail</h5> 
                                </div> 
                                <div class="card-body"> 
                                    <div class="row"> 
                                         <a href="index.php" class="btn btn-sm btn-info"><i class="nav-icon fas fa-chevron-left"></i> Kembali</a>
                                         <br>
                                            <table id="example1" class="table table-bordered table-sm"> 
                                                <thead> 
                                                <?php 
                                                $id = @$_GET['id']; 

                                                // Query untuk mengambil data dari tbl_dudi berdasarkan kode_dudi
                                                $query_pnmptn = mysqli_query($koneksi, "SELECT * FROM tbl_penempatan WHERE id='$id'") or die(mysqli_error($koneksi)); 
                                                $data_penempatan = mysqli_fetch_assoc($query_pnmptn);
                                                ?> 
                                                </thead> 
                                                <tbody> 
                                                    <tr> 
                                                        <td style="width: 10%;">DUDI</td> 
                                                        <td style="width: 90%;"><?php
                                                        $DUDI = $data_penempatan['kode_dudi'];
                                                        $querydudi = mysqli_query($koneksi, "SELECT nama FROM tbl_dudi WHERE id='$DUDI'") or die (mysqli_error ($koneksi));
                                                        $cek = mysqli_fetch_array($querydudi);
                                                        echo $cek['nama'];
                                                        ?>
                                                          
                                                        </td> 
                                                    </tr> 
                                                    <tr> 
                                                        <td>Mulai</td> 
                                                        <td><?php 
                                                        $tglmulai = $data_penempatan['mulai'];
                                                        $newmulai = date('d F Y',strtotime($tglmulai));
                                                         ?>
                                                         <?=$newmulai;?>
                                                          
                                                        </td> 
                                                    </tr> 
                                                    <tr> 
                                                        <td>Selesai</td> 
                                                        <td><?php 
                                                        $tglselesai = $data_penempatan['selesai'];
                                                        $newselesai = date('d F Y',strtotime($tglselesai));
                                                         ?>
                                                           <?=$newselesai;?>
                                                         </td> 
                                                    </tr> 
                                                </tbody> 
                                            </table> 
                                        </div> 
                                    <br> 
                                    <button type="button" class="btn btn-sm btn-warning" style="background-color: #FFDE21" data-toggle="modal" data-target="#modal-tambah-data"><i class="nav-icon fas fa-download" ></i> Tambah Data</button>  
                                    <a href="atur_ulang.php?id=<?=$id;?>" class="btn btn-sm btn-danger" onclick="return confirm('Anda yakin akan menghapus data ini ?')"><i class="nav-icon fas fa-sync" ></i> Atur Ulang Data</a>
                                   
                                    <br><br>
                                    <div class="row"> 
                                            <table id="example1" class="table table-bordered  table-sm">
                                        <thead>
                                          
                                        </thead>
                                        <tbody>
                                          <tr> 
                                            <th><center>NIS</center></th> 
                                            <th><center>Nama</center></th>
                                            <th><center>Aksi</center></th> 
                                          </tr>
                                          <tr>
                                            <?php
                                          $query_siswa = mysqli_query($koneksi, "SELECT * FROM tbl_detail_penempatan WHERE id_penempatan='$id'") or die(mysqli_error($koneksi));
                                         $data_siswa=mysqli_num_rows($query_siswa);
                                          if($data_siswa>0){
                                          while($cek_siswa=mysqli_fetch_array($query_siswa)){
                                          ?>
                                            <th><?php echo $cek_siswa['NIS']; ?></th>
                                            <th>
                                              <?php
                                              $nis = $cek_siswa['NIS'];
                                              $ambil_siswa=mysqli_query($koneksi, "SELECT nama FROM tbl_siswa WHERE NIS='$nis'")or die (mysqli_error($koneksi));
                                              $data=mysqli_fetch_assoc($ambil_siswa);
                                              $nama =$data['nama'];
                                              ?>
                                              <?= $nama;?>
                                            </th>
                                            <th><center><a href="hapus_siswa.php?id=<?=$id;?>&nis=<?=$nis;?>" class="btn btn-xs btn-danger" onclick="return confirm(' Anda yakin akan menghapus data ini <?= $cek_siswa['NIS']; ?> ?')"><i class="nav-icon fas fa-trash" ></i></button></center></th>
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
                       
                    </div> 
                </div><!-- /.container-fluid --> 
            </section> 
        </div> 
        <?php include '../footer.php'; ?> 
        <aside class="control-sidebar control-sidebar-dark"> 
        </aside> 
    </div>
    <div class="modal fade" id="modal-tambah-data">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header" style="background-color: #FFDE21">
              <h4 class="modal-title"><i class="nav-icon fas fa-download"></i><b>Tambah Data</b></h4>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <form action="tambah_siswa.php?id=<?=$id;?>" method="post">
            <div class="modal-body">
              <div class="form-group">
                    <label for="exampleInputEmail1">Siswa</label>
                    <select class="custom-select form-control-border" name="dudi">
                    <?php
                    $query=mysqli_query ($koneksi,"SELECT * FROM tbl_siswa ORDER BY nama ASC")or die (mysqli_error($koneksi));
                    while($hasil = mysqli_fetch_array($query))
                    {
                      echo "<option value='$hasil[NIS]'>$hasil[NIS] - $hasil[nama]</option>";
                    }
                    ?>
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
                    Apakah anda yakin akan menghapus data ini <span id="data-NIS"></span> - <span id="data-nama"></span>?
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
    <?php include '../script.php'; ?>
    <script>
// Attach event listener to the delete button
function showModalHapus(NIS, nama) {
    document.getElementById('data-NIS').textContent = NIS;
    document.getElementById('data-nama').textContent = nama;
    document.getElementById('hapus-link').href = 'hapus.php?NIS=' + NIS;
}
</script> 
</body> 
</html>
