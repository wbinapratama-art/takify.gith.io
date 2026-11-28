<?php
require __DIR__ . '/bootstrap.php';
UserSession::requireLogin();

$uid = UserSession::id();
$pdo = Database::conn();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $old_pass = $_POST['old_password'] ?? '';
    $new_pass = $_POST['new_password'] ?? '';
    $confirm_pass = $_POST['confirm_password'] ?? '';

    // 1. Ambil data user dari DB
    $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = :id');
    $stmt->execute(['id' => $uid]);
    $user = $stmt->fetch();

    if (!$user) {
        $error = 'Data user tidak ditemukan.';
    } elseif (!password_verify($old_pass, $user['password_hash'])) {
        $error = 'Password lama yang Anda masukkan salah.';
    } elseif (strlen($new_pass) < 8) {
        $error = 'Password baru minimal 8 karakter.';
    } elseif (!preg_match('/[A-Za-z]/', $new_pass) || !preg_match('/[0-9]/', $new_pass)) {
        $error = 'Password baru harus mengandung huruf dan angka.';
    } elseif ($new_pass === $old_pass) {
        $error = 'Password baru tidak boleh sama dengan password lama.';
    } elseif ($new_pass !== $confirm_pass) {
        $error = 'Konfirmasi password baru tidak cocok.';
    } else {
        // Update password
        $hash = password_hash($new_pass, PASSWORD_BCRYPT);
        $pdo->prepare('UPDATE users SET password_hash = :h WHERE id = :id')
            ->execute(['h' => $hash, 'id' => $uid]);

        log_activity((int) ($user['workspace_id'] ?? 0), $uid, 'password-change', 'Mengubah kata sandi dari menu profil');

        flash('success', 'Password berhasil diperbarui.');
        redirect('profil.php');
    }
}

$page = 'Ubah Password';
$subtitle = 'Perbarui kata sandi akun Anda untuk keamanan.';
require __DIR__ . '/header.php';
?>

<style>
    .password-card {
        background: #fff;
        border-radius: 8px;
        padding: 30px;
        max-width: 600px;
        margin: 0 auto;
        border: 1px solid var(--border);
    }

    .password-desc {
        font-size: 14px;
        color: #666;
        margin-bottom: 24px;
        line-height: 1.6;
    }

    .password-group {
        margin-bottom: 20px;
    }

    .password-label {
        display: block;
        font-size: 14px;
        color: #333;
        margin-bottom: 8px;
    }

    .password-label .req {
        color: #dc3545;
    }

    .password-input-wrap {
        position: relative;
    }

    .password-input {
        width: 100%;
        box-sizing: border-box;
        padding: 12px 16px;
        padding-right: 48px;
        /* Ruang untuk ikon mata */
        border: 1px solid var(--border-strong);
        border-radius: 8px;
        font-size: 14px;
        color: #333;
        outline: none;
        transition: border-color 0.2s;
    }

    .password-input:focus {
        border-color: var(--primary);
    }

    .password-input::placeholder {
        color: #999;
    }

    /* Ikon Mata */
    .toggle-password {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #555;
        display: flex;
        align-items: center;
        justify-content: center;
        background: none;
        border: none;
        padding: 0;
    }

    .toggle-password svg {
        width: 20px;
        height: 20px;
        fill: currentColor;
    }

    /* Tombol Simpan */
    .btn-save-password {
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
        margin-top: 20px;
    }

    .btn-save-password:hover {
        background: var(--primary-hover);
    }
</style>

<div class="password-card">
    <?php if ($error): ?>
        <div class="alert alert-error" style="margin-bottom: 20px;"><?= e($error) ?></div>
    <?php endif; ?>

    <p class="password-desc">
        Password harus minimal 8 karakter, mengandung huruf dan angka, serta berbeda dari password lama.
    </p>

    <form method="post" autocomplete="off">
        <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">

        <div class="password-group">
            <label class="password-label">Password Lama <span class="req">*</span></label>
            <div class="password-input-wrap">
                <input type="password" name="old_password" id="old_password" class="password-input"
                    placeholder="Masukkan Password Lama" required>
                <button type="button" class="toggle-password" onclick="toggleVisibility('old_password', this)">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="password-group">
            <label class="password-label">Password Baru <span class="req">*</span></label>
            <div class="password-input-wrap">
                <input type="password" name="new_password" id="new_password" class="password-input"
                    placeholder="Masukkan Password Baru" required>
                <button type="button" class="toggle-password" onclick="toggleVisibility('new_password', this)">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="password-group">
            <label class="password-label">Konfirmasi Password Baru <span class="req">*</span></label>
            <div class="password-input-wrap">
                <input type="password" name="confirm_password" id="confirm_password" class="password-input"
                    placeholder="Konfirmasi Password Baru" required>
                <button type="button" class="toggle-password" onclick="toggleVisibility('confirm_password', this)">
                    <svg viewBox="0 0 24 24">
                        <path
                            d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z" />
                    </svg>
                </button>
            </div>
        </div>

        <button type="submit" class="btn-save-password">Simpan</button>
    </form>
</div>

<script>
    // Fungsi untuk melihat/sembunyikan password
    function toggleVisibility(inputId, iconElement) {
        const input = document.getElementById(inputId);
        if (input.type === 'password') {
            input.type = 'text';
            // Ikon mata dicoret
            iconElement.innerHTML = '<svg viewBox="0 0 24 24"><path d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.43-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z"/></svg>';
        } else {
            input.type = 'password';
            // Ikon mata normal
            iconElement.innerHTML = '<svg viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/></svg>';
        }
    }
</script>

<?php require __DIR__ . '/footer.php'; ?>