<?php
// deletemahasiswa.php
session_start();
include 'koneksi.php';

$npm = isset($_GET['npm']) ? (int)$_GET['npm'] : 0;

if ($npm > 0) {
    $stmt = $link->prepare("DELETE FROM t_mahasiswa WHERE npm = ?");
    $stmt->bind_param("i", $npm);
    if ($stmt->execute()) {
        $_SESSION['msg'] = "Data mahasiswa berhasil dihapus.";
    }
    $stmt->close();
}

header("Location: viewmahasiswa.php");
exit;
