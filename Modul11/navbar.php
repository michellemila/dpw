<!-- navbar.php — include di setiap halaman -->
<nav class="navbar">
    <a class="brand" href="index.php">Sistem Akademik</a>
    <nav>
        <a href="viewdosen.php"      class="<?= (basename($_SERVER['PHP_SELF']) == 'viewdosen.php'      || basename($_SERVER['PHP_SELF']) == 'input.php') ? 'active' : '' ?>">Dosen</a>
        <a href="viewmahasiswa.php"  class="<?= (strpos($_SERVER['PHP_SELF'], 'mahasiswa') !== false)   ? 'active' : '' ?>">Mahasiswa</a>
        <a href="viewmatakuliah.php" class="<?= (strpos($_SERVER['PHP_SELF'], 'matakuliah') !== false)  ? 'active' : '' ?>">Mata Kuliah</a>
    </nav>
</nav>
