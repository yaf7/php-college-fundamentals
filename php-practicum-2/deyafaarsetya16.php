<?php
    $a = array("merah", "jingga", "kuning", "hijau", "biru", "nila", "ungu");
    print("isi \$a semula: <br>");
    print_r($a);
    print("<br>");
    print("<hr>");
    $b=array_slice($a, 2, 3);
    print("Isi \$a setelah array_slice(\$a, 2, 3) : <br>");
    print_r($b);
    print("<br>");
?>