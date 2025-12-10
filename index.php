<!DOCTYPE html>
<html>
<head>
    <title> Sistem Informasi Rental Kendaraan RPL Skanega </title>
    <link rel = "stylesheet" type = "text/css" href = "assets/css/bootstrap.css">
    <script src = "assets/js/bootstrap.js"></script>
</head>

<body style = "background: #f0f0f0;">

    <div class = "container mt-5">
        <h2 class = "text-center mb-5"> SISTEM INFORMASI RENTAL KENDARAAN SKANEGA </h2>

        <div class = "row justify-content-center">
            <div class = "col-md-4">

                <?php
                if (isset($_GET['pesan'])) {
                    if ($_GET['pesan'] == 'gagal') {
                        echo "<div class='alert alert-danger'>Login Gagal! Username atau Password SALAH!</div>";
                    } elseif ($_GET['pesan'] == 'logout') {
                        echo "<div class='alert alert-info'>Anda telah berhasil logout</div>";
                    } elseif ($_GET['pesan'] == 'belum_login') {
                        echo "<div class='alert alert-danger'>Anda harus login untuk mengakses halaman admin!</div>";
                    }
                }
                ?>

                <form method = "post" action = "login.php">

                    <div class = "card shadow-sm">
                        <div class = "card-body">

                            <div class = "mb-3">
                                <label class = "form-label"> Username </label>
                                <input type = "text" class = "form-control" name = "username">
                            </div>

                            <div class = "mb-3">
                                <label class = "form-label"> Password </label>
                                <input type = "password" class = "form-control" name = "password">
                            </div>

                            <button type = "submit" class = "btn btn-primary w-100"> Log In </button>

                        </div>
                    </div>

                </form>

            </div>
        </div>
    </div>

</body>
</html>
