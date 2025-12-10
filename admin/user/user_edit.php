<?php
include '../../koneksi.php';
$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM user WHERE user_id='$id'");
$d = mysqli_fetch_assoc($data);
?>

<link rel = "stylesheet" href = "../../assets/css/bootstrap.css">

<div class = "container mt-4">
    <h3 class = "mb-3"> Edit User </h3>

    <form method = "POST" action = "user_aksi.php">
        <input type = "hidden" name = "id" value = "<?= $d['user_id'] ?>">

        <div class = "mb-3">
            <label class = "form-label"> Nama </label>
            <input type = "text" name = "nama" value ="<?= $d['user_nama'] ?>" class = "form-control" required>
        </div>

        <div class = "mb-3">
            <label class = "form-label"> Alamat </label>
            <textarea name = "alamat" class = "form-control" required><?= $d['user_alamat'] ?></textarea>
        </div>

        <div class = "mb-3">
            <label class = "form-label"> Status </label>
            <select name = "status" class = "form-control" required>
                <option value = "1" <?= $d['user_status']==1?'selected':'' ?>> Admin </option>
                <option value = "0" <?= $d['user_status']==0?'selected':'' ?>> User </option>
            </select>
        </div>

        <button class = "btn btn-primary"> Update </button>
        <a href = "user.php" class = "btn btn-secondary"> Kembali </a>
    </form>
</div>
