<?php
    $a = array("Satu", "Dua", "Tiga");

    print("Isi \$a semula: <br>");
    print_r($a);
    print("<br>");

    $elemen = array_shift($a);
    print("Isi \$a setelah array_shift()");
    print_r($a);
    print("<br>");

    print("<hr>");

    $elemen = array_pop($a);
    print("Isi \$a setelah array_pop()");
    print_r($a);
    print("<br>");
?>