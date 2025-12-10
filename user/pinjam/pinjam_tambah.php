<?php include '../../koneksi.php'; ?>

<link rel = "stylesheet" href="../../assets/css/bootstrap.css">

<div class = "d-flex justify-content-center mt-5">
    <div class = "col-md-6 col-lg-4">

        <div class = "card shadow-sm" style = "background: #f0f7ff;">
            
            <div class = "card-header text-white text-center" 
                 style = "background:#74a9d8;">
                <h4 class = "mb-0"> Tambah Data Pinjam </h4>
            </div>

            <div class = "card-body">

                <form action = "pinjam_aksi.php" method = "POST">

                    <div class = "mb-3">
                        <label class = "form-label"> ID Pinjam </label>
                        <input type = "text" name = "pinjam_id" class = "form-control" required>
                    </div>

                    <div class = "mb-3">
                        <label class = "form-label"> Nomor Kendaraan </label>
                        <input type = "text" name = "kendaraan_nomor" class = "form-control" required>
                    </div>

                    <div class = "mb-3">
                        <label class = "form-label"> ID User </label>
                        <input type = "text" name = "user_id" class = "form-control" required>
                    </div>

                    <div class = "mb-3">
                        <label class = "form-label"> Tanggal Pinjam </label>
                        <input type = "date" name = "tgl_pinjam" class = "form-control" required>
                    </div>

                    <div class = "mb-3">
                        <label class = "form-label"> Tanggal Kembali </label>
                        <input type = "date" name = "tgl_kembali" class = "form-control" required>
                    </div>

                    <div class = "mb-3">
                        <label class = "form-label"> Status Pinjam </label>
                        <select name = "pinjam_status" class = "form-control" required>
                            <option value = "Dipinjam"> Dipinjam </option>
                            <option value = "Dikembalikan"> Dikembalikan </option>
                        </select>
                    </div>

                    <button class = "btn w-100 text-white mb-2" style = "background:#74a9d8;"> Simpan </button>

                    <a href = "pinjam.php" 
                       class = "btn w-100 text-white" style = "background:#6c757d;"> Kembali </a>

                </form>

            </div>
        </div>

    </div>
</div>
