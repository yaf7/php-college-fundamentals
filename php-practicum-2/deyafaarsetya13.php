<?php
    $data[] = "12 apel";
    $data[] = "1 apel";
    $data[] = "2 apel";
    $data[] = "24 apel";
    $data[] = "3 apel";

    print("Data asli:<br>");
    foreach($data as $kunci => $isi)
    print($kunci . "=>" . $isi . "<br>");

    print("<hr>");

    asort($data);
    print("Hasil asort() : <br>");
    foreach($data as $kunci => $isi) print($kunci . "=>" . $isi . "<br>");

    print("<hr>");
    
    natsort($data);
    print("Hasil asort() : <br>");
    foreach($data as $kunci => $isi)
    print($kunci . "=>" . $isi . "<br>");
?>