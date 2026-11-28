<?php
require __DIR__ . '/bootstrap.php';
UserSession::requireLogin();

$user = UserSession::user();
if (($user['role'] ?? '') !== 'Admin') {
    http_response_code(403);
    exit('Akses ditolak. Halaman ini khusus Admin.');
}

$pdo = Database::conn();
$uid = UserSession::id();

$widStmt = $pdo->prepare('SELECT workspace_id FROM users WHERE id=:id');
$widStmt->execute(['id' => $uid]);
$wid = (int) $widStmt->fetchColumn();

$p = $_GET['p'] ?? 'pengguna';
if (!in_array($p, ['pengguna', 'log', 'admin-masukan'], true)) {
    $p = 'pengguna';
}

// ====== Handler POST untuk sub-halaman ======
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    // --- Log & backup: buat backup baru ---
    if ($p === 'log' && $action === 'create-backup') {
        try {
            $result = create_backup($wid);
            $ins = $pdo->prepare("INSERT INTO backup_logs (workspace_id, file_name, file_size, status) VALUES (:w,:f,:s,'Sukses')");
            $ins->execute(['w' => $wid, 'f' => $result['filename'], 's' => $result['size']]);
            log_activity($wid, $uid, 'backup-create', 'Membuat backup: ' . $result['filename']);
            flash('success', 'Backup berhasil dibuat: ' . $result['filename']);
        } catch (Throwable $e) {
            $ins = $pdo->prepare("INSERT INTO backup_logs (workspace_id, file_name, file_size, status) VALUES (:w,'-','-','Gagal')");
            $ins->execute(['w' => $wid]);
            flash('error', 'Backup gagal: ' . $e->getMessage());
        }
        redirect('fitur.php?p=log');
    }

    // --- Kelola masukan: balas feedback ---
    if ($p === 'admin-masukan' && $action === 'reply-feedback') {
        $fbId = (int) ($_POST['feedback_id'] ?? 0);
        $response = trim($_POST['admin_response'] ?? '');
        $newStatus = $_POST['status'] ?? 'Diproses';

        if ($fbId <= 0 || $response === '') {
            flash('error', 'Balasan tidak boleh kosong.');
        } elseif (!in_array($newStatus, ['Baru', 'Diproses', 'Selesai'], true)) {
            flash('error', 'Status tidak valid.');
        } else {
            $upd = $pdo->prepare('UPDATE feedbacks SET admin_response=:r, status=:s WHERE id=:id AND workspace_id=:w');
            $upd->execute(['r' => $response, 's' => $newStatus, 'id' => $fbId, 'w' => $wid]);
            log_activity($wid, $uid, 'feedback-reply', 'Membalas masukan #' . $fbId);
            flash('success', 'Balasan terkirim.');
        }
        redirect('fitur.php?p=admin-masukan');
    }
}

// ====== Ambil data untuk sub-halaman aktif ======
$members = [];
$logs = [];
$backups = [];
$feedbacks = [];
$selectedFeedback = null;

