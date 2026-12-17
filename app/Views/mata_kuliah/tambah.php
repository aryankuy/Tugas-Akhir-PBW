<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mata Kuliah</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Oswald:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-base: #151618;
            --bg-surface: #1e2022;
            --bg-surface-2: #242629;
            --border-color: #2f3136;
            --border-light: #3e4147;
            --text-main: #f5f5f5;
            --text-silver: #d4d4d8;
            --text-muted: #8a8d93;
            --accent: #e4e4e7;
            --accent-dark: #151618;
            --danger: #f87171;
            --danger-bg: rgba(248, 113, 113, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-base);
            color: var(--text-main);
            padding: 48px 20px 64px;
            -webkit-font-smoothing: antialiased;
            position: relative;
            overflow-x: hidden;
        }

        /* Subtle radial glow & geometric ring */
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
            max-width: 640px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }

        .top-back-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .brand-mark {
            font-family: 'Oswald', sans-serif;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--text-main);
            text-decoration: none;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: var(--text-muted);
            text-decoration: none;
            transition: color 0.2s;
        }
        .back-link:hover {
            color: var(--text-main);
        }

        .card {
            background-color: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 36px 32px;
        }

        .eyebrow {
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

        h1 {
            font-family: 'Oswald', sans-serif;
            font-size: 36px;
            font-weight: 700;
            line-height: 1.02;
            letter-spacing: -0.3px;
            text-transform: uppercase;
            margin: 0 0 10px 0;
            background: linear-gradient(180deg, #ffffff 15%, #a1a1aa 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        p.subtitle {
            color: var(--text-muted);
            font-size: 13.5px;
            line-height: 1.6;
            margin: 0 0 28px 0;
            padding-bottom: 22px;
            border-bottom: 1px solid var(--border-color);
        }

        .alert-error {
            background-color: var(--danger-bg);
            border: 1px solid rgba(248, 113, 113, 0.28);
            color: var(--danger);
            padding: 13px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 22px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: var(--text-silver);
            margin-bottom: 8px;
        }

        input, select {
            width: 100%;
            background-color: var(--bg-base);
            color: var(--text-main);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 12px 14px;
            font-family: inherit;
            font-size: 13.5px;
            outline: none;
            transition: border-color 0.2s;
        }

        input:focus, select:focus {
            border-color: var(--accent);
        }

        input::placeholder {
            color: #686b72;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 30px;
            padding-top: 22px;
            border-top: 1px solid var(--border-color);
        }

        .btn {
            padding: 12px 22px;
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

        .btn-cancel {
            background-color: transparent;
            color: var(--text-silver);
            border-color: var(--border-light);
        }
        .btn-cancel:hover {
            color: #ffffff;
            border-color: var(--accent);
            background-color: rgba(255, 255, 255, 0.04);
        }

        .btn-submit {
            background-color: var(--accent);
            color: var(--accent-dark);
            border-color: var(--accent);
        }
        .btn-submit:hover {
            background-color: #ffffff;
            transform: translateY(-1px);
        }

        @media (max-width: 520px) {
            .row { grid-template-columns: 1fr; }
            .card { padding: 28px 20px; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="top-back-bar">
        <a href="<?= base_url('matakuliah') ?>" class="brand-mark">SIMAU</a>
        <a href="<?= base_url('matakuliah') ?>" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Mata Kuliah
        </a>
    </div>

    <div class="card">
        <h1>Tambah Mata Kuliah</h1>
        <p class="subtitle">Data akan disimpan ke mata kuliah sekaligus dipetakan ke kurikulum jurusan (mk_wajib)</p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert-error">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('matakuliah/store') ?>">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="kode_mk">Kode Mata Kuliah (Maks. 6 Karakter)</label>
                <input type="text" id="kode_mk" name="kode_mk" maxlength="6" placeholder="Contoh: MK005" value="<?= esc(old('kode_mk') ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="nama_mk">Nama Mata Kuliah</label>
                <input type="text" id="nama_mk" name="nama_mk" placeholder="Contoh: Pemrograman Mobile" value="<?= esc(old('nama_mk') ?? '') ?>" required>
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="sks">SKS</label>
                    <input type="number" id="sks" name="sks" min="1" max="6" value="<?= esc(old('sks') ?? '3') ?>" required>
                </div>

                <div class="form-group">
                    <label for="semester">Semester</label>
                    <input type="number" id="semester" name="semester" min="1" max="8" value="<?= esc(old('semester') ?? '1') ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="id_dosen">Dosen Pengampu</label>
                <select id="id_dosen" name="id_dosen" required>
                    <option value="">-- Pilih Dosen --</option>
                    <?php foreach (($daftarDosen ?? []) as $dsn): ?>
                        <option value="<?= esc($dsn['id_dosen']) ?>" <?= (old('id_dosen') == $dsn['id_dosen']) ? 'selected' : '' ?>>
                            <?= esc($dsn['id_dosen']) ?> - <?= esc($dsn['nama_dosen']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="id_jurusan">Jurusan (Kurikulum MK Wajib)</label>
                <select id="id_jurusan" name="id_jurusan" required>
                    <option value="">-- Pilih Jurusan --</option>
                    <?php foreach (($daftarJurusan ?? []) as $jrs): ?>
                        <option value="<?= esc($jrs['id_jurusan']) ?>" <?= (old('id_jurusan') == $jrs['id_jurusan']) ? 'selected' : '' ?>>
                            <?= esc($jrs['nama_jurusan']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="actions">
                <a href="<?= base_url('matakuliah') ?>" class="btn btn-cancel">Batal</a>
                <button type="submit" class="btn btn-submit"><i class="fa-solid fa-save"></i> Simpan Mata Kuliah</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>
