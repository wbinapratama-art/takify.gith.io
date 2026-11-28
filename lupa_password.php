<?php
require __DIR__ . '/bootstrap.php';

if (UserSession::check()) {
    redirect('dashboard.php');
}

$pdo = Database::conn();
$error = '';
$info = '';
$step = $_POST['step'] ?? ($_SESSION['reset_step'] ?? '1');
$email = strtolower(trim($_POST['email'] ?? ($_SESSION['reset_email'] ?? '')));

define('RESET_TTL', 300);
define('RESET_MAX_TRY', 5);

function generateToken($length = 6)
{
    $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $token = '';
    for ($i = 0; $i < $length; $i++) {
        $token .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $token;
}

// AJAX: minta token baru saat timer habis
if (isset($_GET['refresh_token']) && isset($_SESSION['reset_email'])) {
    if (!empty($_SESSION['reset_verified'])) {
        http_response_code(403);
        echo json_encode(['error' => 'already_verified']);
        exit;
    }
    $new_token = generateToken(6);
    $_SESSION['reset_token'] = $new_token;
    $_SESSION['reset_token_time'] = time();
    $_SESSION['reset_try'] = 0;
    header('Content-Type: application/json');
    echo json_encode(['token' => $new_token]);
    exit;
}

// LANGKAH 1: cek email & buat token
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $step === '1') {
    verify_csrf();
    if ($email === '') {
        $error = 'Email wajib diisi.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :e AND status = 'Aktif'");
        $stmt->execute(['e' => $email]);
        if ($stmt->fetch()) {
            $token = generateToken(6);
            $_SESSION['reset_email'] = $email;
            $_SESSION['reset_token'] = $token;
            $_SESSION['reset_token_time'] = time();
            $_SESSION['reset_try'] = 0;
            $_SESSION['reset_verified'] = false;
            $_SESSION['reset_step'] = '2';
            $step = '2';
            $info = $token; // Tampilkan kode (simulasi kirim email)
        } else {
            $error = 'Email tidak ditemukan atau akun sedang tidak aktif.';
        }
    }
}

// LANGKAH 2: verifikasi kode
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $step === '2' && isset($_POST['verify_code'])) {
    verify_csrf();
    $input_code = trim($_POST['verify_code'] ?? '');
    $sessionEmail = $_SESSION['reset_email'] ?? '';

    if ($sessionEmail === '' || $email !== $sessionEmail) {
        $error = 'Sesi verifikasi tidak valid. Silakan ulangi dari awal.';
        $step = '1';
        $_SESSION['reset_step'] = '1';
        unset($_SESSION['reset_token'], $_SESSION['reset_token_time'], $_SESSION['reset_email']);
    } elseif ((time() - (int) ($_SESSION['reset_token_time'] ?? 0)) > RESET_TTL) {
        $error = 'Kode sudah kedaluwarsa. Minta kode baru.';
    } elseif ((int) ($_SESSION['reset_try'] ?? 0) >= RESET_MAX_TRY) {
        $error = 'Terlalu banyak percobaan. Silakan ulangi dari awal.';
        $step = '1';
        $_SESSION['reset_step'] = '1';
        unset($_SESSION['reset_token'], $_SESSION['reset_token_time'], $_SESSION['reset_email']);
    } else {
        $_SESSION['reset_try'] = (int) ($_SESSION['reset_try'] ?? 0) + 1;
        if (hash_equals($_SESSION['reset_token'] ?? '', $input_code)) {
            $_SESSION['reset_verified'] = true;
            $_SESSION['reset_step'] = '3';
            $step = '3';
        } else {
            $error = 'Kode verifikasi salah. Sisa percobaan: ' . (RESET_MAX_TRY - $_SESSION['reset_try']);
        }
    }
}

