<?php
/* Huruf   Nilai
   C       = 0  -> 59
   BC      = 60 -> 69
   B       = 70 -> 79
   AB      = 80 -> 89
   A       = 90 -> 100
*/

$nilai = 85; // Ubah nilai ini untuk mencoba

echo "<h2>Konversi Nilai Angka ke Huruf</h2>";
echo "<p>Nilai Angka: $nilai</p>";

if ($nilai >= 90 && $nilai <= 100) {
    $huruf = "A";
} elseif ($nilai >= 80 && $nilai <= 89) {
    $huruf = "AB";
} elseif ($nilai >= 70 && $nilai <= 79) {
    $huruf = "B";
} elseif ($nilai >= 60 && $nilai <= 69) {
    $huruf = "BC";
} elseif ($nilai >= 0 && $nilai <= 59) {
    $huruf = "C";
} else {
    $huruf = "Nilai tidak valid";
}

echo "<p><strong>Nilai Huruf: $huruf</strong></p>";
?>
