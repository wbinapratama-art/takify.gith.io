<?php
require __DIR__ . '/bootstrap.php';
UserSession::requireLogin();

$uid = UserSession::id();
$pdo = Database::conn();

$stmt = $pdo->prepare(
    'SELECT id, name, email, role, status, avatar, phone, gender, dob, created_at
     FROM users
     WHERE id = :id'
);
$stmt->execute(['id' => $uid]);
$me = $stmt->fetch();

if (!$me) {
    http_response_code(404);
    exit('User data not found.');
}

// Update profile (Teks)
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['action'] ?? '') === 'update-profile'
) {
    verify_csrf();

    $nama = trim($_POST['nama'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    $gender = in_array(
        $_POST['gender'] ?? '',
        ['Male', 'Female', 'Other'],
        true
    ) ? $_POST['gender'] : null;

    $dob = trim($_POST['dob'] ?? '') ?: null;

    if ($nama === '') {
        flash('error', 'Nama tidak boleh kosong.');
    } else {
        $pdo->prepare(
            'UPDATE users
             SET name = :n, phone = :p, gender = :g, dob = :d
             WHERE id = :id'
        )->execute([
                    'n' => $nama,
                    'p' => $phone ?: null,
                    'g' => $gender,
                    'd' => $dob,
                    'id' => $uid,
                ]);

        $_SESSION['user']['nama'] = $nama;

        flash('success', 'Profil berhasil diperbarui.');
    }

    redirect('profil.php');
    exit;
}

$page = 'Profil Saya';
$subtitle = 'Kelola informasi pribadi dan pengaturan akun Anda.';

require __DIR__ . '/header.php';
?>

<style>
    /* CSS Tambahan untuk Menu Profil */
    .profile-layout {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        align-items: start;
    }

    @media (max-width: 850px) {
        .profile-layout {
            grid-template-columns: 1fr;
        }
    }

    .profile-menu-list {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .profile-menu-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid #efefef;
        color: var(--text);
        text-decoration: none;
        transition: background 0.2s;
        cursor: pointer;
    }

    .profile-menu-item:hover {
        background: #f9f9f9;
        text-decoration: none;
        color: var(--text);
    }

    .profile-menu-item:last-child {
        border-bottom: none;
    }

    .profile-menu-left {
        display: flex;
        align-items: center;
        gap: 16px;
        font-size: 14px;
        font-weight: 500;
    }

    .profile-menu-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        color: #333;
    }

    .profile-menu-icon svg {
        width: 20px;
        height: 20px;
        fill: currentColor;
    }

    .profile-menu-right {
        color: #999;
    }

    .profile-menu-right svg {
        width: 18px;
        height: 18px;
        fill: currentColor;
    }

    .text-danger {
        color: #dc3545 !important;
    }

    .text-danger .profile-menu-icon {
        color: #dc3545;
    }

    /* Form CSS */
    .shopee-card {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        padding: 30px;
        margin-bottom: 24px;
    }

    .shopee-form-row {
        display: flex;
        align-items: flex-start;
        margin-bottom: 20px;
    }

    .shopee-label {
        width: 140px;
        text-align: right;
        color: #555;
        font-size: 14px;
        padding-top: 10px;
        padding-right: 20px;
        flex-shrink: 0;
    }

    .shopee-input-wrapper {
        flex: 1;
        min-width: 0;
    }

    .shopee-input {
        box-sizing: border-box;
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #dbdbdb;
        border-radius: 4px;
        font-size: 14px;
        color: #333;
        outline: none;
        background: #fff;
    }

    .shopee-input:focus {
        border-color: var(--primary);
    }

    .shopee-input:disabled {
        background: #f5f5f5;
        color: #999;
    }

    .shopee-btn-save {
        background: var(--primary);
        color: #fff;
        border: 1px solid var(--primary);
        padding: 10px 24px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
    }

    .shopee-btn-save:hover {
        background: var(--primary-hover);
    }

    /* Radio Button Standard */
    .radio-group {
        display: flex;
        gap: 24px;
        height: 40px;
        align-items: center;
    }

    .radio-label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        cursor: pointer;
        color: #333;
    }

    .radio-label input[type="radio"] {
        width: 16px !important;
        height: 16px !important;
        min-height: 16px !important;
        margin: 0 !important;
        padding: 0 !important;
        accent-color: var(--primary);
        cursor: pointer;
    }

    /* Avatar Klik */
    .avatar-clickable {
        width: 60px;
        height: 60px;
        font-size: 24px;
        flex-shrink: 0;
        cursor: pointer;
        position: relative;
        border-radius: 50%;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--primary-soft);
        color: var(--primary);
        font-weight: bold;
        transition: opacity 0.2s;
    }

    .avatar-clickable:hover {
        opacity: 0.8;
    }

    .avatar-clickable::after {
        content: "Ganti";
        position: absolute;
        bottom: -20px;
        left: 0;
        right: 0;
        background: rgba(0, 0, 0, 0.6);
        color: #fff;
        font-size: 10px;
        text-align: center;
        padding: 2px 0;
        transition: bottom 0.2s;
    }

    .avatar-clickable:hover::after {
        bottom: 0;
    }
</style>

