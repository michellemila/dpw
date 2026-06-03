<?php
// Menampilkan pola bintang bertingkat
// *
// **
// ***
// ****
// dst sampai 10

for ($i = 1; $i <= 10; $i++) {
    for ($j = 1; $j <= $i; $j++) {
        echo "*";
    }
    echo "<br>";
}
?>
