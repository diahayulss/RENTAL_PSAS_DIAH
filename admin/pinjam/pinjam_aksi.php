<?php
include '../../koneksi.php';

$pinjam_id       = isset($_POST['pinjam_id']) ? $_POST['pinjam_id'] : '';
$kendaraan_nomor = isset($_POST['kendaraan_nomor']) ? $_POST['kendaraan_nomor'] : '';
$user_id         = isset($_POST['user_id']) ? $_POST['user_id'] : '';
$tgl_pinjam      = isset($_POST['tgl_pinjam']) ? $_POST['tgl_pinjam'] : '';
$tgl_kembali     = isset($_POST['tgl_kembali']) ? $_POST['tgl_kembali'] : '';
$pinjam_status   = isset($_POST['pinjam_status']) ? $_POST['pinjam_status'] : '';

if ($kendaraan_nomor == '' || $user_id == '' || $tgl_pinjam == '' || $tgl_kembali == '') {
    die("GAGAL: Pastikan semua data terisi lengkap!");
}

$cek_user = mysqli_query($koneksi, "SELECT user_id FROM user WHERE user_id='$user_id'");
if (mysqli_num_rows($cek_user) == 0) {
    die("GAGAL: user_id ($user_id) tidak ditemukan di tabel user!");
}

$cek_kendaraan = mysqli_query($koneksi, "SELECT kendaraan_nomor FROM kendaraan WHERE kendaraan_nomor='$kendaraan_nomor'");
if (mysqli_num_rows($cek_kendaraan) == 0) {
    die("GAGAL: Nomor kendaraan ($kendaraan_nomor) tidak ada di tabel kendaraan!");
}

$query = "INSERT INTO pinjam 
(kendaraan_nomor, user_id, tgl_pinjam, tgl_kembali, pinjam_status)
VALUES 
('$kendaraan_nomor', '$user_id', '$tgl_pinjam', '$tgl_kembali', '$pinjam_status')";

if (!mysqli_query($koneksi, $query)) {
    die("QUERY ERROR: " . mysqli_error($koneksi));
}

header("location: pinjam.php");
exit();
?>
