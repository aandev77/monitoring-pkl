<?php
require_once '../database/config.php';
$halaman = 'guru_dashboard';
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/");
    exit;
}
$nik=$_SESSION['user'];
$query = "SELECT foto FROM tbl_pengguna WHERE user = '$nik'";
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
  <!-- Preloader -->
  <!-- <div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../asset_gambar/logo_aplikasi.png" alt="AdminLTELogo" height="60" width="60">
  </div> -->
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
                <div class="row">
           
                <table>
                  <tbody>
                    <?php
                      $nik=$_SESSION['user'];
                      

                      ?>
                    <tr>
                      <td style="width: 20%;">NIK</td>
                      <td style="width: 80%;"><b><?=$nik;?></b></td>
                    </tr>
                    <tr>
                      <td>Nama</td>
                      <td><b><?=$_SESSION['nama_pengguna'];?></b></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
        </div>
</div>          

        </div>
      </div><!-- /.container-fluid -->
    </section>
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
include '../footer.php'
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
