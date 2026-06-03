<?php
// EDIT — editmahasiswa.php
include 'koneksi.php';

if (isset($_GET['npm'])) {
    $npm    = (int) $_GET['npm'];
    $query  = "SELECT * FROM t_mahasiswa WHERE npm = '$npm'";
    $result = mysqli_query($link, $query);
    if (!$result) die("Query Error: " . mysqli_errno($link) . " - " . mysqli_error($link));
    $data    = mysqli_fetch_assoc($result);
    $namaMhs = $data['namaMhs'];
    $prodi   = $data['prodi'];
    $alamat  = $data['alamat'];
    $noHP    = $data['noHP'];
} else {
    header("location:viewmahasiswa.php"); exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="wrapper">
    <h1 class="page-title">Edit Data Mahasiswa</h1>
    <div class="card" style="max-width:520px">
        <form action="proses_editmahasiswa.php" method="POST">
            <input type="hidden" name="npm" value="<?= $npm ?>">

            <div class="form-group">
                <label>NPM</label>
                <input type="text" value="<?= $npm ?>" disabled>
            </div>
            <div class="form-group">
                <label for="namaMhs">Nama Mahasiswa</label>
                <input type="text" name="namaMhs" id="namaMhs"
                       value="<?= htmlspecialchars($namaMhs) ?>" required>
            </div>
            <div class="form-group">
                <label for="prodi">Program Studi</label>
                <input type="text" name="prodi" id="prodi"
                       value="<?= htmlspecialchars($prodi) ?>" required>
            </div>
            <div class="form-group">
                <label for="alamat">Alamat</label>
                <input type="text" name="alamat" id="alamat"
                       value="<?= htmlspecialchars($alamat) ?>" required>
            </div>
            <div class="form-group">
                <label for="noHP">No HP</label>
                <input type="text" name="noHP" id="noHP"
                       value="<?= htmlspecialchars($noHP) ?>" required>
            </div>
            <div style="display:flex;gap:.5rem;margin-top:1rem">
                <button type="submit" name="edit" class="btn btn-primary">Update Data</button>
                <a href="viewmahasiswa.php" class="btn btn-success">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
