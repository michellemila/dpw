<?php
// index.php — Halaman utama / Dashboard Sistem Akademik
include 'koneksi.php';

// Ambil jumlah data dari setiap tabel
$jmlDosen      = mysqli_fetch_row(mysqli_query($link, "SELECT COUNT(*) FROM t_dosen"))[0];
$jmlMahasiswa  = mysqli_fetch_row(mysqli_query($link, "SELECT COUNT(*) FROM t_mahasiswa"))[0];
$jmlMatakuliah = mysqli_fetch_row(mysqli_query($link, "SELECT COUNT(*) FROM t_matakuliah"))[0];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Sistem Akademik</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ---- Dashboard khusus ---- */
        .dashboard-hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            color: #fff;
            border-radius: var(--radius);
            padding: 2.5rem 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
        }
        .dashboard-hero h2 {
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: .4rem;
        }
        .dashboard-hero p {
            opacity: .88;
            font-size: .95rem;
        }

        /* ---- Stat cards ---- */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.25rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: var(--surface);
            border-radius: var(--radius);
            padding: 1.5rem 1.75rem;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 1.25rem;
            border-left: 5px solid var(--primary);
            transition: transform .15s, box-shadow .15s;
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(42,157,143,.18); }
        .stat-card.mahasiswa  { border-color: #52b788; }
        .stat-card.matakuliah { border-color: #74c69d; }
        .stat-dot {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #d4ede8;
            flex-shrink: 0;
        }
        .stat-card.mahasiswa  .stat-dot { background: #cde9da; }
        .stat-card.matakuliah .stat-dot { background: #c5e8d4; }
        .stat-info .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text);
            line-height: 1;
        }
        .stat-info .stat-label {
            font-size: .8rem;
            color: var(--muted);
            margin-top: .25rem;
        }

        /* ---- Menu cards ---- */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.25rem;
        }
        .menu-card {
            background: var(--surface);
            border-radius: var(--radius);
            padding: 1.75rem;
            box-shadow: var(--shadow);
            text-decoration: none;
            color: var(--text);
            transition: transform .15s, box-shadow .15s;
            border-top: 3px solid var(--primary);
        }
        .menu-card:nth-child(2) { border-top-color: #52b788; }
        .menu-card:nth-child(3) { border-top-color: #74c69d; }
        .menu-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(42,157,143,.18); }
        .menu-card h3 {
            font-size: 1.05rem;
            font-weight: 600;
            margin-bottom: .4rem;
        }
        .menu-card p {
            font-size: .82rem;
            color: var(--muted);
            line-height: 1.5;
        }
        .menu-card .menu-arrow {
            display: inline-block;
            margin-top: 1rem;
            font-size: .82rem;
            color: var(--primary);
            font-weight: 600;
        }
        .section-title {
            font-size: .8rem;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: .08em;
        }
    </style>
</head>
<body>
<?php include 'navbar.php'; ?>

<div class="wrapper">

    <!-- Hero -->
    <div class="dashboard-hero">
        <h2>Sistem Akademik</h2>
        <p>Kelola data dosen, mahasiswa, dan mata kuliah dari satu tempat.</p>
    </div>

    <!-- Statistik ringkas -->
    <p class="section-title">Ringkasan Data</p>
    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-dot"></div>
            <div class="stat-info">
                <div class="stat-value"><?= $jmlDosen ?></div>
                <div class="stat-label">Total Dosen</div>
            </div>
        </div>
        <div class="stat-card mahasiswa">
            <div class="stat-dot"></div>
            <div class="stat-info">
                <div class="stat-value"><?= $jmlMahasiswa ?></div>
                <div class="stat-label">Total Mahasiswa</div>
            </div>
        </div>
        <div class="stat-card matakuliah">
            <div class="stat-dot"></div>
            <div class="stat-info">
                <div class="stat-value"><?= $jmlMatakuliah ?></div>
                <div class="stat-label">Total Mata Kuliah</div>
            </div>
        </div>
    </div>

    <!-- Menu navigasi -->
    <p class="section-title">Menu</p>
    <div class="menu-grid">
        <a href="viewdosen.php" class="menu-card">
            <h3>Data Dosen</h3>
            <p>Lihat, tambah, edit, dan hapus data dosen yang terdaftar.</p>
            <span class="menu-arrow">Buka &rsaquo;</span>
        </a>
        <a href="viewmahasiswa.php" class="menu-card">
            <h3>Data Mahasiswa</h3>
            <p>Kelola data mahasiswa termasuk prodi, alamat, dan nomor HP.</p>
            <span class="menu-arrow">Buka &rsaquo;</span>
        </a>
        <a href="viewmatakuliah.php" class="menu-card">
            <h3>Data Mata Kuliah</h3>
            <p>Atur daftar mata kuliah beserta kode, SKS, dan jumlah jam.</p>
            <span class="menu-arrow">Buka &rsaquo;</span>
        </a>
    </div>

</div>
</body>
</html>
