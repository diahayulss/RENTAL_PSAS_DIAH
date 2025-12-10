<?php
include '../../koneksi.php';

if (!isset($_GET['id'])) {
    die("Error: ID tidak ditemukan");
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

$query = "
    UPDATE pinjam 
    SET pinjam_status = 'Batal' 
    WHERE pinjam_id = '$id'
";

$update = mysqli_query($koneksi, $query);

if (!$update) {
    die("Query Error: " . mysqli_error($koneksi));
}

header("location: pinjam.php");
exit();
?>