// LANGKAH 3: set kata sandi baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $step === '3' && isset($_POST['new_password'])) {
    verify_csrf();
    $new = (string) ($_POST['new_password'] ?? '');
    $new2 = (string) ($_POST['new_password2'] ?? '');

    if (empty($_SESSION['reset_verified']) || empty($_SESSION['reset_email'])) {
        $error = 'Sesi reset tidak valid. Ulangi dari awal.';
        $step = '1';
        $_SESSION['reset_step'] = '1';
    } elseif (strlen($new) < 12) {
        $error = 'Kata sandi baru minimal 12 karakter.';
    } elseif (!preg_match('/[A-Za-z]/', $new) || !preg_match('/[0-9]/', $new)) {
        $error = 'Kata sandi harus mengandung huruf dan angka.';
    } elseif ($new !== $new2) {
        $error = 'Ulangi kata sandi baru tidak cocok.';
    } else {
        $hash = password_hash($new, PASSWORD_BCRYPT);
        $pdo->prepare("UPDATE users SET password_hash=:h WHERE email=:e")
            ->execute(['h' => $hash, 'e' => $_SESSION['reset_email']]);

        $stmt = $pdo->prepare("SELECT id, workspace_id FROM users WHERE email=:e");
        $stmt->execute(['e' => $_SESSION['reset_email']]);
        if ($u = $stmt->fetch()) {
            log_activity((int) $u['workspace_id'], (int) $u['id'], 'password-reset', 'Reset kata sandi via halaman lupa password');
        }

        $resetEmail = $_SESSION['reset_email'];
        unset(
            $_SESSION['reset_token'],
            $_SESSION['reset_token_time'],
            $_SESSION['reset_email'],
            $_SESSION['reset_try'],
            $_SESSION['reset_verified'],
            $_SESSION['reset_step']
        );
        flash('success', 'Kata sandi berhasil diubah. Silakan masuk.');
        redirect('login.php?email=' . rawurlencode($resetEmail));
    }
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Lupa Kata Sandi — Takify</title>
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%235b55e7'/%3E%3Cpath d='M32 12a2 2 0 0 1 2 2v1.2c5 1.1 9 5.6 9 11.1v9l3 4v1.5H18V39.3l3-4v-9c0-5.5 4-10 9-11.1V14a2 2 0 0 1 2-2z' fill='white'/%3E%3Cpath d='M27 43a5 5 0 0 0 10 0z' fill='white'/%3E%3C/svg%3E">
    <link rel="stylesheet" href="style.css?v=<?= (int) @filemtime(__DIR__ . '/style.css') ?>">
    <style>
        /* Styling Khusus Halaman Reset */
        .reset-page {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: var(--bg);
            padding: 20px;
        }

        .reset-card {
            width: 100%;
            max-width: 480px;
            background: #fff;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border);
        }

        .reset-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .reset-header h1 {
            font-size: 24px;
            margin-bottom: 8px;
            color: var(--text);
        }

        .reset-header p {
            font-size: 14px;
            color: var(--muted);
        }

        .reset-steps {
            display: flex;
            gap: 8px;
            margin-bottom: 30px;
        }

        .reset-step {
            flex: 1;
            height: 4px;
            background: var(--border);
            border-radius: 2px;
            transition: background 0.3s;
        }

        .reset-step.active {
            background: var(--primary);
        }

        .reset-step.done {
            background: var(--success);
        }

        /* Input & Label */
        .reset-group {
            margin-bottom: 20px;
        }

        .reset-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #444;
            margin-bottom: 8px;
        }

        .reset-input-wrap {
            position: relative;
        }

        .reset-input {
            width: 100%;
            box-sizing: border-box;
            padding: 12px 16px;
            border: 1px solid var(--border-strong);
            border-radius: 8px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        .reset-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(91, 85, 231, 0.1);
        }

        .reset-input.code-input {
            font-size: 20px;
            letter-spacing: 6px;
            text-align: center;
            font-family: monospace;
            font-weight: 600;
        }

        .toggle-pass {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #888;
            display: flex;
            align-items: center;
            justify-content: center;
            background: none;
            border: none;
        }

        .toggle-pass svg {
            width: 18px;
            height: 18px;
            fill: currentColor;
        }

        /* Tombol */
        .btn-reset {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 10px;
        }

        .btn-reset:hover {
            background: var(--primary-hover);
        }

        .btn-outline {
            background: transparent;
            color: var(--primary);
            border: 1px solid var(--primary);
            margin-top: 10px;
        }

        .btn-outline:hover {
            background: var(--primary-soft);
        }

        .timer {
            font-size: 12px;
            color: var(--muted);
            text-align: center;
            margin-top: 12px;
            font-weight: 500;
        }

        .footer-link {
            text-align: center;
            margin-top: 24px;
            font-size: 14px;
        }

        .footer-link a {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
        }

        .footer-link a:hover {
            text-decoration: underline;
        }

        .simulated-email {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }

        .simulated-email p {
            font-size: 13px;
            color: #166534;
            margin-bottom: 8px;
        }

        .simulated-email strong {
            font-size: 24px;
            letter-spacing: 4px;
            color: #15803d;
        }
    </style>
</head>

