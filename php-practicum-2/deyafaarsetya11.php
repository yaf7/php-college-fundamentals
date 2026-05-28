<?php
$nama = array("Dian", "Edi", "Citra", "Simon", "Hardi");
print("Data asli: <br>");
foreach($nama as $kunci => $isi)
print(($kunci +1) . "." . $isi . "<br>");

print("<hr>");


sort($nama);
print("Hasil sort(): <br>");
foreach($nama as $kunci => $isi)
print(($kunci +1) . "." . $isi . "<br>");

print("<hr>");


rsort($nama);
print("Hasil rsort(): <br>");
foreach($nama as $kunci => $isi)
print(($kunci +1) . "." . $isi . "<br>");
?>