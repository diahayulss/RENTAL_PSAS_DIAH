<?php
include '../../koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM pinjam");
?>

<link rel = "stylesheet" href = "../../assets/css/bootstrap.css">

<div class = "container mt-4">

    <a href = "pinjam_tambah.php" class = "btn btn-primary"> + Tambah Peminjaman </a>
    <br><br>

    <div class = "card shadow-sm">
        <div class = "card-body">
            <h3 class = "mb-3"> Data Pinjam </h3>

            <div class = "table-responsive">
                <table class = "table table-bordered table-striped">
                    <thead class = "table-primary">
                        <tr>
                            <th> No </th>
                            <th> ID Pinjam </th>
                            <th> Nomor Kendaraan </th>
                            <th> User ID </th>
                            <th> Tanggal Pinjam </th>
                            <th> Status Pinjam </th>
                            <th> Aksi </th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;
                        while ($d = mysqli_fetch_array($data)) { ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $d['pinjam_id'] ?></td>
                                <td><?= $d['kendaraan_nomor'] ?></td>
                                <td><?= $d['user_id'] ?></td>
                                <td><?= $d['tgl_pinjam'] ?></td>
                                <td><?= $d['pinjam_status'] ?></td>

                                <td>
                                    <a href = "pinjam_edit.php?id=<?= $d['pinjam_id'] ?>" 
                                        class = "btn btn-warning btn-sm"> Edit </a>

                                    <a href = "pinjam_hapus.php?id=<?= $d['pinjam_id'] ?>" 
                                        class = "btn btn-danger btn-sm"
                                        onclick = "return confirm('Yakin ingin menghapus data ini?');">
                                        Hapus
                                    </a>

                                    <a href = "pinjam_batal.php?id=<?= $d['pinjam_id'] ?>" 
                                        class = "btn btn-secondary btn-sm"
                                        onclick = "return confirm('Batalkan peminjaman ini?');">
                                        Batal
                                    </a>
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
