<?php
// deletematakuliah.php
session_start();
include 'koneksi.php';

$kode = isset($_GET['kode']) ? (int)$_GET['kode'] : 0;

if ($kode > 0) {
    $stmt = $link->prepare("DELETE FROM t_matakuliah WHERE kodeMK = ?");
    $stmt->bind_param("i", $kode);
    if ($stmt->execute()) {
        $_SESSION['msg'] = "Mata kuliah berhasil dihapus.";
    }
    $stmt->close();
}

header("Location: viewmatakuliah.php");
exit;
