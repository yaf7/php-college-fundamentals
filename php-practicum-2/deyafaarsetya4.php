<?php
    $buah = array("Jeruk", "Melon", "Apel", "Mangga", "Manggis", "Nangka");
    for ($i = 0; $i <= 5; $i++)
    {
        echo "Nilai indeks ke ".$i. " dari array = ".$buah[$i]. "<br>";
    }


    print("<hr>");
    $buah = array("Jeruk", "Melon", "Apel", "Mangga", "Manggis", "Nangka");
    for ($i = 0; $i < count($buah); $i++)
    {
        echo "Nilai indeks ke ".$i. "dari array = ".$buah[$i]. "<br />";
    }
?>