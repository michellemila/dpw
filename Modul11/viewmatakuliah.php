<?php
// READ — viewmatakuliah.php
include 'koneksi.php';

$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($link, $_GET['keyword']) : '';
if ($keyword !== '') {
    $query = "SELECT * FROM t_matakuliah WHERE namaMK LIKE '%$keyword%' ORDER BY kodeMK ASC";
} else {
    $query = "SELECT * FROM t_matakuliah ORDER BY kodeMK ASC";
}
$result = mysqli_query($link, $query);
if (!$result) die("Query Error: " . mysqli_errno($link) . " - " . mysqli_error($link));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mata Kuliah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="wrapper">
    <h1 class="page-title">Tabel Mata Kuliah</h1>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="toolbar">
            <form class="search-form" method="GET" action="viewmatakuliah.php">
                <input type="text" name="keyword" placeholder="Cari nama mata kuliah..." value="<?= htmlspecialchars($keyword) ?>">
                <button type="submit" class="btn btn-primary">Cari</button>
                <?php if ($keyword): ?>
                    <a href="viewmatakuliah.php" class="btn btn-success">Reset</a>
                <?php endif; ?>
            </form>
            <a href="inputmatakuliah.php" class="btn btn-primary">+ Tambah Mata Kuliah</a>
        </div>

        <div class="tbl-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode MK</th>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Jam</th>
                        <th>Pilihan</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $jml = mysqli_num_rows($result);
                if ($jml == 0):
                ?>
                    <tr><td colspan="5" class="empty">
                        <?= $keyword ? "Data tidak ditemukan untuk keyword \"<b>$keyword</b>\"." : "Belum ada data mata kuliah." ?>
                    </td></tr>
                <?php
                else:
                    while ($data = mysqli_fetch_assoc($result)):
                ?>
                    <tr>
                        <td><?= $data['kodeMK'] ?></td>
                        <td><?= htmlspecialchars($data['namaMK']) ?></td>
                        <td><span class="badge"><?= $data['sks'] ?> SKS</span></td>
                        <td><?= $data['jam'] ?> jam</td>
                        <td>
                            <div class="actions">
                                <a href="editmatakuliah.php?kodeMK=<?= $data['kodeMK'] ?>" class="btn btn-primary btn-sm">Edit</a>
                                <a href="hapusmatakuliah.php?kodeMK=<?= $data['kodeMK'] ?>"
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
