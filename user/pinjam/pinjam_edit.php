<?php
include '../../koneksi.php';

$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM pinjam WHERE pinjam_id = '$id'");
$d = mysqli_fetch_assoc($data);
?>

<link rel = "stylesheet" href="../../assets/css/bootstrap.css">

<div class = "container mt-4">
    <div class = "card">
        <div class = "card-body">
            <h3> Edit Data Pinjam </h3>

            <form action = "pinjam_aksi.php" method = "POST">

                <input type = "hidden" name = "id" value = "<?= $d['pinjam_id'] ?>">

                <div class = "mb-3">
                    <label class = "form-label"> ID Pinjam </label>
                    <input type = "text" name = "pinjam_id" class = "form-control" value = "<?= $d['pinjam_id'] ?>" required>
                </div>

                <div class = "mb-3">
                    <label class = "form-label"> Nomor Kendaraan </label>
                    <input type = "text" name = "kendaraan_nomor" class ="form-control" value = "<?= $d['kendaraan_nomor'] ?>" required>
                </div>

                <div class = "mb-3">
                    <label class = "form-label"> ID User </label>
                    <input type = "text" name = "user_id" class = "form-control" value = "<?= $d['user_id'] ?>" required>
                </div>

                <div class = "mb-3">
                    <label class = "form-label"> Tanggal Pinjam </label>
                    <input type = "date" name = "tgl_pinjam" class = "form-control" value = "<?= $d['tgl_pinjam'] ?>" required>
                </div>

                <div class = "mb-3">
                    <label class = "form-label"> Tanggal Kembali </label>
                    <input type = "date" name = "tgl_kembali" class = "form-control" value = "<?= $d['tgl_kembali'] ?>" required>
                </div>

                <div class = "mb-3">
                    <label class = "form-label"> Status Pinjam </label>
                    <select name = "pinjam_status" class = "form-control">
                        <option value = "Dipinjam" <?= $d['pinjam_status'] == "Dipinjam"?'selected':'' ?>> Dipinjam </option>
                        <option value = "Dikembalikan" <?= $d['pinjam_status'] == "Dikembalikan"?'selected':'' ?>> Dikembalikan </option>
                        <option value = "Batal" <?= $d['pinjam_status'] == "Batal"?'selected':'' ?>> Batal </option>
                    </select>
                </div>

                <button type = "submit" class = "btn btn-warning"> Update </button>
                <a href =" pinjam.php" class = "btn btn-secondary"> Kembali </a>

            </form>

        </div>
    </div>
</div>
 