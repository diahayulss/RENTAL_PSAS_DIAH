<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['user_status'] != 1) {
    header("location:../index.php?pesan=belum_login");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title> Admin - Sistem Informasi Rental Kendaraan </title>
    <link rel = "stylesheet" href = "../assets/css/bootstrap.min.css">
    <link rel = "stylesheet" href = "https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
</head>
<body class = "bg-light">

<nav class = "navbar navbar-expand-lg navbar-dark bg-dark">
    <div class = "container-fluid">
        <a class = "navbar-brand" href = "index.php"> Admin Rental </a>

        <button class = "navbar-toggler" type = "button" data-bs-toggle = "collapse" data-bs-target="#navbarNav">
            <span class = "navbar-toggler-icon"></span>
        </button>

        <div class = "collapse navbar-collapse" id = "navbarNav">
            <ul class = "navbar-nav me-auto">

                <li class = "nav-item">
                    <a class = "nav-link" href = "index.php">
                        <i class = "bi bi-house-door"></i> Dashboard </a>
                </li>

                <li class = "nav-item">
                    <a class = "nav-link" href = "kendaraan/kendaraan.php">
                        <i class = "bi bi-truck"></i> Kendaraan </a>
                </li>

                <li class = "nav-item">
                    <a class = "nav-link" href = "user/user.php">
                        <i class = "bi bi-person"></i> User </a>
                </li>

                <li class = "nav-item">
                    <a class = "nav-link" href ="pinjam/pinjam.php">
                        <i class = "bi bi-arrow-left-right"></i> Peminjaman </a>
                </li>

            </ul>

            <ul class = "navbar-nav ms-auto">
                <li class = "nav-item">
                    <span class = "navbar-text me-3"> Halo, <b><?= $_SESSION['username']; ?></b></span>
                </li>

                <li class = "nav-item">
                    <a class = "nav-link" href="../logout.php">
                        <i class = "bi bi-box-arrow-right"></i> Logout </a>
                </li>
            </ul>

        </div>
    </div>
</nav>

<script src = "../assets/js/bootstrap.bundle.min.js"></script>

</body>
</html>
 