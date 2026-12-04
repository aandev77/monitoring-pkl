<?php
require_once '../database/config.php';

if (isset($_POST['edit_aduan'])) {
    // Get the form data
    $id_aduan = $_POST['id_aduan'];
    $tanggal = $_POST['tanggal'];
    $catatan = $_POST['catatan'];

    // Update query
    $query = "UPDATE tbl_aduan SET tgl='$tanggal', catatan='$catatan' WHERE id='$id_aduan'";

    if (mysqli_query($koneksi, $query)) {
        // Success: Redirect with a success message
        echo "<script>
                alert('Data Aduan berhasil diperbarui!');
                window.location.href = 'index.php';  // Redirect to index.php
              </script>";
    } else {
        // Error: Handle the error and show an error message
        echo "<script>
                alert('Terjadi kesalahan saat memperbarui data.');
                window.history.back();  // Go back to the previous page
              </script>";
    }
}
?>
