<?php
// READ — viewdosen.php
// Menampilkan semua data t_dosen dalam tabel HTML
include 'koneksi.php';

// Fitur pencarian berdasarkan nama
$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($link, $_GET['keyword']) : '';
if ($keyword !== '') {
    $query = "SELECT * FROM t_dosen WHERE namaDosen LIKE '%$keyword%' ORDER BY idDosen ASC";
} else {
    $query = "SELECT * FROM t_dosen ORDER BY idDosen ASC";
}
$result = mysqli_query($link, $query);
if (!$result) {
    die("Query Error: " . mysqli_errno($link) . " - " . mysqli_error($link));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dosen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="wrapper">
    <h1 class="page-title">Tabel Dosen</h1>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <div class="card">
        <!-- Toolbar: pencarian + tombol tambah -->
        <div class="toolbar">
            <form class="search-form" method="GET" action="viewdosen.php">
                <input type="text" name="keyword" placeholder="Cari nama dosen..." value="<?= htmlspecialchars($keyword) ?>">
                <button type="submit" class="btn btn-primary">Cari</button>
                <?php if ($keyword): ?>
                    <a href="viewdosen.php" class="btn btn-success">Reset</a>
                <?php endif; ?>
            </form>
            <a href="input.php" class="btn btn-primary">+ Tambah Dosen</a>
        </div>

        <!-- Tabel data -->
        <div class="tbl-wrap">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Dosen</th>
                        <th>No HP</th>
                        <th>Pilihan</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $jml = mysqli_num_rows($result);
                if ($jml == 0):
                ?>
                    <tr><td colspan="4" class="empty">
                        <?= $keyword ? "Data tidak ditemukan untuk keyword \"<b>$keyword</b>\"." : "Belum ada data dosen." ?>
                    </td></tr>
                <?php
                else:
                    while ($data = mysqli_fetch_assoc($result)):
                ?>
                    <tr>
                        <td><?= $data['idDosen'] ?></td>
                        <td><?= htmlspecialchars($data['namaDosen']) ?></td>
                        <td><?= htmlspecialchars($data['noHP']) ?></td>
                        <td>
                            <div class="actions">
                                <a href="editdosen.php?idDosen=<?= $data['idDosen'] ?>" class="btn btn-primary btn-sm">Edit</a>
                                <a href="hapusdosen.php?idDosen=<?= $data['idDosen'] ?>"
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
