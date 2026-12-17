<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Oswald:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-base: #151618;
            --bg-surface: #1e2022;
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
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            -webkit-font-smoothing: antialiased;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            top: -140px;
            right: -140px;
            width: 540px;
            height: 540px;
            border-radius: 50%;
            border: 1px solid rgba(255, 255, 255, 0.05);
            background: radial-gradient(circle, rgba(255, 255, 255, 0.06) 0%, transparent 68%);
            pointer-events: none;
            z-index: 0;
        }

        .login-card {
            background-color: var(--bg-surface);
            width: 100%;
            max-width: 420px;
            padding: 40px 36px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55);
            position: relative;
            z-index: 1;
        }

        .brand-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--border-color);
        }

        .brand-mark {
            font-family: 'Oswald', sans-serif;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--text-main);
        }

        .eyebrow {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        .header {
            margin-bottom: 28px;
        }

        .header h1 {
            font-family: 'Oswald', sans-serif;
            font-size: 36px;
            font-weight: 700;
            line-height: 1.02;
            text-transform: uppercase;
            margin: 0 0 8px 0;
            background: linear-gradient(180deg, #ffffff 15%, #a1a1aa 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header p {
            color: var(--text-muted);
            font-size: 13.5px;
            margin: 0;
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

        .form-input {
            width: 100%;
            background-color: var(--bg-base);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 13px 15px;
            color: var(--text-main);
            font-size: 13.5px;
            outline: none;
            transition: border-color 0.2s;
            font-family: inherit;
        }

        .form-input:focus {
            border-color: var(--accent);
        }

        .form-input::placeholder {
            color: #686b72;
        }

        .btn-submit {
            width: 100%;
            background-color: var(--accent);
            color: var(--accent-dark);
            border: 1px solid var(--accent);
            padding: 14px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-family: inherit;
        }

        .btn-submit:hover {
            background-color: #ffffff;
            transform: translateY(-1px);
        }

        .alert {
            background-color: var(--danger-bg);
            color: var(--danger);
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            border: 1px solid rgba(248, 113, 113, 0.28);
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand-row">
            <span class="brand-mark">SIMAU</span>
            <span class="eyebrow">ACCESS PORTAL &bull;</span>
        </div>

        <div class="header">
            <h1>Admin Panel</h1>
            <p>Silakan login untuk mengelola data akademik</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert"><i class="fa-solid fa-triangle-exclamation"></i> <?= esc($error) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('authenticate') ?>">
            <?= csrf_field() ?>
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-input" placeholder="Masukkan username" value="<?= esc($_POST['username'] ?? '') ?>" required autofocus>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn-submit">
                Masuk <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </button>
        </form>
    </div>
</body>
</html>
