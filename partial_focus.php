<?php
require_once __DIR__ . '/src_database.php';

/**
 * Render slider "Fokus hari ini" untuk halaman login/register.
 * Mengambil 3 tugas aktif pertama dari database.
 */
function render_focus_slider(): void
{
    // JIKA YANG LOGIN ADALAH ADMIN, JANGAN TAMPILKAN APA-APA
    if (isset($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'Admin') {
        return;
    }

    $slides = [];
    try {
        $pdo = Database::conn();

        // Ambil tugas berdasarkan workspace user yang sedang login
        $userId = $_SESSION['user']['id'] ?? 0;

        if ($userId > 0) {
            $stmt = $pdo->prepare(
                "SELECT t.title, t.progress, c.name AS kategori
                 FROM tasks t
                 LEFT JOIN categories c ON c.id = t.category_id
                 WHERE t.workspace_id = (SELECT workspace_id FROM users WHERE id = :uid)
                   AND t.status <> 'Selesai'
                 ORDER BY t.due_date ASC
                 LIMIT 3"
            );
            $stmt->execute(['uid' => $userId]);
            $slides = $stmt->fetchAll() ?: [];
        }
    } catch (Throwable $e) {
        $slides = [];
    }

    // JIKA USER BELUM PUNYA TUGAS, JANGAN TAMPILKAN KOTAK SAMA SEKALI
    if (!$slides) {
        return;
    }
    ?>
    <div class="focus-slider" data-slider>
        <?php foreach ($slides as $i => $s): ?>
            <article class="focus-slide <?= $i === 0 ? 'is-active' : '' ?>" data-slide="<?= $i ?>">
                <small>
                    <?= e($s['kategori'] ?? 'Tugas') ?>
                </small>
                <h3>
                    <?= e($s['title']) ?>
                </h3>
                <div class="progress"><span style="width:<?= (int) $s['progress'] ?>%"></span></div>
                <p>
                    <?= (int) $s['progress'] ?>% selesai
                </p>
            </article>
        <?php endforeach; ?>
        <div class="focus-slider-dots">
            <?php foreach ($slides as $i => $s): ?>
                <button type="button" class="<?= $i === 0 ? 'is-active' : '' ?>" data-dot="<?= $i ?>"
                    aria-label="Slide <?= $i + 1 ?>"></button>
            <?php endforeach; ?>
        </div>
    </div>
    <script>
        (function () {
            document.querySelectorAll('[data-slider]').forEach(function (slider) {
                var slides = slider.querySelectorAll('[data-slide]');
                var dots = slider.querySelectorAll('[data-dot]');
                if (slides.length < 2) return;
                var idx = 0;
                function show(n) {
                    idx = n;
                    slides.forEach(function (s, i) { s.classList.toggle('is-active', i === n); });
                    dots.forEach(function (d, i) { d.classList.toggle('is-active', i === n); });
                }
                dots.forEach(function (d, i) {
                    d.addEventListener('click', function () { show(i); });
                });
                setInterval(function () { show((idx + 1) % slides.length); }, 4000);
            });
        })();
    </script>
    <?php
}