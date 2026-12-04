<?php
require_once '../database/config.php';
$halaman = 'datagurupembingbing';
?>
            <?php
            if (isset($koneksi, $_POST['edit_guru'])) {
                $nik = trim(mysqli_real_escape_string($koneksi, $_POST['nik2']));
                $nama_edit = trim(mysqli_real_escape_string($koneksi, $_POST['nama']));
                $nohp_edit = trim(mysqli_real_escape_string($koneksi, $_POST['no_hp']));
                $alamat_edit = trim(mysqli_real_escape_string($koneksi, $_POST['alamat']));

                // Directly update the data without checking if the NIK exists
                $query_update = mysqli_query($koneksi, "UPDATE tbl_guru_pembingbing SET nama='$nama_edit', no_hp='$nohp_edit', alamat='$alamat_edit' WHERE NIK=$nik") or die(mysqli_error($koneksi));

                if (mysqli_affected_rows($koneksi) > 0) {
                    echo "<script>alert('Data berhasil diperbarui.')</script>";
                } else {
                    echo "<script>alert('Data tidak ditemukan atau tidak ada perubahan yang dilakukan.')</script>";
                }
                echo "<script>window.location='index.php'</script>";
            }
            ?>