<body>
    <main class="reset-page">
        <div class="reset-card">

            <div class="reset-header">
                <h1>Pulihkan Akun</h1>
                <p>Jangan khawatir, kami akan membantu Anda.</p>
            </div>

            <div class="reset-steps">
                <div class="reset-step <?= $step === '1' ? 'active' : 'done' ?>"></div>
                <div class="reset-step <?= $step === '2' ? 'active' : ($step === '3' ? 'done' : '') ?>"></div>
                <div class="reset-step <?= $step === '3' ? 'active' : '' ?>"></div>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error" style="margin-bottom: 20px;">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($step === '1'): ?>
                <form method="post">
                    <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                    <input type="hidden" name="step" value="1">

                    <div class="reset-group">
                        <label class="reset-label">Alamat Email Terdaftar</label>
                        <div class="reset-input-wrap">
                            <input type="email" name="email" class="reset-input" value="<?= e($email) ?>"
                                placeholder="nama@email.com" required autofocus>
                        </div>
                    </div>

                    <button type="submit" class="btn-reset">Kirim Kode Verifikasi</button>
                </form>

            <?php elseif ($step === '2'): ?>

                <!-- Simulasi Kotak Masuk Email -->
                <?php if ($info): ?>
                    <div class="simulated-email">
                        <p>Simulasi Pengiriman Email ke <b>
                                <?= e($email) ?>
                            </b></p>
                        <p>Gunakan kode berikut:</p>
                        <strong>
                            <?= e($info) ?>
                        </strong>
                    </div>
                <?php endif; ?>

                <form method="post" id="verify-form">
                    <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                    <input type="hidden" name="step" value="2">
                    <input type="hidden" name="email" value="<?= e($email) ?>">

                    <div class="reset-group">
                        <label class="reset-label">Masukkan 6 Karakter Kode</label>
                        <div class="reset-input-wrap">
                            <input type="text" name="verify_code" class="reset-input code-input" maxlength="6"
                                placeholder="XXXXXX" required autofocus autocomplete="one-time-code">
                        </div>
                        <div class="timer" id="timer">Kode berlaku 5:00</div>
                    </div>

                    <button type="submit" class="btn-reset">Verifikasi Kode</button>
                    <button type="button" class="btn-reset btn-outline" id="refresh-btn" disabled>Minta Kode Baru</button>
                </form>

            <?php elseif ($step === '3'): ?>
                <form method="post">
                    <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                    <input type="hidden" name="step" value="3">

                    <div class="reset-group">
                        <label class="reset-label">Kata Sandi Baru (min 12 karakter, gabungan huruf & angka)</label>
                        <div class="reset-input-wrap">
                            <input type="password" name="new_password" id="new_pass" class="reset-input" required autofocus
                                autocomplete="new-password">
                            <button type="button" class="toggle-pass" onclick="togglePass('new_pass', this)">
                                <svg viewBox="0 0 24 24">
                                    <path
                                        d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="reset-group">
                        <label class="reset-label">Ulangi Kata Sandi Baru</label>
                        <div class="reset-input-wrap">
                            <input type="password" name="new_password2" id="new_pass2" class="reset-input" required
                                autocomplete="new-password">
                            <button type="button" class="toggle-pass" onclick="togglePass('new_pass2', this)">
                                <svg viewBox="0 0 24 24">
                                    <path
                                        d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-reset">Simpan Kata Sandi Baru</button>
                </form>
            <?php endif; ?>

            <div class="footer-link">
                <a href="login.php">← Kembali ke Login</a>
            </div>

        </div>
    </main>

    <?php if ($step === '2'): ?>
        <script>
            // Script Timer & Resend Token
            (function () {
                const timerEl = document.getElementById('timer');
                const refreshBtn = document.getElementById('refresh-btn');
                let remaining = 300;

                function render() {
                    const m = Math.floor(remaining / 60);
                    const s = remaining % 60;
                    timerEl.textContent = 'Kode berlaku ' + m + ':' + String(s).padStart(2, '0');
                    if (remaining <= 0) {
                        timerEl.textContent = 'Kode sudah kedaluwarsa.';
                        refreshBtn.disabled = false;
                    }
                }

                render();
                const iv = setInterval(function () {
                    remaining--;
                    render();
                    if (remaining <= 0) clearInterval(iv);
                }, 1000);

                refreshBtn.addEventListener('click', function () {
                    fetch('lupa_password.php?refresh_token=1', { credentials: 'same-origin' })
                        .then(r => r.json())
                        .then(function (data) {
                            if (data.token) {
                                remaining = 300;
                                refreshBtn.disabled = true;
                                // Mengupdate kotak simulasi email
                                const simEmailBox = document.querySelector('.simulated-email strong');
                                if (simEmailBox) simEmailBox.textContent = data.token;
                                render();
                                alert('Kode baru telah dibuat. Lihat kotak hijau di atas.');
                            }
                        });
                });
            })();
        </script>
    <?php endif; ?>

    <?php if ($step === '3'): ?>
        <script>
            function togglePass(inputId, iconElement) {
                const input = document.getElementById(inputId);
                if (input.type === 'password') {
                    input.type = 'text';
                    iconElement.innerHTML = '<svg viewBox="0 0 24 24"><path d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z"/></svg>';
                } else {
                    input.type = 'password';
                    iconElement.innerHTML = '<svg viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/></svg>';
                }
            }
        </script>
    <?php endif; ?>
</body>

</html>