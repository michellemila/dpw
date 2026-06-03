<?php
// viewmahasiswa.php
session_start();
include 'koneksi.php';

$msg = $_SESSION['msg'] ?? '';
unset($_SESSION['msg']);

$stmt = $link->prepare("SELECT npm, namaMhs, prodi, alamat, noHP FROM t_mahasiswa ORDER BY npm");
$stmt->execute();
$result    = $stmt->get_result();
$mahasiswa = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa — Sistem Akademik</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="wrapper">
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.25rem;">
            <span class="card-title" style="margin:0;">🎓 Data Mahasiswa</span>
            <a href="formmahasiswa.php" class="btn btn-primary">+ Tambah Mahasiswa</a>
        </div>

        <?php if ($msg): ?>
            <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>

        <div class="tbl-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>NPM</th>
                        <th>Nama</th>
                        <th>Prodi</th>
                        <th>Alamat</th>
                        <th>No. HP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($mahasiswa)): ?>
                    <tr><td colspan="7" style="text-align:center; color:var(--muted);">Belum ada data.</td></tr>
                <?php else: ?>
                    <?php foreach ($mahasiswa as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= $row['npm'] ?></td>
                        <td><?= htmlspecialchars($row['namaMhs']) ?></td>
                        <td><?= htmlspecialchars($row['prodi']) ?></td>
                        <td><?= htmlspecialchars($row['alamat']) ?></td>
                        <td><?= htmlspecialchars($row['noHP']) ?></td>
                        <td style="display:flex; gap:.5rem;">
                            <a href="formmahasiswa.php?npm=<?= $row['npm'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="deletemahasiswa.php?npm=<?= $row['npm'] ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Hapus mahasiswa ini?')">Hapus</a>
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
