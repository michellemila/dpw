<?php

$namaBuah = array("Nanas", "Mangga", "jeruk", "Apel", "Melon", "Manggis");
echo "saya suka " . $namaBuah[0] . ", " . " . " . $namaBuah[1] . " dan " . $namaBuah[2] . ".";

// tampikan Buah Naga
echo "saya suka " . $namaBuah[1];
// tampikan Jeruk
echo "saya suka " . $namaBuah[2];
// tampikan Apel
echo "saya suka " . $namaBuah[3];
// tampikan Melon
echo "saya suka " . $namaBuah[4];

// array dengan spesifik index
$umur = array("Milanello"=>"19 Tahun", "Bima"=>"75 Tahun", "Joe"=>"Tahun");
$umur['ahmad'] = "50 Tahun";
echo "Umur Milanello adalah " . $umur['Milanello'];
// tampikan semua umur
foreach ($umur as $nama => $nilai) {
    echo "<br>$nama : $nilai";
}
?>
