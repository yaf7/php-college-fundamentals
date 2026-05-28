<?php
$a = "PHP menyediakan fungsi wordwrap() untuk memotong karakter dari string."; 
$b = wordwrap ($a, 25, "<br>"); echo $a."<br><br>";
echo $b;
?>