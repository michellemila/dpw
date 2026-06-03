<?php
// EDIT — editmatakuliah.php
include 'koneksi.php';

if (isset($_GET['kodeMK'])) {
    $kodeMK = (int) $_GET['kodeMK'];
    $query  = "SELECT * FROM t_matakuliah WHERE kodeMK = '$kodeMK'";
    $result = mysqli_query($link, $query);
    if (!$result) die("Query Error: " . mysqli_errno($link) . " - " . mysqli_error($link));
    $data   = mysqli_fetch_assoc($result);
    $namaMK = $data['namaMK'];
    $sks    = $data['sks'];
    $jam    = $data['jam'];
} else {
    header("location:viewmatakuliah.php"); exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mata Kuliah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="wrapper">
    <h1 class="page-title">Edit Mata Kuliah</h1>
    <div class="card" style="max-width:480px">
        <form action="proses_editmatakuliah.php" method="POST">
            <input type="hidden" name="kodeMK" value="<?= $kodeMK ?>">

            <div class="form-group">
                <label>Kode MK</label>
                <input type="text" value="<?= $kodeMK ?>" disabled>
            </div>
            <div class="form-group">
                <label for="namaMK">Nama Mata Kuliah</label>
                <input type="text" name="namaMK" id="namaMK"
                       value="<?= htmlspecialchars($namaMK) ?>" required>
            </div>
            <div class="form-group">
                <label for="sks">SKS</label>
                <input type="number" name="sks" id="sks"
                       value="<?= $sks ?>" min="1" max="6" required>
            </div>
            <div class="form-group">
                <label for="jam">Jam per Minggu</label>
                <input type="number" name="jam" id="jam"
                       value="<?= $jam ?>" min="1" max="8" required>
            </div>
            <div style="display:flex;gap:.5rem;margin-top:1rem">
                <button type="submit" name="edit" class="btn btn-primary">Update Data</button>
                <a href="viewmatakuliah.php" class="btn btn-success">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
