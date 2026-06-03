<?php
// PEMROSES CREATE — proses_inputdosen.php
// Menyimpan data dosen baru ke tabel t_dosen

include 'koneksi.php';

// Mengecek apakah tombol simpan telah diklik
if (isset($_POST['input'])) {

    // Ambil dan sanitasi data dari form
    $namaDosen = mysqli_real_escape_string($link, $_POST['namaDosen']);
    $noHP      = mysqli_real_escape_string($link, $_POST['noHP']);

    // Jalankan query INSERT
    $query  = "INSERT INTO t_dosen (namaDosen, noHP) VALUES ('$namaDosen', '$noHP')";
    $result = mysqli_query($link, $query);

    // Cek apakah query berhasil
    if (!$result) {
        die("Query gagal: " . mysqli_errno($link) . " - " . mysqli_error($link));
    }
}

// Redirect ke halaman view setelah berhasil
header("location:viewdosen.php?msg=Data+dosen+berhasil+ditambahkan");
exit;
?>
