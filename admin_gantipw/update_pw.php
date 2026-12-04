<?php
require_once '../database/config.php';
$user =trim(mysqli_real_escape_string($koneksi ,$_POST['user']));
$pw_lama =md5(trim(mysqli_real_escape_string($koneksi ,$_POST['pw_lama'])));
$pw_baru =md5(trim(mysqli_real_escape_string($koneksi ,$_POST['pw_baru'])));

$query_cek=mysqli_query($koneksi ,"SELECT password FROM tbl_pengguna WHERE user='$user'")or die (mysqli_error($koneksi));
$data=mysqli_fetch_assoc($query_cek);
$pw_user=$data['password'];
if($pw_lama==$pw_user){
	mysqli_query($koneksi ,"UPDATE tbl_pengguna SET password='$pw_baru' WHERE user='$user'")or die (mysqli_error($koneksi));
	echo "<script>alert('Password berhasil diubah!')</script>";
	echo "<script>window.location='../auth/logout.php'</script>";
}else{
	echo "<script>alert('Password lama salah!')</script>";
	echo "<script>window.location='../gantipw_admin'</script>";
}
?>