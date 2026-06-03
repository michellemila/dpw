<?php
// index.php — Dashboard Sistem Informasi Akademik
include 'koneksi.php';

$jmlDosen      = mysqli_fetch_row(mysqli_query($link, "SELECT COUNT(*) FROM t_dosen"))[0];
$jmlMahasiswa  = mysqli_fetch_row(mysqli_query($link, "SELECT COUNT(*) FROM t_mahasiswa"))[0];
$jmlMatakuliah = mysqli_fetch_row(mysqli_query($link, "SELECT COUNT(*) FROM t_matakuliah"))[0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Sistem Informasi Akademik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        /* ── Hero ── */
        .hero {
            background: linear-gradient(135deg, #0d9488 0%, #0f766e 50%, #115e59 100%);
            border-radius: 16px;
            padding: 2.5rem 2.25rem;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(13,148,136,.30);
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -40px; right: -40px;
            width: 220px; height: 220px;
            background: rgba(255,255,255,.06);
            border-radius: 50%;
        }
        .hero::after {
            content: '';
            position: absolute;
            bottom: -60px; right: 80px;
            width: 160px; height: 160px;
            background: rgba(255,255,255,.04);
            border-radius: 50%;
        }
        .hero h2 {
            font-size: 1.85rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.02em;
            margin-bottom: .4rem;
        }
        .hero p {
            color: rgba(255,255,255,.78);
            font-size: .92rem;
            font-weight: 500;
        }

        /* ── Stat cards ── */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: #fff;
            border-radius: 14px;
            padding: 1.4rem 1.6rem;
            box-shadow: 0 1px 4px rgba(0,0,0,.06), 0 4px 16px rgba(13,148,136,.08);
            display: flex;
            align-items: center;
            gap: 1.1rem;
            border: 1px solid rgba(209,232,229,.7);
            transition: transform .18s, box-shadow .18s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 28px rgba(13,148,136,.18);
        }
        .stat-icon {
            width: 52px; height: 52px;
            border-radius: 13px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }
        .stat-icon.dosen     { background: #ccfbf1; }
        .stat-icon.mhs       { background: #d1fae5; }
        .stat-icon.mk        { background: #dcfce7; }
        .stat-value {
            font-size: 2.1rem;
            font-weight: 800;
            color: #0f2f2c;
            line-height: 1;
            letter-spacing: -.03em;
        }
        .stat-label {
            font-size: .76rem;
            font-weight: 700;
            color: #5f8a85;
            text-transform: uppercase;
            letter-spacing: .07em;
            margin-top: .3rem;
        }

        /* ── Menu cards ── */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1rem;
        }
        .menu-card {
            background: #fff;
            border-radius: 14px;
            padding: 1.75rem;
            box-shadow: 0 1px 4px rgba(0,0,0,.06), 0 4px 16px rgba(13,148,136,.07);
            text-decoration: none;
            color: #0f2f2c;
            border: 1px solid rgba(209,232,229,.7);
            transition: transform .18s, box-shadow .18s, border-color .18s;
            display: flex;
            flex-direction: column;
        }
        .menu-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 36px rgba(13,148,136,.18);
            border-color: #0d9488;
        }
        .menu-card-icon {
            font-size: 1.75rem;
            margin-bottom: 1rem;
        }
        .menu-card h3 {
            font-size: .98rem;
            font-weight: 800;
            margin-bottom: .4rem;
            letter-spacing: -.01em;
        }
        .menu-card p {
            font-size: .8rem;
            color: #5f8a85;
            line-height: 1.55;
            flex: 1;
        }
        .menu-arrow {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            margin-top: 1.25rem;
            font-size: .8rem;
            font-weight: 800;
            color: #0d9488;
            letter-spacing: .02em;
            text-transform: uppercase;
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="wrapper">

    <!-- Hero -->
    <div class="hero">
        <h2>🎓 Sistem Informasi Akademik</h2>
        <p>Kelola data dosen, mahasiswa, dan mata kuliah dari satu tempat.</p>
    </div>

    <!-- Statistik -->
    <p class="section-title">Ringkasan Data</p>
    <div class="stat-grid">
        <div class="stat-card">
            <div>
                <div class="stat-value"><?= $jmlDosen ?></div>
                <div class="stat-label">Total Dosen</div>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-value"><?= $jmlMahasiswa ?></div>
                <div class="stat-label">Total Mahasiswa</div>
            </div>
        </div>
        <div class="stat-card">
            <div>
                <div class="stat-value"><?= $jmlMatakuliah ?></div>
                <div class="stat-label">Total Mata Kuliah</div>
            </div>
        </div>
    </div>

    <!-- Menu -->
    <p class="section-title">Menu</p>
    <div class="menu-grid">
        <a href="viewdosen.php" class="menu-card">
            <h3>Data Dosen</h3>
            <p>Lihat, tambah, edit, dan hapus data dosen yang terdaftar.</p>
            <span class="menu-arrow">Buka &rarr;</span>
        </a>
        <a href="viewmahasiswa.php" class="menu-card">
            <h3>Data Mahasiswa</h3>
            <p>Kelola data mahasiswa termasuk prodi, alamat, dan nomor HP.</p>
            <span class="menu-arrow">Buka &rarr;</span>
        </a>
        <a href="viewmatakuliah.php" class="menu-card">
            <h3>Data Mata Kuliah</h3>
            <p>Atur daftar mata kuliah beserta kode, SKS, dan jumlah jam.</p>
            <span class="menu-arrow">Buka &rarr;</span>
        </a>
    </div>

</div>
</body>
</html>
