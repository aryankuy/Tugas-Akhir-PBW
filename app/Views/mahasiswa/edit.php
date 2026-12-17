<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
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

        * { box-sizing: border-box; }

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
            max-width: 560px;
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
        .back-link:hover { color: var(--text-main); }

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

        .header h1 {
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

        .header p {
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

        .form-group { margin-bottom: 20px; }

        .form-label {
            display: block;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            color: var(--text-silver);
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i {
            position: absolute;
            left: 14px;
            color: var(--text-muted);
            font-size: 13px;
            pointer-events: none;
        }

        .form-input {
            width: 100%;
            background-color: var(--bg-base);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 12px 14px 12px 40px;
            color: var(--text-main);
            font-size: 13.5px;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-input:focus { border-color: var(--accent); }
        .form-input[readonly] {
            color: var(--text-muted);
            background-color: rgba(0, 0, 0, 0.25);
            cursor: not-allowed;
        }

        .form-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 38px;
            cursor: pointer;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%238a8d93' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
        }
        .form-select option { background-color: var(--bg-surface); color: var(--text-main); }

        .btn-group {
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

        .btn-primary {
            background-color: var(--accent);
            color: var(--accent-dark);
            border-color: var(--accent);
        }
        .btn-primary:hover {
            background-color: #ffffff;
            transform: translateY(-1px);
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
    </style>
</head>
<body>
    <?php
        $data = $data ?? [];
        $selectedJurusan = old('jurusan_id') ?? ($data['jurusan_id'] ?? '');
    ?>

    <div class="container">
        <div class="top-back-bar">
            <a href="<?= base_url('mahasiswa') ?>" class="brand-mark">SIMAU</a>
            <a href="<?= base_url('mahasiswa') ?>" class="back-link">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Mahasiswa
            </a>
        </div>

        <div class="card">
            <div class="header">
                <h1>Edit Data</h1>
                <p>Perbarui data profil dan informasi akademik mahasiswa</p>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert-error">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('mahasiswa/update') ?>" autocomplete="off">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label class="form-label">NPM</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-id-badge"></i>
                        <input type="text" name="npm" class="form-input" value="<?= esc($data['npm'] ?? '') ?>" readonly>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" name="nama" class="form-input" maxlength="100" placeholder="Masukkan nama" value="<?= esc(old('nama') ?? ($data['nama'] ?? '')) ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Jurusan</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <select name="jurusan_id" class="form-input form-select" required>
                            <option value="">-- Pilih Jurusan --</option>
                            <?php foreach (($daftarJurusan ?? []) as $jrs): ?>
                                <option value="<?= esc($jrs['id_jurusan']) ?>" <?= ($selectedJurusan == $jrs['id_jurusan']) ? 'selected' : '' ?>>
                                    <?= esc($jrs['nama_jurusan']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Angkatan</label>
                    <div class="input-wrapper">
                        <i class="fa-solid fa-calendar-days"></i>
                        <input type="number" name="angkatan" class="form-input" min="2000" max="2099" placeholder="Contoh: 2024" value="<?= esc(old('angkatan') ?? ($data['angkatan'] ?? '')) ?>" required>
                    </div>
                </div>

                <div class="btn-group">
                    <a href="<?= base_url('mahasiswa') ?>" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
