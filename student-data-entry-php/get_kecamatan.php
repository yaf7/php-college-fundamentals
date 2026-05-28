<?php
include 'koneksi.php';

$id_kota = isset($_POST['id_kota']) ? mysqli_real_escape_string($koneksi, $_POST['id_kota']) : '';

if($id_kota) {
    $result = mysqli_query($koneksi, "SELECT * FROM kecamatan WHERE id_kota = '$id_kota'");
    echo '<option value="">-- Pilih Kecamatan --</option>';
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<option value='{$row['id_kecamatan']}'>{$row['nama_kecamatan']}</option>";
    }
}
?>
