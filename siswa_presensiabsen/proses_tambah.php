<?php
require_once '../database/config.php';

if (isset($_POST['tambah_presensi'])) {
    $nis = $_SESSION['user'];
    $tanggal = $_POST['tanggal'];

    $bukti_foto = $_FILES['bukti_foto']['name'];
    $tmp_name = $_FILES['bukti_foto']['tmp_name'];
    $upload_dir = "absensi/"; // Pastikan folder ini ada dan memiliki izin tulis
    $foto_path = $upload_dir . basename($bukti_foto);

    // Memastikan ekstensi file yang diupload
    $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
    $file_ext = strtolower(pathinfo($bukti_foto, PATHINFO_EXTENSION));

    if (in_array($file_ext, $allowed_ext)) {
        // Proses upload file ke server
        if (move_uploaded_file($tmp_name, $foto_path)) {

            // Fungsi untuk generate UUID v4
            function generate_uuid_v4() {
                $data = random_bytes(16);
                // Set the version to 0100
                $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
                // Set the variant to 10xx
                $data[8] = chr(ord($data[8]) & 0x3f | 0x80);
                return sprintf('%s-%s-%s-%s-%s',
                    bin2hex(substr($data, 0, 4)),
                    bin2hex(substr($data, 4, 2)),
                    bin2hex(substr($data, 6, 2)),
                    bin2hex(substr($data, 8, 2)),
                    bin2hex(substr($data, 10, 6))
                );
            }

            // Generate UUID untuk presensi
            $uuid = generate_uuid_v4();

            // Query untuk memasukkan data presensi ke database
            $query = "INSERT INTO tbl_presensi (id, nis, tgl, bukti_foto) VALUES 
                      ('$uuid', '$nis', '$tanggal', '$bukti_foto')";

            // Eksekusi query
            if (mysqli_query($koneksi, $query)) {
                echo "<script>alert('Data presensi berhasil ditambahkan!'); window.location.href = 'index.php';</script>";
            } else {
                echo "<script>alert('Gagal menyimpan data ke database.'); window.history.back();</script>";
            }
        } else {
            echo "<script>alert('Gagal meng-upload foto.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('File yang diupload tidak valid. Pastikan file gambar dengan ekstensi .jpg, .jpeg, .png, atau .gif.'); window.history.back();</script>";
    }
}
?>
