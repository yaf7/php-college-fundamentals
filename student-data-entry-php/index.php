<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Siswa</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Form Input Siswa</h4>
                    </div>
                    <div class="card-body">
                        <form action="proses.php" method="post">
                            <div class="mb-3">
                                <label for="kode_siswa" class="form-label">Kode Siswa</label>
                                <input type="text" class="form-control" id="kode_siswa" name="kode_siswa" required>
                            </div>
                            <div class="mb-3">
                                <label for="nama_siswa" class="form-label">Nama Siswa</label>
                                <input type="text" class="form-control" id="nama_siswa" name="nama_siswa" required>
                            </div>
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="kota" class="form-label">Kota</label>
                                    <select class="form-select" id="kota" name="kota" required>
                                        <option value="">-- Pilih Kota --</option>
                                        <?php
                                        include 'koneksi.php';
                                        $result = mysqli_query($koneksi, "SELECT * FROM kota");
                                        while ($row = mysqli_fetch_assoc($result)) {
                                            echo "<option value='{$row['id_kota']}'>{$row['nama_kota']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="kecamatan" class="form-label">Kecamatan</label>
                                    <select class="form-select" id="kecamatan" name="kecamatan" required>
                                        <option value="">-- Pilih Kecamatan --</option>
                                    </select>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="kelurahan" class="form-label">Kelurahan</label>
                                    <select class="form-select" id="kelurahan" name="kelurahan" required>
                                        <option value="">-- Pilih Kelurahan --</option>
                                    </select>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">Submit Data</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JQuery dan Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    $(document).ready(function(){
        // Ketika kota dipilih
        $('#kota').change(function(){
            var id_kota = $(this).val();
            if (id_kota != "") {
                $.ajax({
                    url: "get_kecamatan.php",
                    method: "POST",
                    data: {id_kota: id_kota},
                    success: function(data) {
                        $('#kecamatan').html(data);
                        $('#kelurahan').html('<option value="">-- Pilih Kelurahan --</option>');
                    }
                });
            } else {
                $('#kecamatan').html('<option value="">-- Pilih Kecamatan --</option>');
                $('#kelurahan').html('<option value="">-- Pilih Kelurahan --</option>');
            }
        });

        // Ketika kecamatan dipilih
        $('#kecamatan').change(function(){
            var id_kecamatan = $(this).val();
            if (id_kecamatan != "") {
                $.ajax({
                    url: "get_kelurahan.php",
                    method: "POST",
                    data: {id_kecamatan: id_kecamatan},
                    success: function(data) {
                        $('#kelurahan').html(data);
                    }
                });
            } else {
                $('#kelurahan').html('<option value="">-- Pilih Kelurahan --</option>');
            }
        });
    });
    </script>
</body>
</html>
