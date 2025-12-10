<?php
include '../../koneksi.php';

$pinjam_id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM pinjam WHERE pinjam_id='$pinjam_id'");
header("location: pinjam.php");
?>
