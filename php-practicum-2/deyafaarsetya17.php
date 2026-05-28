<?php
    $selular = array("Samsung", "Nokia", "Apple");
    $operator = array("Indosat", "Telkomsel");
    print_r($selular);
    print("<br>");
    print_r($operator);
    print("<br>");
    $gabungan = array_merge($selular, $operator);
    print_r($gabungan);
    print("<br>");
?>