<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Absensi Mahasiswa</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Oswald:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-base: #151618;
            --bg-surface: #1e2022;
            --bg-surface-2: #242629;
            --bg-surface-hover: #2a2c30;
            --border-color: #2f3136;
            --border-light: #3e4147;
            --text-main: #f5f5f5;
            --text-silver: #d4d4d8;
            --text-muted: #8a8d93;
            --accent: #e4e4e7;
            --accent-dark: #151618;
            --danger: #f87171;
            --danger-bg: rgba(248, 113, 113, 0.12);
            --success: #4ade80;
            --success-bg: rgba(74, 222, 128, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-base);
            color: var(--text-main);
            padding: 36px 24px 64px;
            -webkit-font-smoothing: antialiased;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            top: -120px;
            right: -120px;
            width: 520px;
            height: 520px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.05);
            background: radial-gradient(circle, rgba(255, 255, 255, 0.06) 0%, transparent 68%);
            pointer-events: none;
            z-index: 0;
        }

        .container {
            max-width: 1120px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        /* Top Minimalist Nav */
        .top-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            padding-bottom: 24px;
            margin-bottom: 36px;
            border-bottom: 1px solid var(--border-color);
        }

        .brand-mark {
            font-family: 'Oswald', sans-serif;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--text-main);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 24px;
            flex-wrap: wrap;
        }

        .nav-link {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            padding: 6px 0;
            position: relative;
            transition: color 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--text-main);
        }

        .nav-link.active::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: -2px;
            height: 1.5px;
            background-color: var(--text-main);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.4px;
            background-color: var(--bg-surface);
            color: var(--text-silver);
            border: 1px solid var(--border-color);
        }

        .btn-pill-light {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-decoration: none;
            background-color: var(--accent);
            color: var(--accent-dark);
            border: 1px solid var(--accent);
            transition: all 0.2s;
        }

        .btn-pill-light:hover {
            background-color: #ffffff;
            transform: translateY(-1px);
        }

        /* Alerts */
        .alert {
            padding: 14px 18px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 24px;
            border: 1px solid transparent;
        }
        .alert-success { background-color: var(--success-bg); color: var(--success); border-color: rgba(74, 222, 128, 0.28); }
        .alert-error   { background-color: var(--danger-bg); color: var(--danger); border-color: rgba(248, 113, 113, 0.28); }

        /* Hero Section */
        .hero-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 24px;
            flex-wrap: wrap;
            margin-bottom: 32px;
        }

        .hero-title {
            font-family: 'Oswald', sans-serif;
            font-size: clamp(38px, 5.5vw, 62px);
            font-weight: 700;
            line-height: 0.98;
            letter-spacing: -0.5px;
            text-transform: uppercase;
            margin: 0 0 14px 0;
            background: linear-gradient(180deg, #ffffff 15%, #a1a1aa 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-sub {
            color: var(--text-muted);
            font-size: 13.5px;
            line-height: 1.6;
            margin: 0;
            max-width: 480px;
        }

        .hero-status {
            text-align: right;
        }
        .hero-status-label {
            font-size: 10px;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            color: var(--text-muted);
            display: block;
            margin-bottom: 4px;
        }
        .hero-status-value {
            font-family: 'Oswald', sans-serif;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: var(--text-main);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* Search Bar Box */
        .search-panel {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 18px 20px;
            margin-bottom: 28px;
        }

        .search-form {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }

        .search-input {
            flex: 1;
            min-width: 240px;
            background-color: var(--bg-base);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 12px 16px;
            color: var(--text-main);
            font-size: 13.5px;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s;
        }
        .search-input:focus { border-color: var(--accent); }
        .search-input::placeholder { color: #686b72; }

        /* Buttons */
        .btn {
            padding: 12px 20px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            font-family: inherit;
        }

        .btn-primary {
            background-color: var(--accent);
            color: var(--accent-dark);
            border-color: var(--accent);
        }
        .btn-primary:hover {
            background-color: #ffffff;
        }

        .btn-secondary {
            background-color: transparent;
            color: var(--text-silver);
            border-color: var(--border-light);
        }
        .btn-secondary:hover {
            color: #ffffff;
            border-color: var(--accent);
            background-color: rgba(255, 255, 255, 0.04);
        }

        /* Metallic Banner Card untuk Info Mahasiswa Terpilih */
        .student-banner {
            background: linear-gradient(115deg, #52555c 0%, #2a2c31 36%, #1e2022 72%, #1a1b1e 100%);
            border: 1px solid var(--border-light);
            border-radius: 10px;
            padding: 26px 28px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            position: relative;
            overflow: hidden;
        }

        .student-name {
            font-family: 'Oswald', sans-serif;
            font-size: 28px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #ffffff;
            line-height: 1.1;
        }

        .student-meta {
            font-size: 12.5px;
            color: #d4d4d8;
            margin-top: 6px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        /* Stats Bar */
        .stats-bar {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            margin-bottom: 32px;
            overflow: hidden;
        }

        .stat-item {
            padding: 26px 16px;
            text-align: center;
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: background-color 0.2s;
        }
        .stat-item:last-child { border-right: none; }
        .stat-item:hover { background-color: var(--bg-surface-2); }

        .stat-icon {
            font-size: 15px;
            color: var(--text-silver);
            margin-bottom: 10px;
            opacity: 0.85;
        }

        .stat-number {
            font-family: 'Oswald', sans-serif;
            font-size: 38px;
            font-weight: 700;
            line-height: 1;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .stat-caption {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        /* Section Bar Header */
        .section-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 0 0 14px 0;
        }

        .section-heading {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
            color: var(--text-silver);
            margin: 0;
        }

        .section-sub-tag {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        /* Table Container */
        .table-card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 32px;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: var(--bg-surface-2);
            color: var(--text-muted);
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.4px;
            padding: 14px 22px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        td {
            padding: 16px 22px;
            font-size: 13.5px;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background-color: var(--bg-surface-hover); }

        /* Circular Action Button */
        .btn-circle-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 14px 7px 16px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-decoration: none;
            color: var(--text-main);
            background-color: var(--bg-surface-2);
            border: 1px solid var(--border-light);
            transition: all 0.2s;
        }

        .btn-circle-action .arrow-dot {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background-color: var(--accent);
            color: var(--accent-dark);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            transition: transform 0.2s;
        }

        .btn-circle-action:hover {
            border-color: var(--accent);
            background-color: var(--bg-surface-hover);
        }
        .btn-circle-action:hover .arrow-dot {
            transform: translate(1px, -1px);
        }

        /* Count Pills & Badges */
        .count-pill {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
        }
        .pill-hadir { background-color: rgba(74, 222, 128, 0.12); color: #4ade80; border: 1px solid rgba(74, 222, 128, 0.28); }
        .pill-izin  { background-color: rgba(56, 189, 248, 0.12); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.28); }
        .pill-sakit { background-color: rgba(250, 204, 21, 0.12); color: #facc15; border: 1px solid rgba(250, 204, 21, 0.28); }
        .pill-alfa  { background-color: rgba(248, 113, 113, 0.12); color: #f87171; border: 1px solid rgba(248, 113, 113, 0.28); }

        .badge {
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.8px;
            display: inline-block;
            text-transform: uppercase;
        }
        .status-hadir { background-color: rgba(74, 222, 128, 0.12); color: #4ade80; border: 1px solid rgba(74, 222, 128, 0.28); }
        .status-izin  { background-color: rgba(56, 189, 248, 0.12); color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.28); }
        .status-sakit { background-color: rgba(250, 204, 21, 0.12); color: #facc15; border: 1px solid rgba(250, 204, 21, 0.28); }
        .status-alfa  { background-color: rgba(248, 113, 113, 0.12); color: #f87171; border: 1px solid rgba(248, 113, 113, 0.28); }

        .btn-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--bg-surface-2);
            border: 1px solid var(--border-light);
            color: var(--text-silver);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            transition: all 0.2s;
        }
        .btn-edit:hover {
            background-color: var(--accent);
            color: var(--accent-dark);
            border-color: var(--accent);
        }
        .btn-delete:hover {
            background-color: var(--danger-bg);
            color: var(--danger);
            border-color: rgba(248, 113, 113, 0.4);
        }

        .empty-state {
            text-align: center;
            padding: 48px 20px;
            color: var(--text-muted);
            font-size: 13px;
        }
        .empty-state i {
            font-size: 26px;
            margin-bottom: 10px;
            opacity: 0.5;
            display: block;
        }

        /* Modal Edit Presensi */
        .modal-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(10, 11, 12, 0.82);
            backdrop-filter: blur(5px);
            z-index: 999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .modal-backdrop.open { display: flex; }
        .modal-box {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-light);
            border-radius: 10px;
            width: 100%;
            max-width: 420px;
            padding: 28px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.75);
        }
        .modal-title {
            font-family: 'Oswald', sans-serif;
            font-size: 22px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0 0 6px 0;
        }
        .modal-sub { font-size: 13px; color: var(--text-muted); margin: 0 0 20px 0; }
        .form-label {
            display: block;
            font-size: 10px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            margin-bottom: 8px;
        }
        .form-control {
            width: 100%;
            background-color: var(--bg-base);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 12px 14px;
            color: var(--text-main);
            font-size: 13.5px;
            font-family: inherit;
            outline: none;
            margin-bottom: 16px;
        }
        .form-control:focus { border-color: var(--accent); }

        @media (max-width: 768px) {
            .stats-bar { grid-template-columns: repeat(2, 1fr); }
            .stat-item:nth-child(2) { border-right: none; }
            .stat-item:nth-child(1), .stat-item:nth-child(2) { border-bottom: 1px solid var(--border-color); }
            .hero-status { text-align: left; }
        }
    </style>
</head>
<body>

    <?php
        $role        = session()->get('role');
        $isAdmin     = ($role === 'admin');
        $isDosen     = ($role === 'dosen');
        $isMahasiswa = ($role === 'mahasiswa');
        $canCUD      = ($isDosen || $isAdmin);
    ?>

    <div class="container">
        <!-- Top Navigation -->
        <nav class="top-nav">
            <a href="<?= base_url('absensi') ?>" class="brand-mark">SIMAU</a>

            <div class="nav-menu">
                <a href="<?= base_url('mahasiswa') ?>" class="nav-link">
                    <i class="fa-solid fa-users"></i> Mahasiswa
                </a>
                <a href="<?= base_url('matakuliah') ?>" class="nav-link">
                    <i class="fa-solid fa-book"></i> Mata Kuliah
                </a>
                <a href="<?= base_url('absensi') ?>" class="nav-link active">
                    <i class="fa-solid fa-calendar-check"></i> Absensi
                </a>
            </div>

            <div class="nav-actions">
                <span class="role-badge">
                    <i class="fa-solid fa-user-shield"></i>
                    <?= esc(session()->get('username')) ?>
                    <?php if ($isDosen): ?>
                        (Dosen <?= esc(session()->get('nama_jurusan')) ?>)
                    <?php elseif ($isMahasiswa): ?>
                        (Mahasiswa <?= esc(session()->get('nama_jurusan')) ?>)
                    <?php endif; ?>
                </span>
                <a href="<?= base_url('logout') ?>" class="btn-pill-light">
                    Logout <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
            </div>
        </nav>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <!-- Hero Header -->
        <header class="hero-section">
            <div>
                <h1 class="hero-title">REKAP ABSENSI<br>MAHASISWA</h1>
                <p class="hero-sub">
                    <?= $isMahasiswa
                        ? 'Ringkasan kehadiran, persentase perkuliahan, dan riwayat detail pertemuan per mata kuliah Anda.'
                        : 'Cari atau pilih mahasiswa untuk melihat ringkasan kehadiran, persentase perkuliahan, dan riwayat detail pertemuan per mata kuliah.' ?>
                </p>
            </div>
            <?php if ($isDosen || $isMahasiswa): ?>
                <div class="hero-status">
                    <span class="hero-status-label">PROGRAM STUDI</span>
                    <span class="hero-status-value"><?= esc(session()->get('nama_jurusan')) ?> <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 13px;"></i></span>
                </div>
            <?php endif; ?>
        </header>

        <!-- Search Form (Dihilangkan untuk role Mahasiswa) -->
        <?php if (! $isMahasiswa): ?>
            <div class="search-panel">
                <form method="get" action="<?= base_url('absensi') ?>" class="search-form">
                    <input type="text" name="keyword" class="search-input" placeholder="Cari NPM atau Nama Mahasiswa..." value="<?= esc($keyword ?? '') ?>" autocomplete="off">
                    <button type="submit" class="btn btn-primary">
                        Cari Data <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </button>
                    <?php if (!empty($keyword) || !empty($mahasiswaTerpilih)): ?>
                        <a href="<?= base_url('absensi') ?>" class="btn btn-secondary">
                            <i class="fa-solid fa-rotate-left"></i> Reset
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        <?php endif; ?>

        <?php if (!empty($mahasiswaTerpilih)): ?>
            <!-- Student Metallic Highlight Banner -->
            <div class="student-banner">
                <div>
                    <div class="student-name"><?= esc($mahasiswaTerpilih['nama']) ?></div>
                    <div class="student-meta">
                        <span>NPM: <strong style="font-family: monospace; color: #fff;"><?= esc($mahasiswaTerpilih['npm']) ?></strong></span>
                        <span>&bull;</span>
                        <span>Jurusan: <?= esc($mahasiswaTerpilih['nama_jurusan'] ?? '-') ?></span>
                        <span>&bull;</span>
                        <span>Angkatan: <?= esc($mahasiswaTerpilih['angkatan'] ?? '-') ?></span>
                    </div>
                </div>
                <?php if (! $isMahasiswa): ?>
                    <a href="<?= base_url('absensi') ?>" class="btn btn-primary">
                        <i class="fa-solid fa-arrow-left"></i> Daftar Mahasiswa
                    </a>
                <?php endif; ?>
            </div>

            <!-- 4-Column Horizontal Metric Strip -->
            <div class="stats-bar">
                <div class="stat-item">
                    <div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div>
                    <div class="stat-number" style="color: #4ade80;"><?= (int) ($stats['hadir'] ?? 0) ?></div>
                    <div class="stat-caption">TOTAL HADIR</div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon"><i class="fa-solid fa-envelope-open-text"></i></div>
                    <div class="stat-number" style="color: #38bdf8;"><?= (int) ($stats['izin'] ?? 0) ?></div>
                    <div class="stat-caption">TOTAL IZIN</div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon"><i class="fa-solid fa-notes-medical"></i></div>
                    <div class="stat-number" style="color: #facc15;"><?= (int) ($stats['sakit'] ?? 0) ?></div>
                    <div class="stat-caption">TOTAL SAKIT</div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon"><i class="fa-solid fa-circle-xmark"></i></div>
                    <div class="stat-number" style="color: #f87171;"><?= (int) ($stats['alfa'] ?? 0) ?></div>
                    <div class="stat-caption">TOTAL ALFA</div>
                </div>
            </div>

            <!-- Rekap Per Mata Kuliah -->
            <div class="section-bar">
                <h2 class="section-heading">REKAP KEHADIRAN PER MATA KULIAH</h2>
                <span class="section-sub-tag">RINGKASAN KRS &rarr;</span>
            </div>
            <div class="table-card">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode MK</th>
                                <th>Mata Kuliah</th>
                                <th style="text-align: center;">Hadir</th>
                                <th style="text-align: center;">Izin</th>
                                <th style="text-align: center;">Sakit</th>
                                <th style="text-align: center;">Alfa</th>
                                <th style="text-align: center;">Total</th>
                                <th style="text-align: center;">Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($rekapMatkul)): ?>
                                <?php foreach ($rekapMatkul as $rk): ?>
                                    <?php
                                        $total = (int) ($rk['total_pertemuan'] ?? 0);
                                        $hadir = (int) ($rk['hadir'] ?? 0);
                                        $izin  = (int) ($rk['izin'] ?? 0);
                                        $sakit = (int) ($rk['sakit'] ?? 0);
                                        $alfa  = (int) ($rk['alfa'] ?? 0);

                                        $persen = $total > 0
                                            ? (int) round((($hadir + (0.5 * ($izin + $sakit))) / $total) * 100)
                                            : 0;
                                        $persenColor = $total === 0 ? '#8a8d93' : ($persen >= 75 ? '#4ade80' : '#f87171');
                                    ?>
                                    <tr>
                                        <td style="font-family: monospace; font-weight: 700; color: #fff;"><?= esc($rk['kode_mk']) ?></td>
                                        <td>
                                            <div style="font-weight: 600; color: #fff;"><?= esc($rk['nama_mk']) ?></div>
                                            <div style="font-size: 11.5px; color: var(--text-muted); margin-top: 3px;">
                                                <?= esc($rk['sks']) ?> SKS &bull; Semester <?= esc($rk['semester']) ?>
                                            </div>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="count-pill pill-hadir"><?= $hadir ?></span>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="count-pill pill-izin"><?= $izin ?></span>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="count-pill pill-sakit"><?= $sakit ?></span>
                                        </td>
                                        <td style="text-align: center;">
                                            <span class="count-pill pill-alfa"><?= $alfa ?></span>
                                        </td>
                                        <td style="text-align: center; font-weight: 700; color: #fff;"><?= $total ?>&times;</td>
                                        <td style="text-align: center; font-weight: 700; color: <?= $persenColor ?>;"><?= $persen ?>%</td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="empty-state">Belum ada mata kuliah pada KRS atau absensi mahasiswa ini.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Riwayat Detail Pertemuan -->
            <div class="section-bar">
                <h2 class="section-heading">RIWAYAT DETAIL PERTEMUAN</h2>
                <span class="section-sub-tag">LOG PRESENSI &rarr;</span>
            </div>
            <div class="table-card">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Mata Kuliah</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <?php if ($canCUD): ?>
                                    <th style="width: 110px; text-align: center;">Aksi</th>
                                <?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($detailAbsensi)): ?>
                                <?php foreach ($detailAbsensi as $det): ?>
                                    <?php $statusClass = 'status-' . strtolower((string) ($det['status'] ?? 'hadir')); ?>
                                    <tr>
                                        <td><?= esc($det['tanggal'] ?? '-') ?></td>
                                        <td>
                                            <span style="font-family: monospace; font-weight: 600; color: #fff;"><?= esc($det['kode_mk'] ?? '') ?></span> - <?= esc($det['nama_mk'] ?? '-') ?>
                                        </td>
                                        <td><span class="badge <?= esc($statusClass) ?>"><?= esc($det['status'] ?? '-') ?></span></td>
                                        <td style="color: var(--text-muted);"><?= esc($det['keterangan'] ?? '-') ?></td>
                                        <?php if ($canCUD): ?>
                                            <td>
                                                <div style="display: flex; gap: 6px; justify-content: center;">
                                                    <?php if ($isDosen): ?>
                                                        <button
                                                            type="button"
                                                            class="btn-icon btn-edit"
                                                            title="Ubah Presensi"
                                                            onclick="openEditModal(
                                                                '<?= esc($det['id'], 'js') ?>',
                                                                '<?= esc($det['nama_mk'] ?? '-', 'js') ?>',
                                                                '<?= esc($det['tanggal'] ?? '-', 'js') ?>',
                                                                '<?= esc(strtolower((string) ($det['status'] ?? 'hadir')), 'js') ?>',
                                                                '<?= esc($det['keterangan'] ?? '', 'js') ?>'
                                                            )"
                                                        >
                                                            <i class="fa-solid fa-pen"></i>
                                                        </button>
                                                    <?php endif; ?>

                                                    <?php if ($isAdmin): ?>
                                                        <form method="post" action="<?= base_url('absensi/delete') ?>" onsubmit="return confirm('Hapus riwayat absensi ini?');" style="margin: 0;">
                                                            <?= csrf_field() ?>
                                                            <input type="hidden" name="id" value="<?= esc($det['id']) ?>">
                                                            <button type="submit" class="btn-icon btn-delete" title="Hapus Riwayat">
                                                                <i class="fa-solid fa-trash-can"></i>
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        <?php endif; ?>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="<?= $canCUD ? 5 : 4 ?>" class="empty-state">Belum ada data pertemuan tercatat.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php elseif (! $isMahasiswa): ?>
            <!-- Daftar Mahasiswa (Hanya untuk Admin, Dosen, dan User Biasa) -->
            <div class="section-bar">
                <h2 class="section-heading">DAFTAR MAHASISWA</h2>
                <span class="section-sub-tag">PILIH MAHASISWA &rarr;</span>
            </div>
            <div class="table-card">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>NPM</th>
                                <th>Nama Mahasiswa</th>
                                <th>Jurusan</th>
                                <th>Angkatan</th>
                                <th style="width: 170px; text-align: center;">Rekap</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($daftarMahasiswa)): ?>
                                <?php foreach ($daftarMahasiswa as $mhs): ?>
                                    <tr>
                                        <td style="font-family: monospace; font-weight: 700; color: #fff;"><?= esc($mhs['npm']) ?></td>
                                        <td style="font-weight: 600; color: #fff;"><?= esc($mhs['nama']) ?></td>
                                        <td style="color: var(--text-muted);"><?= esc($mhs['nama_jurusan'] ?? '-') ?></td>
                                        <td style="color: var(--text-muted);"><?= esc($mhs['angkatan'] ?? '-') ?></td>
                                        <td style="text-align: center;">
                                            <a href="<?= base_url('absensi?npm=' . urlencode($mhs['npm'])) ?>" class="btn-circle-action">
                                                Lihat Rekap <span class="arrow-dot"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="empty-state">
                                        <i class="fa-solid fa-users-slash"></i>
                                        <div>Data mahasiswa tidak ditemukan.</div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="table-card">
                <div class="empty-state">
                    <i class="fa-solid fa-user-xmark"></i>
                    <div>Data akademik mahasiswa tidak ditemukan.</div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($isDosen && !empty($mahasiswaTerpilih)): ?>
        <!-- Modal Edit Presensi (Khusus Dosen) -->
        <div class="modal-backdrop" id="editPresensiModal">
            <div class="modal-box">
                <h3 class="modal-title">Ubah Status Presensi</h3>
                <p class="modal-sub" id="modalMkInfo">-</p>

                <form method="post" action="<?= base_url('absensi/update') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" id="modalAbsensiId">
                    <input type="hidden" name="npm" value="<?= esc($mahasiswaTerpilih['npm']) ?>">

                    <label class="form-label" for="modalStatus">Status Kehadiran</label>
                    <select name="status" id="modalStatus" class="form-control" required>
                        <option value="hadir">Hadir</option>
                        <option value="izin">Izin</option>
                        <option value="sakit">Sakit</option>
                        <option value="alfa">Alfa</option>
                    </select>

                    <label class="form-label" for="modalKeterangan">Keterangan</label>
                    <input type="text" name="keterangan" id="modalKeterangan" class="form-control" placeholder="Opsional...">

                    <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 8px;">
                        <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function openEditModal(id, namaMk, tanggal, status, keterangan) {
                document.getElementById('modalAbsensiId').value = id;
                document.getElementById('modalMkInfo').textContent = namaMk + ' • ' + tanggal;
                document.getElementById('modalStatus').value = status;
                document.getElementById('modalKeterangan').value = keterangan;
                document.getElementById('editPresensiModal').classList.add('open');
            }

            function closeEditModal() {
                document.getElementById('editPresensiModal').classList.remove('open');
            }

            document.getElementById('editPresensiModal').addEventListener('click', function (e) {
                if (e.target === this) {
                    closeEditModal();
                }
            });
        </script>
    <?php endif; ?>

</body>
</html>