if ($p === 'pengguna') {
    // MENAMPILKAN SEMUA USER BIASA DARI SELURUH DATABASE
    $st = $pdo->prepare("
        SELECT u.id, u.name, u.email, u.role, u.status, u.avatar, u.last_seen_at, u.created_at, w.name AS workspace_name
        FROM users u 
        JOIN workspaces w ON w.id = u.workspace_id
        WHERE u.role != 'Admin' 
        ORDER BY u.role, u.name
    ");
    $st->execute();
    $members = $st->fetchAll();
} elseif ($p === 'log') {
    $st = $pdo->prepare('SELECT al.*, u.name AS user_name FROM activity_logs al LEFT JOIN users u ON u.id=al.user_id WHERE al.workspace_id=:w ORDER BY al.created_at DESC LIMIT 100');
    $st->execute(['w' => $wid]);
    $logs = $st->fetchAll();

    $st = $pdo->prepare('SELECT * FROM backup_logs WHERE workspace_id=:w ORDER BY created_at DESC LIMIT 20');
    $st->execute(['w' => $wid]);
    $backups = $st->fetchAll();
} elseif ($p === 'admin-masukan') {
    $st = $pdo->prepare('SELECT f.*, u.name AS user_name FROM feedbacks f LEFT JOIN users u ON u.id=f.user_id WHERE f.workspace_id=:w ORDER BY FIELD(f.status,"Baru","Diproses","Selesai"), f.created_at DESC');
    $st->execute(['w' => $wid]);
    $feedbacks = $st->fetchAll();

    $selId = (int) ($_GET['fb'] ?? 0);
    foreach ($feedbacks as $f) {
        if ((int) $f['id'] === $selId) {
            $selectedFeedback = $f;
            break;
        }
    }
    if (!$selectedFeedback && $feedbacks)
        $selectedFeedback = $feedbacks[0];
}

$pageTitles = [
    'pengguna' => ['Pengguna & Akses', 'Pantau aktivitas anggota tim Anda.'],
    'log' => ['Log & Backup', 'Pantau aktivitas tim dan unduh cadangan data workspace.'],
    'admin-masukan' => ['Kelola Masukan', 'Balas ulasan dan kelola status masukan dari anggota.'],
];
[$page, $subtitle] = $pageTitles[$p];

require __DIR__ . '/header.php';
?>

<div class="card" style="padding:0;overflow:hidden;">
    <div class="filter-tabs" style="padding:4px 20px 10px;background:#f9fafb;border-bottom:1px solid var(--border);">
        <a href="fitur.php?p=pengguna" class="tab <?= $p === 'pengguna' ? 'active' : '' ?>"
            style="text-decoration:none;">Pengguna & Akses</a>
        <a href="fitur.php?p=log" class="tab <?= $p === 'log' ? 'active' : '' ?>" style="text-decoration:none;">Log &
            Backup</a>
        <a href="fitur.php?p=admin-masukan" class="tab <?= $p === 'admin-masukan' ? 'active' : '' ?>"
            style="text-decoration:none;">Kelola Masukan</a>
    </div>

    <div style="padding:24px;">
        <?php if ($p === 'pengguna'): ?>

            <!-- TABEL DAFTAR ANGGOTA -->
            <section class="member-card">
                <div class="member-card-head">
                    <h3>Daftar Anggota</h3>
                </div>

                <div class="table-scroll">
                    <table class="member-table">
                        <colgroup>
                            <col class="member-col-user">
                            <col class="member-col-role">
                            <col class="member-col-status">
                            <col class="member-col-activity">
                            <col class="member-col-action">
                        </colgroup>
                        <thead>
                            <tr>
                                <th>Pengguna</th>
                                <th>Role</th>
                                <th>Status Pantauan</th>
                                <th>Aktivitas terakhir</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($members as $m):
                                $isMe = ((int) $m['id'] === $uid);
                                $isOnline = UserSession::isOnline($m['last_seen_at']);
                                $initial = strtoupper(substr($m['name'] ?? 'U', 0, 1));
                                $statusClass = $m['status'] === 'Aktif'
                                    ? ($isOnline ? 'is-online' : 'is-offline')
                                    : 'is-inactive';
                                ?>
                                <tr>
                                    <!-- Kolom 1: Pengguna (Avatar, Nama, Email, Workspace) -->
                                    <td>
                                        <div class="member-user">
                                            <?php $hasAvatar = !empty($m['avatar']) && file_exists(__DIR__ . '/' . $m['avatar']); ?>
                                            <div class="member-avatar<?= $hasAvatar ? ' has-image' : '' ?>">
                                                <span><?= e($initial) ?></span>
                                                <?php if ($hasAvatar): ?>
                                                    <img src="<?= e($m['avatar']) ?>" alt="Avatar <?= e($m['name']) ?>" width="48"
                                                        height="48" loading="lazy" decoding="async"
                                                        style="width:48px;height:48px;object-fit:cover;border-radius:50%;display:block;"
                                                        onerror="this.parentElement.classList.remove('has-image'); this.remove()">
                                                <?php endif; ?>
                                            </div>
                                            <div class="member-identity">
                                                <div class="member-name">
                                                    <span class="member-name-text"><?= e($m['name']) ?></span>
                                                </div>
                                                <div class="member-email"><?= e($m['email']) ?></div>
                                                <div style="font-size: 10px; color: var(--muted); margin-top: 2px;">
                                                    <?= e($m['workspace_name'] ?? 'Pusat') ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Kolom 2: Role (Hanya Baca) -->
                                    <td>
                                        <span class="member-pill member-pill-role"
                                            style="display:inline-block; text-align:center;">
                                            <?= e($m['role']) ?>
                                        </span>
                                    </td>

                                    <!-- Kolom 3: Status Pantauan (Hanya Baca) -->
                                    <td>
                                        <span class="member-pill member-pill-status <?= $statusClass ?>"
                                            style="display:inline-block; text-align:center;">
                                            <?= $m['status'] === 'Nonaktif' ? 'Nonaktif' : ($isOnline ? 'Online' : 'Offline') ?>
                                        </span>
                                    </td>

                                    <!-- Kolom 4: Aktivitas Terakhir -->
                                    <td class="member-activity">
                                        <?= $m['last_seen_at'] ? date('d M · H:i', strtotime($m['last_seen_at'])) : 'Belum pernah' ?>
                                    </td>

                                    <!-- Kolom 5: Aksi -->
                                    <td class="member-action">
                                        <!-- Karena read-only, action hanya link ke profil jika ingin melihat -->
                                        <span class="muted" style="font-size: 11px;">Read-only</span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <?php if (!$members): ?>
                                <tr>
                                    <td colspan="5" class="member-empty">Belum ada anggota tim lain yang terdaftar.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

        <?php elseif ($p === 'log'): ?>
            <!-- (Bagian log tetap sama) -->
            <div class="detail-columns">
                <section class="card" style="margin-bottom:0;">
                    <div class="panel-head">
                        <h3 style="margin:0;">Aktivitas terbaru</h3>
                        <small class="muted">100 entri terakhir</small>
                    </div>
                    <div class="table-scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>User</th>
                                    <th>Aksi</th>
                                    <th>Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($logs as $l): ?>
                                    <tr>
                                        <td style="white-space:nowrap;"><?= date('d M H:i', strtotime($l['created_at'])) ?></td>
                                        <td><?= e($l['user_name'] ?? '—') ?></td>
                                        <td><span class="badge"><?= e($l['action_type']) ?></span></td>
                                        <td><?= e($l['description']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (!$logs): ?>
                                    <tr>
                                        <td colspan="4" class="muted" style="text-align:center;padding:30px;">Belum ada
                                            aktivitas.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <aside>
                    <section class="card">
                        <h3>Backup workspace</h3>
                        <p class="muted small">Backup berisi data tugas, kategori, template, feedback, dan anggota dalam
                            format Word (.doc).</p>
                        <form method="post">
                            <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                            <input type="hidden" name="action" value="create-backup">
                            <button class="btn btn-primary btn-block">Buat backup sekarang</button>
                        </form>
                    </section>
                    <section class="card">
                        <h3>Riwayat backup</h3>
                        <?php foreach ($backups as $b): ?>
                            <div class="simple-row">
                                <div>
                                    <b style="font-size:11px;"><?= e($b['file_name']) ?></b>
                                    <small><?= date('d M Y H:i', strtotime($b['created_at'])) ?> ·
                                        <?= e($b['file_size']) ?></small>
                                </div>
                                <?php if ($b['status'] === 'Sukses'): ?>
                                    <a href="admin_download_backup.php?id=<?= (int) $b['id'] ?>" class="btn btn-sm">Unduh</a>
                                <?php else: ?>
                                    <span class="badge badge-tinggi"><?= e($b['status']) ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        <?php if (!$backups): ?>
                            <p class="muted small">Belum ada backup.</p><?php endif; ?>
                    </section>
                </aside>
            </div>

        <?php elseif ($p === 'admin-masukan'): ?>
            <!-- (Bagian masukan tetap sama) -->
            <div class="detail-columns">
                <section class="card" style="margin-bottom:0;">
                    <h3>Daftar masukan (<?= count($feedbacks) ?>)</h3>
                    <?php foreach ($feedbacks as $f): ?>
                        <a href="fitur.php?p=admin-masukan&fb=<?= (int) $f['id'] ?>"
                            class="feedback-list-item <?= $selectedFeedback && (int) $selectedFeedback['id'] === (int) $f['id'] ? 'selected' : '' ?>"
                            style="text-decoration:none;color:inherit;">
                            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                                <b><?= e($f['subject']) ?></b>
                                <span class="badge status-<?= strtolower($f['status']) ?>"><?= e($f['status']) ?></span>
                            </div>
                            <small><?= e($f['user_name'] ?? '—') ?> · <?= date('d M Y', strtotime($f['created_at'])) ?> ·
                                <?= str_repeat('★', (int) $f['rating']) ?></small>
                        </a>
                    <?php endforeach; ?>
                    <?php if (!$feedbacks): ?>
                        <p class="muted">Belum ada masukan.</p><?php endif; ?>
                </section>

                <aside>
                    <?php if ($selectedFeedback): ?>
                        <section class="card">
                            <h3>Balas masukan</h3>
                            <blockquote>
                                <b><?= e($selectedFeedback['subject']) ?></b>
                                <p style="margin-top:6px;"><?= nl2br(e($selectedFeedback['content'])) ?></p>
                            </blockquote>
                            <form method="post" class="form">
                                <input type="hidden" name="_csrf" value="<?= csrf_token() ?>">
                                <input type="hidden" name="action" value="reply-feedback">
                                <input type="hidden" name="feedback_id" value="<?= (int) $selectedFeedback['id'] ?>">
                                <label>Status
                                    <select name="status">
                                        <?php foreach (['Baru', 'Diproses', 'Selesai'] as $s): ?>
                                            <option value="<?= $s ?>" <?= $selectedFeedback['status'] === $s ? 'selected' : '' ?>>
                                                <?= $s ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>
                                <label>Balasan admin
                                    <textarea name="admin_response" rows="5"
                                        required><?= e($selectedFeedback['admin_response'] ?? '') ?></textarea>
                                </label>
                                <button class="btn btn-primary">Kirim balasan</button>
                            </form>
                        </section>
                    <?php else: ?>
                        <section class="card empty">Pilih masukan untuk dibalas.</section>
                    <?php endif; ?>
                </aside>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>