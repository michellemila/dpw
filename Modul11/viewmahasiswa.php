<?php
// READ — viewmahasiswa.php
include 'koneksi.php';

$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($link, $_GET['keyword']) : '';
if ($keyword !== '') {
    $query = "SELECT * FROM t_mahasiswa WHERE namaMhs LIKE '%$keyword%' ORDER BY npm ASC";
} else {
    $query = "SELECT * FROM t_mahasiswa ORDER BY npm ASC";
}
$result = mysqli_query($link, $query);
if (!$result) die("Query Error: " . mysqli_errno($link) . " - " . mysqli_error($link));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="wrapper">
    <h1 class="page-title">Tabel Mahasiswa</h1>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="toolbar">
            <form class="search-form" method="GET" action="viewmahasiswa.php">
                <input type="text" name="keyword" placeholder="Cari nama mahasiswa..." value="<?= htmlspecialchars($keyword) ?>">
                <button type="submit" class="btn btn-primary">Cari</button>
                <?php if ($keyword): ?>
                    <a href="viewmahasiswa.php" class="btn btn-success">Reset</a>
                <?php endif; ?>
            </form>
            <a href="inputmahasiswa.php" class="btn btn-primary">+ Tambah Mahasiswa</a>
        </div>

        <div class="tbl-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NPM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Prodi</th>
                        <th>Alamat</th>
                        <th>No HP</th>
                        <th>Pilihan</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $jml = mysqli_num_rows($result);
                if ($jml == 0):
                ?>
                    <tr><td colspan="6" class="empty">
                        <?= $keyword ? "Data tidak ditemukan untuk keyword \"<b>$keyword</b>\"." : "Belum ada data mahasiswa." ?>
                    </td></tr>
                <?php
                else:
                    while ($data = mysqli_fetch_assoc($result)):
                ?>
                    <tr>
                        <td><?= $data['npm'] ?></td>
                        <td><?= htmlspecialchars($data['namaMhs']) ?></td>
                        <td><span class="badge"><?= htmlspecialchars($data['prodi']) ?></span></td>
                        <td><?= htmlspecialchars($data['alamat']) ?></td>
                        <td><?= htmlspecialchars($data['noHP']) ?></td>
                        <td>
                            <div class="actions">
                                <a href="editmahasiswa.php?npm=<?= $data['npm'] ?>" class="btn btn-primary btn-sm">Edit</a>
                                <a href="hapusmahasiswa.php?npm=<?= $data['npm'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                <?php
                    endwhile;
                endif;
                ?>
                </tbody>
            </table>
        </div>
        <p style="margin-top:.75rem;font-size:.8rem;color:var(--muted);">Total: <?= $jml ?> data</p>
    </div>
</div>
</body>
</html>
