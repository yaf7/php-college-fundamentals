<?php
    function ganti_buah(){
        global $buah;
        $buah = "apel";
        print("Buah = " . $buah . "(ini dalam fungsi ganti_buah())
        <br>");
    }

    $buah = "jeruk";
    print("Buah = $buah" . "<br>");

    ganti_buah();
    print("Buah = $buah");
?>