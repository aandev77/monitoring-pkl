<?php
require_once '../database/config.php';
$halaman = 'siswa_dashboard';
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/");
    exit;
}
$nis=$_SESSION['user'];
$query = "SELECT foto FROM tbl_pengguna WHERE user = '$nis'";
$result = mysqli_query($koneksi, $query);
$row = mysqli_fetch_assoc($result);
$foto = !empty($row['foto']) ? $row['foto'] : 'foto/mentahan.png';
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
  <style>
        .container {
            display: flex;
            align-items: flex-start;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        td {
            padding: 8px;
            border: 1px solid #ddd;
        }
        .spaced-row {
            height: 30px; /* Adjust as needed for spacing */
        }
        /* Gambar di tengah */
        img {
        display: block;
        margin: 0 auto;
        width: 150px; 
        height: 150px; 
        border-radius: 50%;
        object-fit: cover;
    }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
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
         <div class="col-lg-6">
          
         <div class="card">
              <div class="card-header" style="background-color: #FFDE21">
                <h3 class="card-title"><i class="nav-icon fas fa-home"></i> Dashboard</h3>
              </div>
            <div class="card-body">
              <div class="row">
                <img src="<?= $foto; ?>" alt="Photo">
                </div>
                <br>
              <center>
              <button type="button" class="btn btn-info btn-xs" style="width: 15%;" data-toggle="modal" data-target="#modal-edit"
                            onclick="setEditData('<?= $foto; ?>')"><i class="nav-icon fas fa-edit" ></i>
                </center>
                <br>
              <br>
              <div class="row">
                <table>
                  <tbody>
                    <?php
                      $nis=$_SESSION['user'];
                      
                      // Cek apakah ada penempatan untuk siswa
                      $qr_ambil_idpenempatan = mysqli_query($koneksi, "SELECT * FROM tbl_detail_penempatan WHERE NIS='$nis'") or die(mysqli_error($koneksi));
                      $data = mysqli_fetch_assoc($qr_ambil_idpenempatan);

                      if ($data) {
                          // Jika ada penempatan, lanjutkan dengan mengambil data penempatan
                          $id_penempatan = $data['id_penempatan'];

                          $qr_ambil_datapenempatan = mysqli_query($koneksi, "SELECT * FROM tbl_penempatan WHERE id='$id_penempatan'") or die(mysqli_error($koneksi));
                          $data2 = mysqli_fetch_array($qr_ambil_datapenempatan);
                          $kode_dudi = $data2['kode_dudi'];
                          $kode_guru = $data2['kode_guru'];
                          $mulai = $data2['mulai'];
                          $newmulai = date('d F Y', strtotime($mulai));
                          $selesai = $data2['selesai'];
                          $newselesai = date('d F Y', strtotime($selesai));

                          // Ambil data DUDI
                          $qr_ambil_dudi = mysqli_query($koneksi, "SELECT nama FROM tbl_dudi WHERE id='$kode_dudi'") or die(mysqli_error($koneksi));
                          $data3 = mysqli_fetch_assoc($qr_ambil_dudi);
                          $nama = $data3['nama'];

                          // Ambil data Guru
                          $qr_ambil_guru = mysqli_query($koneksi, "SELECT nama FROM tbl_guru_pembingbing WHERE NIK='$kode_guru'") or die(mysqli_error($koneksi));
                          $data4 = mysqli_fetch_assoc($qr_ambil_guru);
                          $nama_guru = $data4['nama'];

                          // Ambil alamat DUDI
                          $qr_ambil_alamat = mysqli_query($koneksi, "SELECT alamat FROM tbl_dudi WHERE nama='$nama'") or die(mysqli_error($koneksi));
                          $data5 = mysqli_fetch_assoc($qr_ambil_alamat);
                          $alamat = $data5['alamat'];

                          // Tampilkan data lengkap
                          ?>
                            <tr>
                              <td style="width: 20%;">NIS</td>
                              <td style="width: 80%;"><b><?=$nis;?></b></td>
                            </tr>
                            <tr>
                              <td>Nama</td>
                              <td><b><?=$_SESSION['nama_pengguna'];?></b></td>
                            </tr>
                            <tr>
                              <td>DUDI</td>
                              <td><b><?=$nama;?></b></td>
                            </tr>
                            <tr>
                              <td>Alamat DUDI</td>
                              <td><b><?=$alamat;?></b></td>
                            </tr>
                            <tr>
                              <td>Guru Pembimbing</td>
                              <td><b><?=$nama_guru;?></b></td>
                            </tr>
                            <tr>
                              <td>Mulai</td>
                              <td><b><?=$newmulai;?></b></td>
                            </tr>
                            <tr>
                              <td>Selesai</td>
                              <td><b><?=$newselesai;?></b></td>
                            </tr>
                          <?php
                      } else {
                          // Jika tidak ada penempatan, tampilkan hanya NIS dan Nama
                          ?>
                            <tr>
                              <td style="width: 20%;">NIS</td>
                              <td style="width: 80%;"><b><?=$nis;?></b></td>
                            </tr>
                            <tr>
                              <td>Nama</td>
                              <td><b><?=$_SESSION['nama_pengguna'];?></b></td>
                            </tr>
                          <?php
                      }
                    ?>
                  </tbody>
                </table>
              </div>
              </div>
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
<div class="modal fade" id="modal-edit">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #FFDE21">
                <h4 class="modal-title"><i class="nav-icon fas fa-edit"></i><b>Edit Foto</b></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="update_foto.php" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit_bukti_foto">Foto</label>
                        <input type="file" class="form-control" name="foto" id="foto" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer pull-right">
                    <button type="submit" class="btn btn-warning" name="edit_foto">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
include '../script.php';
?>
<script>
  function setEditData(foto) {
    if (foto) {
        var currentPhotoPath = "foto/" + foto;
        document.getElementById('foto').setAttribute('data-current', currentPhotoPath);
    }
}
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
