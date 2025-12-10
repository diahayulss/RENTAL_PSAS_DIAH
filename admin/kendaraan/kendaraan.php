<?php
include '../../koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM kendaraan");
?>

<link rel = "stylesheet" href = "../../assets/css/bootstrap.css">

<div class = "container mt-4">

    <a href = "kendaraan_tambah.php" class = "btn btn-primary mb-3"> + Tambah Kendaraan </a>

    <div class = "card shadow-sm">
        <div class = "card-body">
            <h3 class = "mb-3"> Data Kendaraan </h3>

            <div class = "table-responsive">
                <table class = "table table-bordered table-striped">
                    <thead class = "table-primary">
                        <tr>
                            <th> No </th>
                            <th> Nomor Kendaraan </th>
                            <th> Nama Kendaraan </th>
                            <th> Tipe </th>
                            <th> Harga Perhari </th>
                            <th width = "18%"> Aksi </th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php 
                        $no = 1;
                        while ($d = mysqli_fetch_array($data)) { ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $d['kendaraan_nomor'] ?></td>
                            <td><?= $d['kendaraan_nama'] ?></td>
                            <td><?= $d['kendaraan_tipe'] ?></td>
                            <td><?= number_format($d['kendaraan_harga_perhari']) ?></td>
                            <td>
                                <a href = "kendaraan_edit.php?id=<?= $d['kendaraan_nomor'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href = "kendaraan_hapus.php?id=<?= $d['kendaraan_nomor'] ?>" 
                                   class = "btn btn-danger btn-sm" onclick = "return confirm('Yakin ingin menghapus?')"> Hapus </a>
                            </td>
                        </tr>
                        <?php 
                        } 
                        ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>

</div>
