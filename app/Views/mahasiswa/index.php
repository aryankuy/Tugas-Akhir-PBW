<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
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
        .alert-info    { background-color: rgba(56, 189, 248, 0.12); color: #38bdf8; border-color: rgba(56, 189, 248, 0.28); }

        /* Hero Section */
        .hero-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 24px;
            flex-wrap: wrap;
            margin-bottom: 32px;
        }

        .hero-eyebrow {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 2.2px;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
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
            margin: 0 0 16px 0;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 8px 20px;
            padding: 14px 18px;
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            max-width: 620px;
        }

        .team-item {
            font-size: 12px;
            color: var(--text-silver);
            display: flex;
            justify-content: space-between;
            gap: 8px;
        }
        .team-item span.npm {
            font-family: monospace;
            color: var(--text-muted);
            font-size: 11.5px;
        }

        .hero-actions {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 12px;
        }

        .btn-add {
            background-color: var(--accent);
            color: var(--accent-dark);
            border: 1px solid var(--accent);
            padding: 13px 22px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.1px;
            text-transform: uppercase;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.2s;
        }
        .btn-add:hover {
            background-color: #ffffff;
            transform: translateY(-1px);
        }

        /* Mode Tabs */
        .mode-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .tab-btn {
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
            color: var(--text-muted);
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            transition: all 0.2s;
        }

        .tab-btn:hover {
            color: var(--text-main);
            border-color: var(--border-light);
        }

        .tab-btn.active {
            background-color: var(--accent);
            color: var(--accent-dark);
            border-color: var(--accent);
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
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table { width: 100%; border-collapse: collapse; }
        th {
            background-color: var(--bg-surface-2);
            color: var(--text-muted);
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 15px 24px;
            text-align: left;
            letter-spacing: 1.4px;
            border-bottom: 1px solid var(--border-color);
        }
        td {
            padding: 18px 24px;
            font-size: 13.5px;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
            transition: background-color 0.2s;
        }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background-color: var(--bg-surface-hover); }

        .user-cell {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: var(--bg-surface-2);
            border: 1px solid var(--border-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Oswald', sans-serif;
            font-weight: 700;
            color: var(--text-main);
            font-size: 15px;
            flex-shrink: 0;
        }
        .user-info {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }
        .user-name { font-weight: 600; color: #fff; }
        .user-npm { font-size: 12px; color: var(--text-muted); font-family: monospace; }

        /* Clean Typographic Metadata (seragam dengan halaman Absensi) */
        .meta-jurusan,
        .meta-angkatan {
            font-family: 'Inter', 'Plus Jakarta Sans', sans-serif;
            font-size: 13.5px;
            font-weight: 400;
            color: var(--text-muted);
        }

        .action-btns { display: flex; gap: 8px; justify-content: center; }
        .btn-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
            transition: all 0.2s;
            background-color: var(--bg-surface-2);
            border: 1px solid var(--border-light);
            color: var(--text-silver);
        }
        .btn-edit:hover {
            background-color: var(--accent);
            color: var(--accent-dark);
            border-color: var(--accent);
        }
        .btn-restore:hover {
            background-color: var(--success-bg);
            color: var(--success);
            border-color: rgba(74, 222, 128, 0.4);
        }
        .btn-delete:hover {
            background-color: var(--danger-bg);
            color: var(--danger);
            border-color: rgba(248, 113, 113, 0.4);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
            font-size: 13px;
        }
        .empty-state i {
            font-size: 28px;
            margin-bottom: 12px;
            opacity: 0.5;
            display: block;
        }

        @media (max-width: 768px) {
            .hero-actions { align-items: flex-start; }
        }
    </style>
</head>
<body>

    <?php
        $currentMode = $mode ?? 'aktif';
        $role        = session()->get('role');
        $isAdmin     = ($role === 'admin');
        $isDosen     = ($role === 'dosen');
        $isMahasiswa = ($role === 'mahasiswa');
    ?>

    <div class="container">
        <!-- Top Navigation -->
        <nav class="top-nav">
            <a href="<?= base_url('mahasiswa') ?>" class="brand-mark">SIMAU</a>

            <div class="nav-menu">
                <a href="<?= base_url('mahasiswa') ?>" class="nav-link active">
                    <i class="fa-solid fa-users"></i> Mahasiswa
                </a>
                <a href="<?= base_url('matakuliah') ?>" class="nav-link">
                    <i class="fa-solid fa-book"></i> Mata Kuliah
                </a>
                <a href="<?= base_url('absensi') ?>" class="nav-link">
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
        <?php if (session()->getFlashdata('info')): ?>
            <div class="alert alert-info"><?= esc(session()->getFlashdata('info')) ?></div>
        <?php endif; ?>

        <!-- Hero Header -->
        <header class="hero-section">
            <div>
                <div class="hero-eyebrow">Sistem Informasi Akademik &bull; UNIVERSITAS PANCASILA</div>
                <h1 class="hero-title">DATA<br>MAHASISWA<?= $isDosen ? ' — ' . esc(session()->get('nama_jurusan')) : '' ?></h1>
                <p class="hero-sub">Daftar mahasiswa aktif dan arsip data Universitas Pancasila.</p>

                <div class="team-grid">
                    <div class="team-item"><span>Aryan Faathir Asq Gunawan</span><span class="npm">4524210016</span></div>
                    <div class="team-item"><span>Abdurrahman</span><span class="npm">4524210003</span></div>
                    <div class="team-item"><span>Muhammad Farel Alberto</span><span class="npm">4524210061</span></div>
                    <div class="team-item"><span>Nadia Chelsea Alifia Ashab</span><span class="npm">4524210072</span></div>
                </div>
            </div>

            <?php if ($isAdmin): ?>
                <div class="hero-actions">
                    <a href="<?= base_url('mahasiswa/tambah') ?>" class="btn-add">
                        <i class="fa-solid fa-plus"></i> Mahasiswa Baru
                    </a>
                </div>
            <?php endif; ?>
        </header>

        <?php if ($isAdmin): ?>
            <div class="mode-tabs">
                <a href="<?= base_url('mahasiswa?mode=aktif') ?>" class="tab-btn <?= $currentMode === 'aktif' ? 'active' : '' ?>">
                    <i class="fa-solid fa-user-check"></i> Aktif (<?= (int) ($totalAktif ?? count($mahasiswa ?? [])) ?>)
                </a>
                <a href="<?= base_url('mahasiswa?mode=trash') ?>" class="tab-btn <?= $currentMode === 'trash' ? 'active' : '' ?>">
                    <i class="fa-solid fa-trash-can"></i> Sampah (<?= (int) ($totalTrash ?? 0) ?>)
                </a>
            </div>
        <?php endif; ?>

        <div class="section-bar">
            <h2 class="section-heading">DAFTAR MAHASISWA (<?= strtoupper(esc($currentMode)) ?>)</h2>
            <span class="section-sub-tag">DATABASE AKADEMIK &rarr;</span>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="padding-left: 28px;">Mahasiswa &amp; NPM</th>
                            <th>Jurusan</th>
                            <th>Angkatan</th>
                            <?php if ($isAdmin): ?>
                                <th style="width: 120px; text-align: center;">Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($mahasiswa)): ?>
                            <?php foreach ($mahasiswa as $row): ?>
                                <tr>
                                    <td style="padding-left: 28px;">
                                        <div class="user-cell">
                                            <div class="avatar"><?= strtoupper(substr((string) ($row['nama'] ?? '?'), 0, 1)) ?></div>
                                            <div class="user-info">
                                                <span class="user-name"><?= esc($row['nama'] ?? '-') ?></span>
                                                <span class="user-npm"><?= esc($row['npm'] ?? '-') ?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="meta-jurusan"><?= esc($row['nama_jurusan'] ?? '-') ?></span>
                                    </td>
                                    <td>
                                        <span class="meta-angkatan"><?= esc($row['angkatan'] ?? '-') ?></span>
                                    </td>
                                    <?php if ($isAdmin): ?>
                                        <td>
                                            <div class="action-btns">
                                                <?php if ($currentMode === 'trash'): ?>
                                                    <form method="post" action="<?= base_url('mahasiswa/delete') ?>" style="margin: 0;">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="aksi" value="restore">
                                                        <input type="hidden" name="npm" value="<?= esc($row['npm']) ?>">
                                                        <button type="submit" class="btn-icon btn-restore" title="Pulihkan Data">
                                                            <i class="fa-solid fa-rotate-left"></i>
                                                        </button>
                                                    </form>

                                                    <form method="post" action="<?= base_url('mahasiswa/delete') ?>" onsubmit="return confirm('Hapus permanen data <?= esc($row['nama'], 'js') ?>? Tindakan ini tidak bisa dibatalkan.');" style="margin: 0;">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="aksi" value="force">
                                                        <input type="hidden" name="npm" value="<?= esc($row['npm']) ?>">
                                                        <button type="submit" class="btn-icon btn-delete" title="Hapus Permanen">
                                                            <i class="fa-solid fa-trash-can"></i>
                                                        </button>
                                                    </form>
                                                <?php else: ?>
                                                    <a href="<?= base_url('mahasiswa/edit/' . urlencode($row['npm'])) ?>" class="btn-icon btn-edit" title="Edit Data">
                                                        <i class="fa-solid fa-pen"></i>
                                                    </a>
                                                    
                                                    <form method="post" action="<?= base_url('mahasiswa/delete') ?>" onsubmit="return confirm('Pindahkan <?= esc($row['nama'], 'js') ?> ke sampah?');" style="margin: 0;">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="aksi" value="soft">
                                                        <input type="hidden" name="npm" value="<?= esc($row['npm']) ?>">
                                                        <button type="submit" class="btn-icon btn-delete" title="Pindahkan ke Sampah">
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
                                <td colspan="<?= $isAdmin ? 4 : 3 ?>" class="empty-state">
                                    <i class="fa-solid fa-database"></i>
                                    <div>
                                        <?= $currentMode === 'trash'
                                            ? 'Tidak ada data mahasiswa di dalam sampah.'
                                            : 'Belum ada data mahasiswa terdaftar.' ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>