<?php
$tipe=3;
switch($tipe) {
    case 1: $harga=20000;
    $diskon=$harga*20/100;
    break;
    case 2: $harga=10000;
    $diskon=$harga*10/100;
    break;
    case 3: $harga=5000;
    $diskon=$harga*5/100;
    break;
    default: echo "Tidak ada tipe yang cocok". "<br>";
}

$bayar=$harga-$diskon;
echo "Jumlah yang harus anda bayar adalah Rp $bayar";
?>