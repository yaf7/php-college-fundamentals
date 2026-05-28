<?php
    $kamus["kuda"] = "horse";
    $kamus["burung"] = "bird";
    $kamus["unta"] = "camel";
    $kamus["ular"] = "snake";
    $kamus["kura-kura"] = "turtle";
    $kamus["katak"] = "frog";

    print("Data asli: <br>");
    foreach($kamus as $kunci => $isi)
    print($kunci . "=>" . $isi . "<br>");

    print("<hr>");

    asort($kamus);
    print("Hasil asort() : <br>");
    foreach($kamus as $kunci => $isi)
    print($kunci . "=>" . $isi . "<br>");
    print("<hr>"); arsort($kamus);
    print("Hasil asort() : <br>");
    foreach($kamus as $kunci => $isi)
    print($kunci . "=>" . $isi . "<br>");
?>