<?php
include '../../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM kendaraan WHERE kendaraan_nomor = '$id'");
$d = mysqli_fetch_assoc($data);
?>

<link rel = "stylesheet" href = "../../assets/css/bootstrap.css">

<div class = "d-flex justify-content-center mt-5">
    <div class = "col-md-6 col-lg-4">

        <div class = "card shadow-sm">
            <div class = "card-header bg-warning text-white text-center">
                <h4 class = "mb-0"> Edit Kendaraan </h4>
            </div>

            <div class = "card-body">

                <form method = "post" action = "kendaraan_aksi.php">

                    <input type = "hidden" name = "kendaraan_nomor" value = "<?= $d['kendaraan_nomor'] ?>">

                    <div class = "mb-3">
                        <label class = "form-label"> Nomor Kendaraan </label>
                        <input type = "text" name = "kendaraan_nomor" class = "form-control" value = "<?= $d['kendaraan_nomor'] ?>" required>
                    </div>

                    <div class = "mb-3">
                        <label class = "form-label"> Nama Kendaraan </label>
                        <input type = "text" name = "kendaraan_nama" class = "form-control" value  ="<?= $d['kendaraan_nama'] ?>" required>
                    </div>

                    <div class = "mb-3">
                        <label class = "form-label"> Tipe Kendaraan </label>
                        <input type = "text" name = "kendaraan_tipe" class = "form-control" value = "<?= $d['kendaraan_tipe'] ?>" required>
                    </div>

                    <div class = "mb-3">
                        <label class = "form-label"> Harga Perhari </label>
                        <input type = "number" name = "kendaraan_harga_perhari" class = "form-control" value = "<?= $d['kendaraan_harga_perhari'] ?>" required>
                    </div>

                    <button type = "submit" class = "btn btn-warning w-100"> Update </button>
                </form>

            </div>
        </div>

    </div>
</div>
