<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$data = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password'");
$cek = mysqli_num_rows($data);

if ($cek > 0) {
    $d = mysqli_fetch_assoc($data);
    $_SESSION['username'] = $username;
    $_SESSION['user_status'] = $d['user_status']; 

    if ($d['user_status'] == 1) {
        header("location:admin/index.php");
    } else if ($d['user_status'] == 2) {
        header("location:user/index.php");
    } 
    else {
        header("location:index.php?pesan=akses_ditolak");
    }
} else {
    header("location:index.php?pesan=gagal");
}
?>