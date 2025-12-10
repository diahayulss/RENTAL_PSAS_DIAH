<link rel = "stylesheet" href = "../../assets/css/bootstrap.css">

<div class = "d-flex justify-content-center mt-5">
    <div class = "col-md-6 col-lg-4">

        <div class = "card shadow-sm" style = "border: 1px solid #bcd4e6;">
            <div class = "card-header text-white" style = "background-color: #6fa8dc;">
                <h4 class = "mb-0 text-center"> Tambah Kendaraan </h4>
            </div>

            <div class = "card-body" style = "background-color: #f2f7fb;">

                <form method = "post" action = "kendaraan_aksi.php">

                    <div class = "mb-3">
                        <label class = "form-label"> Nomor Kendaraan </label>
                        <input type = "text" name = "kendaraan_nomor" class = "form-control" required>
                    </div>

                    <div class = "mb-3">
                        <label class = "form-label"> Nama Kendaraan </label>
                        <input type = "text" name = "kendaraan_nama" class = "form-control" required>
                    </div>

                    <div class = "mb-3">
                        <label class = "form-label"> Tipe Kendaraan </label>
                        <input type = "text" name = "kendaraan_tipe" class = "form-control" required>
                    </div>

                    <div class = "mb-3">
                        <label class = "form-label"> Harga Perhari </label>
                        <input type = "text" name = "kendaraan_harga_perhari" class = "form-control" required>
                    </div>

                    <button type = "submit" 
                        class = "btn w-100 text-white mb-2"
                        style = "background-color: #6fa8dc;">
                        Simpan
                    </button>

                    <a href = "kendaraan.php" 
                        class = "btn w-100 text-white"
                        style = "background-color: #6c757d;">
                        Kembali
                    </a>

                </form>

            </div>
        </div>

    </div>
</div>
