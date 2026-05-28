<?php
    $a = array("Satu", "Dua", "Tiga");

    print("Isi \$a semula: <br>");
    print_r($a);
    print("<br>");

    array_unshift($a, "Nol");
    print("Isi \$a setelah array_unshift(): <br>");
    print_r($a);

    print("<hr>");

    array_push($a, "Nol");
    print("Isi \$a setelah array_push(): <br>");
    print_r($a);
?>