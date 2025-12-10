<?php
include '../../koneksi.php';

$kendaraan_nomor = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM pinjam WHERE kendaraan_nomor='$kendaraan_nomor'");
mysqli_query($koneksi, "DELETE FROM kendaraan WHERE kendaraan_nomor='$kendaraan_nomor'");
header("location: kendaraan.php");
exit();
?>
