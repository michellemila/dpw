<?php
// formmahasiswa.php — Tambah / Edit Mahasiswa
session_start();
include 'koneksi.php';

$npm     = isset($_GET['npm']) ? (int)$_GET['npm'] : 0;
$isEdit  = $npm > 0;
$namaMhs = $prodi = $alamat = $noHP = '';
$error   = '';

if ($isEdit) {
    $stmt = $link->prepare("SELECT npm, namaMhs, prodi, alamat, noHP FROM t_mahasiswa WHERE npm = ?");
    $stmt->bind_param("i", $npm);
    $stmt->execute();
    $stmt->bind_result($npm, $namaMhs, $prodi, $alamat, $noHP);
    if (!$stmt->fetch()) {
        header("Location: viewmahasiswa.php");
        exit;
    }
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $npmPost = (int)($_POST['npm'] ?? 0);
    $namaMhs = trim($_POST['namaMhs'] ?? '');
    $prodi   = trim($_POST['prodi']   ?? '');
    $alamat  = trim($_POST['alamat']  ?? '');
    $noHP    = trim($_POST['noHP']    ?? '');

    if (!$npmPost || $namaMhs === '') {
        $error = "NPM dan nama mahasiswa wajib diisi.";
    } else {
        if ($isEdit) {
            $stmt = $link->prepare("UPDATE t_mahasiswa SET namaMhs=?, prodi=?, alamat=?, noHP=? WHERE npm=?");
            $stmt->bind_param("ssssi", $namaMhs, $prodi, $alamat, $noHP, $npmPost);
        } else {
            $stmt = $link->prepare("INSERT INTO t_mahasiswa (npm, namaMhs, prodi, alamat, noHP) VALUES (?,?,?,?,?)");
            $stmt->bind_param("issss", $npmPost, $namaMhs, $prodi, $alamat, $noHP);
        }

        if ($stmt->execute()) {
            $_SESSION['msg'] = $isEdit ? "Data mahasiswa berhasil diperbarui." : "Mahasiswa baru berhasil ditambahkan.";
            header("Location: viewmahasiswa.php");
            exit;
        } else {
            $error = "Gagal menyimpan: " . $link->error;
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isEdit ? 'Edit' : 'Tambah' ?> Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="wrapper">
    <div class="card" style="max-width:540px; margin:auto;">
        <p class="card-title"><?= $isEdit ? '✏️ Edit' : '➕ Tambah' ?> Mahasiswa</p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>NPM</label>
                <input type="number" name="npm" value="<?= $npm ?>"
                       <?= $isEdit ? 'readonly' : 'required' ?>>
            </div>
            <div class="form-group">
                <label>Nama Mahasiswa</label>
                <input type="text" name="namaMhs" value="<?= htmlspecialchars($namaMhs) ?>" required>
            </div>
            <div class="form-group">
                <label>Program Studi</label>
                <input type="text" name="prodi" value="<?= htmlspecialchars($prodi) ?>">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <input type="text" name="alamat" value="<?= htmlspecialchars($alamat) ?>">
            </div>
            <div class="form-group">
                <label>No. HP</label>
                <input type="text" name="noHP" value="<?= htmlspecialchars($noHP) ?>">
            </div>
            <div style="display:flex; gap:.75rem; margin-top:1.25rem;">
                <button type="submit" class="btn btn-primary">
                    <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Mahasiswa' ?>
                </button>
                <a href="viewmahasiswa.php" class="btn" style="background:#e2efed; color:var(--text);">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
