<?php
// deletedosen.php — Hapus data dosen
session_start();
include 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $stmt = $link->prepare("DELETE FROM t_dosen WHERE idDosen = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $_SESSION['msg'] = "Data dosen berhasil dihapus.";
    }
    $stmt->close();
}

header("Location: viewdosen.php");
exit;
