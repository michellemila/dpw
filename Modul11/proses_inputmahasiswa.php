<?php
// PEMROSES CREATE — proses_inputmahasiswa.php
include 'koneksi.php';

if (isset($_POST['input'])) {
    $npm     = (int) $_POST['npm'];
    $namaMhs = mysqli_real_escape_string($link, $_POST['namaMhs']);
    $prodi   = mysqli_real_escape_string($link, $_POST['prodi']);
    $alamat  = mysqli_real_escape_string($link, $_POST['alamat']);
    $noHP    = mysqli_real_escape_string($link, $_POST['noHP']);

    $query  = "INSERT INTO t_mahasiswa (npm, namaMhs, prodi, alamat, noHP) VALUES ('$npm','$namaMhs','$prodi','$alamat','$noHP')";
    $result = mysqli_query($link, $query);

    if (!$result) {
        die("Query gagal: " . mysqli_errno($link) . " - " . mysqli_error($link));
    }
}

header("location:viewmahasiswa.php?msg=Data+mahasiswa+berhasil+ditambahkan");
exit;
?>
