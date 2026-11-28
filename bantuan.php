<?php
require __DIR__ . '/bootstrap.php';
UserSession::requireLogin();
$uid = UserSession::id();

// Cek Role User
$user = UserSession::user();
$isAdmin = ($user['role'] ?? '') === 'Admin';

$page = 'Bantuan';
$subtitle = 'Panduan penggunaan dan pusat bantuan.';
$pageAction = null;

require __DIR__ . '/header.php';
?>

<style>
    /* Desain FAQ List */
    .faq-list {
        background: #fff;
        border-radius: 8px;
        border: 1px solid var(--border);
        overflow: hidden;
        margin-bottom: 24px;
    }

    .faq-item {
        border-bottom: 1px solid var(--border);
    }

    .faq-item:last-child {
        border-bottom: none;
    }

    .faq-question {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 24px;
        font-size: 15px;
        font-weight: 500;
        color: var(--text);
        cursor: pointer;
        text-decoration: none;
        transition: background 0.2s;
    }

    .faq-question:hover {
        background: #f9fafb;
        color: var(--primary);
    }

    .faq-question .arrow {
        color: #999;
        font-size: 18px;
        transition: transform 0.2s;
    }

    .faq-item.active .faq-question {
        color: var(--primary);
        border-bottom: 1px dashed var(--border);
    }

    .faq-item.active .faq-question .arrow {
        transform: rotate(90deg);
        color: var(--primary);
    }

    .faq-answer {
        display: none;
        padding: 16px 24px 24px;
        font-size: 14px;
        color: #555;
        line-height: 1.6;
        background: #fff;
    }

    .faq-item.active .faq-answer {
        display: block;
    }

    /* Desain Tombol Hubungi Kami (WhatsApp) */
    .btn-hubungi-wrapper {
        position: fixed;
        /* Membuat elemen melayang dan tetap di tempat */
        bottom: 30px;
        /* Jarak dari bawah layar */
        right: 30px;
        /* Jarak dari kanan layar */
        z-index: 9999;
        /* Memastikan berada di atas konten lain */
    }

    .btn-hubungi {
        display: flex;
        align-items: center;
        gap: 12px;
        background: #f58220;
        /* Warna Oranye */
        color: #fff;
        padding: 14px 24px;
        border-radius: 50px;
        font-size: 16px;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(245, 130, 32, 0.3);
        transition: transform 0.2s, background 0.2s;
        border: 2px solid #ffcc99;
    }

    .btn-hubungi:hover {
        background: #e06c10;
        transform: translateY(-3px);
        color: #fff;
    }

    .btn-hubungi svg {
        width: 28px;
        height: 28px;
        fill: currentColor;
    }
</style>

<div style="max-width: 800px; margin: 0 auto; padding-bottom: 100px;">

    <!-- DAFTAR FAQ -->
    <div class="faq-list">
        <!-- Item 1 -->
        <div class="faq-item" onclick="toggleFaq(this)">
            <div class="faq-question">
                Apa Saja Fitur Takify?
                <span class="arrow">›</span>
            </div>
            <div class="faq-answer">
                Takify menyediakan fitur Manajemen Tugas (Tambah, Edit, Hapus), Kategori, Pengingat (Reminder), serta
                fitur kolaborasi antar anggota tim di dalam workspace.
            </div>
        </div>

        <!-- Item 2 -->
        <div class="faq-item" onclick="toggleFaq(this)">
            <div class="faq-question">
                Siapa yang Bisa Menggunakan Takify?
                <span class="arrow">›</span>
            </div>
            <div class="faq-answer">
                Siapa saja bisa mendaftar! Namun, akun pertama yang mendaftar di sistem akan otomatis menjadi Super
                Admin. Anggota tim lainnya bisa diundang atau mendaftar sebagai user biasa.
            </div>
        </div>

        <!-- Item 3 -->
        <div class="faq-item" onclick="toggleFaq(this)">
            <div class="faq-question">
                Apa Keunggulan Takify?
                <span class="arrow">›</span>
            </div>
            <div class="faq-answer">
                Antarmuka yang bersih, mudah digunakan, dilengkapi dengan fitur backup data, log aktivitas, dan sistem
                ulasan (feedback) langsung ke Admin.
            </div>
        </div>

        <!-- Item 4 -->
        <div class="faq-item" onclick="toggleFaq(this)">
            <div class="faq-question">
                Bagaimana Cara Mengubah Foto Profil?
                <span class="arrow">›</span>
            </div>
            <div class="faq-answer">
                Buka halaman <b>Profil</b> melalui menu di pojok kiri bawah sidebar. Pastikan ukuran file maksimal 1 MB
                dengan format JPEG atau PNG.
            </div>
        </div>

        <!-- Item 5 (Khusus Admin) -->
        <?php if ($isAdmin): ?>
            <div class="faq-item" onclick="toggleFaq(this)">
                <div class="faq-question">
                    Bagaimana Cara Mencadangkan (Backup) Data Workspace?
                    <span class="arrow">›</span>
                </div>
                <div class="faq-answer">
                    Buka menu <b>Log & Backup</b> di sidebar. Klik tombol "Buat backup sekarang". Sistem akan membuat file
                    Word (.doc) berisi data tugas, kategori, dan anggota tim.
                </div>
            </div>
        <?php endif; ?>

        <!-- Item 6 -->
        <div class="faq-item" onclick="toggleFaq(this)">
            <div class="faq-question">
                Bagaimana Jika Lupa Password?
                <span class="arrow">›</span>
            </div>
            <div class="faq-answer">
                Di halaman login, klik tautan "Lupa kata sandi?". Anda akan diminta memasukkan email terdaftar, lalu
                sistem akan menampilkan kode verifikasi (mode demo) untuk membuat kata sandi baru.
            </div>
        </div>
    </div>
</div>

<!-- TOMBOL MELAYANG HUBUNGI KAMI -->
<div class="btn-hubungi-wrapper">
    <a href="https://wa.me/62882006907936" target="_blank" class="btn-hubungi">
        Hubungi Kami
        <svg viewBox="0 0 24 24">
            <path
                d="M20 2H4c-1.1 0-1.99.9-1.99 2L2 22l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zM6 9h12v2H6V9zm8 5H6v-2h8v2zm4-6H6V6h12v2z" />
        </svg>
    </a>
</div>

<script>
    // Script untuk buka-tutup FAQ accordion
    function toggleFaq(element) {
        const isActive = element.classList.contains('active');
        if (!isActive) {
            element.classList.add('active');
        } else {
            element.classList.remove('active');
        }
    }
</script>

<?php require __DIR__ . '/footer.php'; ?>