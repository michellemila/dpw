<!DOCTYPE html>
<!-- CREATE — inputmahasiswa.php -->
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="wrapper">
    <h1 class="page-title">Input Data Mahasiswa</h1>
    <div class="card" style="max-width:520px">
        <form action="proses_inputmahasiswa.php" method="POST">
            <div class="form-group">
                <label for="npm">NPM</label>
                <input type="number" name="npm" id="npm"
                       placeholder="Contoh: 20210001" required>
            </div>
            <div class="form-group">
                <label for="namaMhs">Nama Mahasiswa</label>
                <input type="text" name="namaMhs" id="namaMhs"
                       placeholder="Contoh: Budi Santoso" required>
            </div>
            <div class="form-group">
                <label for="prodi">Program Studi</label>
                <input type="text" name="prodi" id="prodi"
                       placeholder="Contoh: Teknik Informatika" required>
            </div>
            <div class="form-group">
                <label for="alamat">Alamat</label>
                <input type="text" name="alamat" id="alamat"
                       placeholder="Contoh: Jl. Merdeka No. 1 Madiun" required>
            </div>
            <div class="form-group">
                <label for="noHP">No HP</label>
                <input type="text" name="noHP" id="noHP"
                       placeholder="Contoh: 082111222333" required>
            </div>
            <div style="display:flex;gap:.5rem;margin-top:1rem">
                <button type="submit" name="input" class="btn btn-primary">Simpan</button>
                <a href="viewmahasiswa.php" class="btn btn-success">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
