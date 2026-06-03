<?php
// DELETE — hapusdosen.php
// Menghapus record data dari tabel t_dosen

include 'koneksi.php';

// Mengecek apakah ada idDosen di URL
if (isset($_GET['idDosen'])) {

    $id = (int) $_GET['idDosen'];

    // Jalankan query DELETE
    $query       = "DELETE FROM t_dosen WHERE idDosen = '$id'";
    $hasil_query = mysqli_query($link, $query);

    // Cek apakah query berhasil
    if (!$hasil_query) {
        die("Gagal menghapus data: " . mysqli_errno($link) . " - " . mysqli_error($link));
    }
}

// Redirect ke halaman view
header("location:viewdosen.php?msg=Data+dosen+berhasil+dihapus");
exit;
?>
