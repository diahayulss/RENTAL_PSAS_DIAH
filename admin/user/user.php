<?php
include '../../koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM user");
?>

<link rel = "stylesheet" href = "../../assets/css/bootstrap.css">

<div class = "container mt-4">
    
    <a href = "user_tambah.php" class = "btn btn-primary mb-3"> + Tambah User </a>

    <div class = "card">
        <div class = "card-body">
            <h3 class = "mb-4"> Data User </h3>

            <table class = "table table-bordered table-striped table-hover">
                <thead style = "background:#d2e3ff;">
                    <tr>
                        <th width = "50"> No </th>
                        <th> Nama </th>
                        <th> Alamat </th>
                        <th> Status </th>
                        <th width = "150"> Aksi </th>
                    </tr>
                </thead>

                <tbody>
                    <?php 
                    $no = 1;
                    while ($d = mysqli_fetch_array($data)) {
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $d['user_nama'] ?></td>
                        <td><?= $d['user_alamat'] ?></td>
                        <td>
                            <span class = "badge bg-<?= $d['user_status'] == 1 ? 'success' : 'secondary' ?>"><?= $d['user_status'] == 1 ? 'Admin' : 'User' ?></span>
                        </td>
                        <td>
                            <a href = "user_edit.php?id=<?= $d['user_id'] ?>" class = "btn btn-warning btn-sm"> Edit </a>

                            <a href = "user_hapus.php?id=<?= $d['user_id'] ?>" class = "btn btn-danger btn-sm"
                               onclick="return confirm('Yakin ingin menghapus data ini?')"> Hapus </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>

            </table>

        </div>
    </div>
    
</div>
