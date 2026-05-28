<?php
include 'koneksi.php';

// Ambil data dari form
$kode_siswa = $_POST['kode_siswa'] ?? '';
$nama_siswa = $_POST['nama_siswa'] ?? '';
$alamat = $_POST['alamat'] ?? '';
$id_kota = $_POST['kota'] ?? '';
$id_kecamatan = $_POST['kecamatan'] ?? '';
$id_kelurahan = $_POST['kelurahan'] ?? '';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Proses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <?php
        if (!empty($kode_siswa) && !empty($nama_siswa) && !empty($alamat) && !empty($id_kota) && !empty($id_kecamatan) && !empty($id_kelurahan)) {
            // Sanitasi sederhana
            $kode_siswa = mysqli_real_escape_string($koneksi, $kode_siswa);
            $nama_siswa = mysqli_real_escape_string($koneksi, $nama_siswa);
            $alamat = mysqli_real_escape_string($koneksi, $alamat);
            
            $query = "INSERT INTO siswa (kode_siswa, nama_siswa, alamat, id_kota, id_kecamatan, id_kelurahan) 
                      VALUES ('$kode_siswa', '$nama_siswa', '$alamat', '$id_kota', '$id_kecamatan', '$id_kelurahan')";

            if (mysqli_query($koneksi, $query)) {
                echo '<div class="alert alert-success">Data siswa berhasil ditambahkan!</div>';
            } else {
                echo '<div class="alert alert-danger">Error: ' . mysqli_error($koneksi) . '</div>';
            }
        } else {
            echo '<div class="alert alert-warning">Semua field harus diisi!</div>';
        }

        mysqli_close($koneksi);
        ?>
        <a href="index.php" class="btn btn-secondary mt-3">Kembali ke Form</a>
    </div>
</body>
</html>
