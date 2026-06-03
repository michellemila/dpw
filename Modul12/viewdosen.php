<?php
// viewdosen.php — Daftar semua dosen
include 'koneksi.php';

$msg = $_SESSION['msg'] ?? '';
session_start();
$msg = $_SESSION['msg'] ?? '';
unset($_SESSION['msg']);

// Ambil semua data dosen (tidak ada parameter, tetap pakai prepare untuk konsistensi)
$stmt = $link->prepare("SELECT idDosen, namaDosen, noHP FROM t_dosen ORDER BY idDosen");
$stmt->execute();
$result = $stmt->get_result();
$dosen  = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dosen — Sistem Akademik</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="wrapper">
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.25rem;">
            <span class="card-title" style="margin:0;">📋 Data Dosen</span>
            <a href="formdosen.php" class="btn btn-primary">+ Tambah Dosen</a>
        </div>

        <?php if ($msg): ?>
            <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <div class="tbl-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>ID Dosen</th>
                        <th>Nama Dosen</th>
                        <th>No. HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($dosen)): ?>
                    <tr><td colspan="5" style="text-align:center; color:var(--muted);">Belum ada data.</td></tr>
                <?php else: ?>
                    <?php foreach ($dosen as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= $row['idDosen'] ?></td>
                        <td><?= htmlspecialchars($row['namaDosen']) ?></td>
                        <td><?= htmlspecialchars($row['noHP']) ?></td>
                        <td style="display:flex; gap:.5rem;">
                            <a href="formdosen.php?id=<?= $row['idDosen'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="deletedosen.php?id=<?= $row['idDosen'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus dosen ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
