<!DOCTYPE html>
<!-- CREATE — inputmatakuliah.php -->
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Mata Kuliah</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="wrapper">
    <h1 class="page-title">Input Mata Kuliah</h1>
    <div class="card" style="max-width:480px">
        <form action="proses_inputmatakuliah.php" method="POST">
            <div class="form-group">
                <label for="kodeMK">Kode Mata Kuliah</label>
                <input type="number" name="kodeMK" id="kodeMK"
                       placeholder="Contoh: 101" required>
            </div>
            <div class="form-group">
                <label for="namaMK">Nama Mata Kuliah</label>
                <input type="text" name="namaMK" id="namaMK"
                       placeholder="Contoh: Pemrograman Web" required>
            </div>
            <div class="form-group">
                <label for="sks">SKS</label>
                <input type="number" name="sks" id="sks"
                       placeholder="Contoh: 3" min="1" max="6" required>
            </div>
            <div class="form-group">
                <label for="jam">Jam per Minggu</label>
                <input type="number" name="jam" id="jam"
                       placeholder="Contoh: 3" min="1" max="8" required>
            </div>
            <div style="display:flex;gap:.5rem;margin-top:1rem">
                <button type="submit" name="input" class="btn btn-primary">Simpan</button>
                <a href="viewmatakuliah.php" class="btn btn-success">Batal</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
