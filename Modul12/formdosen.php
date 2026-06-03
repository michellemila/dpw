<?php
// formdosen.php — Tambah / Edit Dosen
session_start();
include 'koneksi.php';

$id        = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isEdit    = $id > 0;
$namaDosen = '';
$noHP      = '';
$error     = '';

// Kalau edit, ambil data lama
if ($isEdit) {
    $stmt = $link->prepare("SELECT namaDosen, noHP FROM t_dosen WHERE idDosen = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($namaDosen, $noHP);
    if (!$stmt->fetch()) {
        header("Location: viewdosen.php");
        exit;
    }
    $stmt->close();
}

// Proses submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $namaDosen = trim($_POST['namaDosen'] ?? '');
    $noHP      = trim($_POST['noHP'] ?? '');

    if ($namaDosen === '') {
        $error = "Nama dosen tidak boleh kosong.";
    } else {
        if ($isEdit) {
            $stmt = $link->prepare("UPDATE t_dosen SET namaDosen = ?, noHP = ? WHERE idDosen = ?");
            $stmt->bind_param("ssi", $namaDosen, $noHP, $id);
        } else {
            $stmt = $link->prepare("INSERT INTO t_dosen (namaDosen, noHP) VALUES (?, ?)");
            $stmt->bind_param("ss", $namaDosen, $noHP);
        }

        if ($stmt->execute()) {
            $_SESSION['msg'] = $isEdit ? "Data dosen berhasil diperbarui." : "Dosen baru berhasil ditambahkan.";
            header("Location: viewdosen.php");
            exit;
        } else {
            $error = "Gagal menyimpan data: " . $link->error;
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
    <title><?= $isEdit ? 'Edit' : 'Tambah' ?> Dosen — Sistem Akademik</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="wrapper">
    <div class="card" style="max-width:520px; margin:auto;">
        <p class="card-title"><?= $isEdit ? '✏️ Edit' : '➕ Tambah' ?> Dosen</p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="namaDosen">Nama Dosen</label>
                <input type="text" id="namaDosen" name="namaDosen"
                       value="<?= htmlspecialchars($namaDosen) ?>" placeholder="Contoh: Dr. Budi Santoso" required>
            </div>
            <div class="form-group">
                <label for="noHP">No. HP</label>
                <input type="text" id="noHP" name="noHP"
                       value="<?= htmlspecialchars($noHP) ?>" placeholder="Contoh: 08123456789">
            </div>
            <div style="display:flex; gap:.75rem; margin-top:1.25rem;">
                <button type="submit" class="btn btn-primary">
                    <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Dosen' ?>
                </button>
                <a href="viewdosen.php" class="btn" style="background:#e2efed; color:var(--text);">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
