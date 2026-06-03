<?php
// formmatakuliah.php — Tambah / Edit Mata Kuliah
session_start();
include 'koneksi.php';

$kode   = isset($_GET['kode']) ? (int)$_GET['kode'] : 0;
$isEdit = $kode > 0;
$namaMK = '';
$sks    = 0;
$jam    = 0;
$error  = '';

if ($isEdit) {
    $stmt = $link->prepare("SELECT kodeMK, namaMK, sks, jam FROM t_matakuliah WHERE kodeMK = ?");
    $stmt->bind_param("i", $kode);
    $stmt->execute();
    $stmt->bind_result($kode, $namaMK, $sks, $jam);
    if (!$stmt->fetch()) {
        header("Location: viewmatakuliah.php");
        exit;
    }
    $stmt->close();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kodePost = (int)($_POST['kodeMK'] ?? 0);
    $namaMK   = trim($_POST['namaMK'] ?? '');
    $sks      = (int)($_POST['sks'] ?? 0);
    $jam      = (int)($_POST['jam'] ?? 0);

    if (!$kodePost || $namaMK === '') {
        $error = "Kode dan nama mata kuliah wajib diisi.";
    } else {
        if ($isEdit) {
            $stmt = $link->prepare("UPDATE t_matakuliah SET namaMK=?, sks=?, jam=? WHERE kodeMK=?");
            $stmt->bind_param("siii", $namaMK, $sks, $jam, $kodePost);
        } else {
            $stmt = $link->prepare("INSERT INTO t_matakuliah (kodeMK, namaMK, sks, jam) VALUES (?,?,?,?)");
            $stmt->bind_param("isii", $kodePost, $namaMK, $sks, $jam);
        }

        if ($stmt->execute()) {
            $_SESSION['msg'] = $isEdit ? "Mata kuliah berhasil diperbarui." : "Mata kuliah baru berhasil ditambahkan.";
            header("Location: viewmatakuliah.php");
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
    <title><?= $isEdit ? 'Edit' : 'Tambah' ?> Mata Kuliah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="wrapper">
    <div class="card" style="max-width:520px; margin:auto;">
        <p class="card-title"><?= $isEdit ? '✏️ Edit' : '➕ Tambah' ?> Mata Kuliah</p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Kode MK</label>
                <input type="number" name="kodeMK" value="<?= $kode ?>"
                       <?= $isEdit ? 'readonly' : 'required' ?>>
            </div>
            <div class="form-group">
                <label>Nama Mata Kuliah</label>
                <input type="text" name="namaMK" value="<?= htmlspecialchars($namaMK) ?>" required>
            </div>
            <div class="form-group">
                <label>SKS</label>
                <input type="number" name="sks" value="<?= $sks ?>" min="0" max="6">
            </div>
            <div class="form-group">
                <label>Jam</label>
                <input type="number" name="jam" value="<?= $jam ?>" min="0">
            </div>
            <div style="display:flex; gap:.75rem; margin-top:1.25rem;">
                <button type="submit" class="btn btn-primary">
                    <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Mata Kuliah' ?>
                </button>
                <a href="viewmatakuliah.php" class="btn" style="background:#e2efed; color:var(--text);">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
