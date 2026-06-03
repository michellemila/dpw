<?php
// Modul 9 - Soal 9: Array dengan index nama dan umur, konversi ke JSON

$data = array(
    array("nama" => "Mayra", "umur" => 20),
    array("nama" => "Abelgis", "umur" => 19),
    array("nama" => "Mendysia", "umur" => 19),
    array("nama" => "Ummi", "umur" => 19),
    array("nama" => "Ayla", "umur" => 19),
    array("nama" => "Arinda", "umur" => 20),
    array("nama" => "Reva", "umur" => 20),
    array("nama" => "Dinda", "umur" => 19),
    array("nama" => "Bintang", "umur" => 19),
    array("nama" => "Haki", "umur" => 22),
    array("nama" => "Adrian", "umur" => 20),
    array("nama" => "Faizal", "umur" => 21),
    array("nama" => "Angga", "umur" => 23),
    array("nama" => "Faizal", "umur" => 18),
    array("nama" => "Fadhiel", "umur" => 25)
);

// Konversi ke JSON
$json = json_encode($data, JSON_PRETTY_PRINT);

echo "<h2>Data Array (Nama dan Umur)</h2>";
echo "<h3>Data dalam format Array:</h3>";
echo "<pre>";
print_r($data);
echo "</pre>";

echo "<h3>Data dalam format JSON:</h3>";
echo "<pre>";
echo $json;
echo "</pre>";
?>