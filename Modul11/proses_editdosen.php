<?php
// PEMROSES UPDATE — proses_editdosen.php
// Menyimpan perubahan data dosen ke tabel t_dosen

// Mengecek apakah tombol edit telah diklik
if (isset($_POST['edit'])) {

    include 'koneksi.php';

    // Ambil dan sanitasi data dari form
    $id        = (int) $_POST['idDosen'];
    $namaDosen = mysqli_real_escape_string($link, $_POST['namaDosen']);
    $noHP      = mysqli_real_escape_string($link, $_POST['noHP']);

    // Jalankan query UPDATE
    $query  = "UPDATE t_dosen SET namaDosen = '$namaDosen', noHP = '$noHP' WHERE idDosen = '$id'";
    $result = mysqli_query($link, $query);

    // Cek apakah query berhasil
    if (!$result) {
        die("Query gagal: " . mysqli_errno($link) . " - " . mysqli_error($link));
    }
}

// Redirect ke halaman view
header("location:viewdosen.php?msg=Data+dosen+berhasil+diperbarui");
exit;
?>
