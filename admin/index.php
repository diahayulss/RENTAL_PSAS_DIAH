<?php
    include 'header.php';
    include '../koneksi.php';

    if (!isset($_SESSION['username']) || $_SESSION['user_status'] != 1) {
        header("location:../index.php?pesan=belum_login");
        exit();
    }
?>

<div class = "container my-4">

    <div class = "alert alert-info text-center">
        <h4 class = "mb-0"><b> Selamat Datang! </b> Sistem Informasi Rental Kendaraan </h4>
    </div>

    <div class = "card mb-4">
        <div class = "card-header">
            <h4 class = "mb-0"> Dashboard </h4>
        </div>

        <div class = "card-body">
            <div class = "row g-3">

                <div class = "col-md-3">
                    <div class = "card border-primary">
                        <div class = "card-body">
                            <h1>
                                <i class = "bi bi-car-front"></i>
                                <span class = "float-end">
                                    <?php
                                        $kendaraan = mysqli_query($koneksi, "SELECT * FROM kendaraan");
                                        echo mysqli_num_rows($kendaraan);
                                    ?>
                                </span>
                            </h1>
                            <small class = "text-muted"> Jumlah Kendaraan </small>
                        </div>
                    </div>
                </div>

                <div class = "col-md-3">
                    <div class = "card border-warning">
                        <div class = "card-body">
                            <h1>
                                <i class = "bi bi-arrow-repeat"></i>
                                <span class = "float-end">
                                    <?php
                                        $pinjam_aktif = mysqli_query($koneksi, "SELECT * FROM pinjam WHERE pinjam_status='1'");
                                        echo mysqli_num_rows($pinjam_aktif);
                                    ?>
                                </span>
                            </h1>
                            <small class = "text-muted"> Kendaraan Dipinjam </small>
                        </div>
                    </div>
                </div>

                <div class = "col-md-3">
                    <div class = "card border-info">
                        <div class = "card-body">
                            <h1>
                                <i class = "bi bi-check-circle"></i>
                                <span class = "float-end">
                                    <?php
                                        $pinjam_kembali = mysqli_query($koneksi, "SELECT * FROM pinjam WHERE pinjam_status='2'");
                                        echo mysqli_num_rows($pinjam_kembali);
                                    ?>
                                </span>
                            </h1>
                            <small class = "text-muted"> Kendaraan Dikembalikan </small>
                        </div>
                    </div>
                </div>

                <div class = "col-md-3">
                    <div class = "card border-success">
                        <div class = "card-body">
                            <h1>
                                <i class = "bi bi-people"></i>
                                <span class = "float-end">
                                    <?php
                                        $user = mysqli_query($koneksi, "SELECT * FROM user");
                                        echo mysqli_num_rows($user);
                                    ?>
                                </span>
                            </h1>
                            <small class = "text-muted"> Total User Terdaftar </small>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class = "card mb-4">
        <div class = "card-header">
            <h4 class = "mb-0"> Riwayat Peminjaman Terakhir </h4>
        </div>

        <div class = "card-body">
            <table class = "table table-bordered table-striped">
                <tr>
                    <th width = "1%"> No </th>
                    <th> ID Pinjam </th>
                    <th> Kendaraan </th>
                    <th> User </th>
                    <th> Tgl. Pinjam </th>
                    <th> Tgl. Kembali </th>
                    <th> Status </th>
                </tr>

                <?php
                $data = mysqli_query($koneksi,
                    "SELECT * FROM pinjam JOIN user ON pinjam.user_id = user.user_id JOIN kendaraan ON pinjam.kendaraan_nomor = kendaraan.kendaraan_nomor ORDER BY pinjam_id DESC LIMIT 10");
                $no = 1;
                while ($d = mysqli_fetch_array($data)) {
                ?>

                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d['pinjam_id']; ?></td>
                    <td><?= $d['kendaraan_nama']; ?> (<?= $d['kendaraan_nomor']; ?>)</td>
                    <td><?= $d['user_nama']; ?></td>
                    <td><?= $d['tgl_pinjam']; ?></td>
                    <td><?= $d['tgl_kembali']; ?></td>

                    <td>
                        <?php if ($d['pinjam_status'] == '1') { ?>
                            <span class="badge bg-warning text-dark"> Dipinjam </span>
                        <?php } elseif ($d['pinjam_status'] == '2') { ?>
                            <span class="badge bg-success"> Dikembalikan </span>
                        <?php } ?>
                    </td>
                </tr>

                <?php } ?>

            </table>
        </div>
    </div>

</div>
