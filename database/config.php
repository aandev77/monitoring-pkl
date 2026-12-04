<?php
date_default_timezone_set('Asia/Jakarta');
session_start();
$koneksi=mysqli_connect('localhost','root','','db_monitoringpkl');
if(!$koneksi)
{
    "<script>  alert('Database ora konek son!')</script>";
}
?>