<div class="profile-layout">
    <!-- KOLOM KIRI: FORM EDIT PROFIL -->
    <div>
        <div class="shopee-card">
            <h3 style="margin-top:0; border-bottom:1px solid #efefef; padding-bottom:15px; margin-bottom:20px;">
                Informasi Pribadi</h3>

            <form method="post" class="form">
                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                <input type="hidden" name="action" value="update-profile">

                <div class="shopee-form-row">
                    <div class="shopee-label">Nama Lengkap</div>
                    <div class="shopee-input-wrapper">
                        <input type="text" name="nama" class="shopee-input" value="<?= e($me['name']) ?>" required>
                    </div>
                </div>

                <div class="shopee-form-row">
                    <div class="shopee-label">Email</div>
                    <div class="shopee-input-wrapper">
                        <input type="email" class="shopee-input" value="<?= e($me['email']) ?>" disabled>
                    </div>
                </div>

                <div class="shopee-form-row">
                    <div class="shopee-label">Nomor HP</div>
                    <div class="shopee-input-wrapper">
                        <input type="text" name="phone" class="shopee-input" value="<?= e($me['phone'] ?? '') ?>"
                            placeholder="Belum diatur">
                    </div>
                </div>

                <div class="shopee-form-row">
                    <div class="shopee-label">Jenis Kelamin</div>
                    <div class="shopee-input-wrapper">
                        <div class="radio-group">
                            <label class="radio-label">
                                <input type="radio" name="gender" value="Male" <?= $me['gender'] === 'Male' ? 'checked' : '' ?>> Pria
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="gender" value="Female" <?= $me['gender'] === 'Female' ? 'checked' : '' ?>> Wanita
                            </label>
                        </div>
                    </div>
                </div>

                <div class="shopee-form-row">
                    <div class="shopee-label">Tanggal Lahir</div>
                    <div class="shopee-input-wrapper">
                        <input type="date" name="dob" class="shopee-input" value="<?= e($me['dob'] ?? '') ?>">
                    </div>
                </div>

                <div class="shopee-form-row" style="margin-bottom:0;">
                    <div class="shopee-label"></div>
                    <div class="shopee-input-wrapper">
                        <button type="submit" class="shopee-btn-save">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- KOLOM KANAN: MENU PROFIL -->
    <div>
        <!-- Kartu Identitas -->
        <div class="shopee-card" style="display: flex; align-items: center; gap: 16px; padding: 20px;">

            <!-- AVATAR KLIK UNTUK GANTI FOTO -->
            <form action="avatar_action.php" method="post" enctype="multipart/form-data" id="avatar-form"
                style="margin:0;">
                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                <input type="file" name="avatar" id="avatar-input" accept="image/jpeg, image/png" style="display: none;"
                    onchange="document.getElementById('avatar-form').submit();">

                <div class="avatar-clickable" onclick="document.getElementById('avatar-input').click();"
                    title="Klik untuk ganti foto profil">
                    <?php if (!empty($me['avatar']) && file_exists(__DIR__ . '/' . $me['avatar'])): ?>
                        <img src="<?= e($me['avatar']) ?>" alt="Avatar"
                            style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                        <?= strtoupper(substr($me['name'] ?? 'U', 0, 1)) ?>
                    <?php endif; ?>
                </div>
            </form>

            <div>
                <h3 style="margin: 0 0 4px 0; font-size: 16px;"><?= e($me['name']) ?></h3>
                <p class="muted" style="margin: 0; font-size: 13px;"><?= e($me['email']) ?> |
                    <?= e($me['role'] === 'Admin' ? 'Super Admin' : $me['role']) ?>
                </p>
            </div>
        </div>

        <!-- List Menu -->
        <div class="profile-menu-list">
            <a href="ubah_password.php" class="profile-menu-item">
                <div class="profile-menu-left">
                    <span class="profile-menu-icon">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zm-6 9c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2zm3.1-9H8.9V6c0-1.71 1.39-3.1 3.1-3.1 1.71 0 3.1 1.39 3.1 3.1v2z" />
                        </svg>
                    </span>
                    Ubah Password
                </div>
                <div class="profile-menu-right">
                    <svg viewBox="0 0 24 24">
                        <path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z" />
                    </svg>
                </div>
            </a>
            <a href="syarat_ketentuan.php" class="profile-menu-item">
                <div class="profile-menu-left">
                    <span class="profile-menu-icon">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z" />
                        </svg>
                    </span>
                    Syarat & Ketentuan
                </div>
                <div class="profile-menu-right">
                    <svg viewBox="0 0 24 24">
                        <path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z" />
                    </svg>
                </div>
            </a>
            <a href="kebijakan_privasi.php" class="profile-menu-item">
                <div class="profile-menu-left">
                    <span class="profile-menu-icon">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.99h7c-.53 4.12-3.28 7.79-7 8.94V12H5V6.3l7-3.11v8.8z" />
                        </svg>
                    </span>
                    Kebijakan Privasi
                </div>
                <div class="profile-menu-right">
                    <svg viewBox="0 0 24 24">
                        <path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z" />
                    </svg>
                </div>
            </a>
            <a href="bantuan.php" class="profile-menu-item">
                <div class="profile-menu-left">
                    <span class="profile-menu-icon">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z" />
                        </svg>
                    </span>
                    Bantuan
                </div>
                <div class="profile-menu-right">
                    <svg viewBox="0 0 24 24">
                        <path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z" />
                    </svg>
                </div>
            </a>
            <a href="logout.php" class="profile-menu-item text-danger">
                <div class="profile-menu-left">
                    <span class="profile-menu-icon">
                        <svg viewBox="0 0 24 24">
                            <path
                                d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z" />
                        </svg>
                    </span>
                    Keluar
                </div>
                <div class="profile-menu-right">
                    <svg viewBox="0 0 24 24">
                        <path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z" />
                    </svg>
                </div>
            </a>
        </div>
    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>