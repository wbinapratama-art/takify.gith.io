<?php
require __DIR__ . '/bootstrap.php';
UserSession::requireLogin();

$uid = UserSession::id();
$pdo = Database::conn();

// Ambil data pengingat milik user yang sedang login
$stmt = $pdo->prepare("
    SELECT r.remind_at, r.status, r.channel, t.title, t.due_date 
    FROM reminders r 
    JOIN tasks t ON t.id = r.task_id 
    WHERE r.user_id = :uid 
    ORDER BY r.remind_at ASC
");
$stmt->execute(['uid' => $uid]);
$myReminders = $stmt->fetchAll();

$page = 'Pengingat Saya';
$subtitle = 'Daftar pengingat tugas yang akan datang.';
require __DIR__ . '/header.php';
?>

<div class="card">
    <h3>Pengingat Tugas</h3>
    <p class="muted small" style="margin-bottom: 20px;">Daftar pengingat untuk tugas yang belum diselesaikan.</p>

    <div class="table-scroll">
        <table>
            <thead>
                <tr>
                    <th>Waktu Pengingat</th>
                    <th>Judul Tugas</th>
                    <th>Tenggat Waktu</th>
                    <th>Media</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($myReminders as $rem): ?>
                    <tr>
                        <td style="white-space:nowrap; font-weight: 600; color: var(--primary);">
                            <?= date('d M Y, H:i', strtotime($rem['remind_at'])) ?>
                        </td>
                        <td>
                            <b><?= e($rem['title']) ?></b>
                        </td>
                        <td>
                            <?= $rem['due_date'] ? date('d M Y, H:i', strtotime($rem['due_date'])) : '—' ?>
                        </td>
                        <td>
                            <span class="badge"><?= e($rem['channel']) ?></span>
                        </td>
                        <td>
                            <span class="badge <?= $rem['status'] === 'Antre' ? 'status-baru' : 'status-selesai' ?>">
                                <?= e($rem['status']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$myReminders): ?>
                    <tr>
                        <td colspan="5" class="muted" style="text-align:center;padding:30px;">
                            Belum ada pengingat tugas.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>