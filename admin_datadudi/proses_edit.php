<?php
require_once '../database/config.php';
$halaman = 'admin_datadudi';
?>

            <?php
            if (isset($koneksi, $_POST['edit_dudi'])) {
                $id = trim(mysqli_real_escape_string($koneksi, $_POST['id2']));
                $nama_edit = trim(mysqli_real_escape_string($koneksi, $_POST['nama']));
                $pimpinan_edit = trim(mysqli_real_escape_string($koneksi, $_POST['pimpinan']));
                $alamat_edit = trim(mysqli_real_escape_string($koneksi, $_POST['alamat']));
                $kontak_edit = trim(mysqli_real_escape_string($koneksi, $_POST['kontak']));

                // Directly update the data without checking if the NIK exists
                $query_update = mysqli_query($koneksi, "UPDATE tbl_dudi SET nama='$nama_edit', pimpinan='$pimpinan_edit', alamat='$alamat_edit', kontak='$kontak_edit' WHERE id=$id") or die(mysqli_error($koneksi));

                if (mysqli_affected_rows($koneksi) > 0) {
                    echo "<script>alert('Data berhasil diperbarui.')</script>";
                } else {
                    echo "<script>alert('Data tidak ditemukan atau tidak ada perubahan yang dilakukan.')</script>";
                }
                echo "<script>window.location='index.php'</script>";
            }
            ?>
