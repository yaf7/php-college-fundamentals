<?php
include 'koneksi.php';

$id_kecamatan = isset($_POST['id_kecamatan']) ? mysqli_real_escape_string($koneksi, $_POST['id_kecamatan']) : '';

if($id_kecamatan) {
    $result = mysqli_query($koneksi, "SELECT * FROM kelurahan WHERE id_kecamatan = '$id_kecamatan'");
    echo '<option value="">-- Pilih Kelurahan --</option>';
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<option value='{$row['id_kelurahan']}'>{$row['nama_kelurahan']}</option>";
    }
}
?>
