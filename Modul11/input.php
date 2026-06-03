<!DOCTYPE html>
<!-- CREATE — input.php -->
<!-- Form HTML untuk menambah data dosen baru -->
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Dosen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="wrapper">
    <h1 class="page-title">Input Data Dosen</h1>
    <div class="card" style="max-width:480px">
        <form action="proses_inputdosen.php" method="POST">
            <div class="form-group">
                <label for="namaDosen">Nama Dosen</label>
                <input type="text" name="namaDosen" id="namaDosen"
                       placeholder="Contoh: Dr. Budi Santoso, M.Sc" required>
            </div>
            <div class="form-group">
                <label for="noHP">No HP</label>
                <input type="text" name="noHP" id="noHP"
                       placeholder="Contoh: 081222333444" required>
            </div>
            <div style="display:flex;gap:.5rem;margin-top:1rem">
                <button type="submit" name="input" class="btn btn-primary">Simpan</button>
                <a href="viewdosen.php" class="btn btn-success">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
