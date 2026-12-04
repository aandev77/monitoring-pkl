<?php
require_once '../database/config.php';

if (isset($_POST['edit_foto']) && isset($_FILES['foto'])) {
    $foto = $_FILES['foto'];
    
    // Memastikan tidak ada kesalahan dalam upload file
    if ($foto['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'foto/';
        $tmp_name = $foto['tmp_name'];
        $name = basename($foto['name']);
        $target_file = $upload_dir . $name;

        // Memindahkan file ke direktori tujuan
        if (move_uploaded_file($tmp_name, $target_file)) {
            // Update database dengan path file baru
            $query = "UPDATE tbl_pengguna SET foto = ? WHERE user = ?";
            if ($stmt = mysqli_prepare($koneksi, $query)) {
                mysqli_stmt_bind_param($stmt, "ss", $target_file, $_SESSION['user']);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                // Redirect setelah berhasil
                echo "<script>alert('Foto berhasil diunggah.'); window.location.href='index.php';</script>";
                
                exit();
            }
        } else {
            // Jika gagal memindahkan file, redirect dengan error
           echo "<script>alert('Gagal mengunggah foto.'); window.location.href='index.php';</script>";
           
            exit();
        }
    } else {
        // Menangani error upload lainnya
        echo "<script>alert('Terjadi kesalahan saat mengunggah foto.'); window.location.href='index.php';</script>";

        exit();
    }
} else {
    // Jika tidak ada file yang diupload, redirect dengan error
    echo "<script>alert('Tidak ada file yang di pilih.'); window.location.href='index.php';</script>";
    
    exit();
}
?>
