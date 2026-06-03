<?php
// Soal Cerita 2: Pecahan uang tabungan Ani

$total = 1387500;
$pecahan = array(100000, 50000, 20000, 10000, 5000, 2000, 500);

echo "<h2>Pecahan Uang Ani (Total: Rp. " . number_format($total, 0, ',', '.') . ",-)</h2>";

$sisa = $total;
foreach ($pecahan as $nilai_pecahan) {
    $jumlah = (int)($sisa / $nilai_pecahan);
    $sisa   = $sisa % $nilai_pecahan;
    echo "<p>Rp. " . number_format($nilai_pecahan, 0, ',', '.') . " : " . $jumlah . " lembar</p>";
}

echo "<hr>";

// Soal 18: Data nilai siswa
echo "<h2>Data Nilai Siswa</h2>";

$siswa = array(
    array("no" => 1, "poin" => 75,  "nama" => "Adi"),
    array("no" => 2, "poin" => 80,  "nama" => "Joni"),
    array("no" => 3, "poin" => 65,  "nama" => "Jihan"),
    array("no" => 4, "poin" => 70,  "nama" => "Aya"),
    array("no" => 5, "poin" => 85,  "nama" => "Ita"),
    array("no" => 6, "poin" => 90,  "nama" => "Budi"),
    array("no" => 7, "poin" => 95,  "nama" => "Tini"),
    array("no" => 8, "poin" => 65,  "nama" => "Sari"),
);

// a) Tampilkan poin siswa nomor urut 5
echo "<h3>a) Poin siswa nomor urut 5:</h3>";
echo "<p>Nama: " . $siswa[4]['nama'] . " | Poin: " . $siswa[4]['poin'] . "</p>";

// b) Tampilkan semua nama siswa dengan poin 90
echo "<h3>b) Siswa dengan poin 90:</h3>";
$ditemukan_90 = false;
foreach ($siswa as $s) {
    if ($s['poin'] == 90) {
        echo "<p>Nama: " . $s['nama'] . " | Poin: " . $s['poin'] . "</p>";
        $ditemukan_90 = true;
    }
}
if (!$ditemukan_90) {
    echo "<p>Tidak ada siswa dengan poin 90</p>";
}

// c) Tampilkan semua nama siswa dengan poin 100
echo "<h3>c) Siswa dengan poin 100:</h3>";
$ditemukan_100 = false;
foreach ($siswa as $s) {
    if ($s['poin'] == 100) {
        echo "<p>Nama: " . $s['nama'] . " | Poin: " . $s['poin'] . "</p>";
        $ditemukan_100 = true;
    }
}
if (!$ditemukan_100) {
    echo "<p>Tidak ada siswa dengan poin 100</p>";
}
?>
