<?php
// viewmatakuliah.php
session_start();
include 'koneksi.php';

$msg = $_SESSION['msg'] ?? '';
unset($_SESSION['msg']);

$stmt = $link->prepare("SELECT kodeMK, namaMK, sks, jam FROM t_matakuliah ORDER BY kodeMK");
$stmt->execute();
$result     = $stmt->get_result();
$matakuliah = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mata Kuliah — Sistem Akademik</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="wrapper">
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.25rem;">
            <span class="card-title" style="margin:0;">📚 Data Mata Kuliah</span>
            <a href="formmatakuliah.php" class="btn btn-primary">+ Tambah Mata Kuliah</a>
        </div>

        <?php if ($msg): ?>
            <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <div class="tbl-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Kode MK</th>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Jam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($matakuliah)): ?>
                    <tr><td colspan="6" style="text-align:center; color:var(--muted);">Belum ada data.</td></tr>
                <?php else: ?>
                    <?php foreach ($matakuliah as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= $row['kodeMK'] ?></td>
                        <td><?= htmlspecialchars($row['namaMK']) ?></td>
                        <td><?= $row['sks'] ?></td>
                        <td><?= $row['jam'] ?></td>
                        <td style="display:flex; gap:.5rem;">
                            <a href="formmatakuliah.php?kode=<?= $row['kodeMK'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="deletematakuliah.php?kode=<?= $row['kodeMK'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus mata kuliah ini?')">Hapus</a>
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
