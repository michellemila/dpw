<?php
// EDIT/UPDATE — editdosen.php
// Menampilkan form edit berisi data dosen yang dipilih

include 'koneksi.php';

// Ambil idDosen dari URL (GET)
if (isset($_GET['idDosen'])) {
    $id = (int) $_GET['idDosen'];

    // Ambil data dosen dari database
    $query  = "SELECT * FROM t_dosen WHERE idDosen = '$id'";
    $result = mysqli_query($link, $query);

    if (!$result) {
        die("Query Error: " . mysqli_errno($link) . " - " . mysqli_error($link));
    }

    $data      = mysqli_fetch_assoc($result);
    $idDosen   = $data['idDosen'];
    $namaDosen = $data['namaDosen'];
    $noHP      = $data['noHP'];
} else {
    // Jika tidak ada id, redirect ke view
    header("location:viewdosen.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Dosen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="wrapper">
    <h1 class="page-title">Edit Data Dosen</h1>
    <div class="card" style="max-width:480px">
        <form action="proses_editdosen.php" method="POST">
            <!-- Hidden field untuk menyimpan idDosen -->
            <input type="hidden" name="idDosen" value="<?= $idDosen ?>">

            <div class="form-group">
                <label for="idDosenDisabled">ID Dosen</label>
                <input type="text" id="idDosenDisabled" value="<?= $idDosen ?>" disabled>
            </div>
            <div class="form-group">
                <label for="namaDosen">Nama Dosen</label>
                <input type="text" name="namaDosen" id="namaDosen"
                       value="<?= htmlspecialchars($namaDosen) ?>" required>
            </div>
            <div class="form-group">
                <label for="noHP">No HP</label>
                <input type="text" name="noHP" id="noHP"
                       value="<?= htmlspecialchars($noHP) ?>" required>
            </div>
            <div style="display:flex;gap:.5rem;margin-top:1rem">
                <button type="submit" name="edit" class="btn btn-primary">Update Data</button>
                <a href="viewdosen.php" class="btn btn-success">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
