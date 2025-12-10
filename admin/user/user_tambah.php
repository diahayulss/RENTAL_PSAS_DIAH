<?php include '../../koneksi.php'; ?>

<link rel = "stylesheet" href = "../../assets/css/bootstrap.css">

<div class = "d-flex justify-content-center mt-5">
    <div class = "col-md-6 col-lg-4">

        <div class = "card shadow-sm" style = "background: #f0f7ff;">
            
            <div class = "card-header text-white text-center" style = "background:#74a9d8;">
                <h4 class = "mb-0"> Tambah User </h4>
            </div>

            <div class = "card-body">

                <form method = "POST" action = "user_aksi.php">

                    <div class = "mb-3">
                        <label class = "form-label"> User ID </label>
                        <input type = "text" name = "user_id" class = "form-control" required>
                    </div>

                    <div class = "mb-3">
                        <label class = "form-label"> Username </label>
                        <input type = "text" name = "username" class = "form-control" required>
                    </div>

                    <div class = "mb-3">
                        <label class = "form-label"> Password </label>
                        <input type = "password" name = "password" class = "form-control" required>
                    </div>

                    <div class = "mb-3">
                        <label class = "form-label"> Nama User </label>
                        <input type = "text" name = "user_nama" class = "form-control" required>
                    </div>

                    <div class = "mb-3">
                        <label class = "form-label"> Alamat User </label>
                        <textarea name = "user_alamat" class = "form-control" required></textarea>
                    </div>

                    <div class = "mb-3">
                        <label class = "form-label"> Status User </label>
                        <select name = "user_status" class = "form-control" required>
                            <option value = "1"> Admin </option>
                            <option value = "0"> User </option>
                        </select>
                    </div>

                    <button class = "btn w-100 text-white mb-2" style = "background:#74a9d8;"> Simpan </button>

                    <a href = "user.php" 
                       class = "btn w-100 text-white" 
                       style = "background:#6c757d;"> Kembali </a>

                </form>

            </div>
        </div>

    </div>
</div>
