<?php
require __DIR__ . '/bootstrap.php';
UserSession::requireLogin();

$page = 'Kebijakan Privasi';
$subtitle = 'Perlindungan data dan privasi pengguna.';
require __DIR__ . '/header.php';
?>

<style>
    /* Menggunakan style yang sama dengan Syarat & Ketentuan */
    .legal-container {
        max-width: 800px;
        margin: 0 auto;
        background: #fff;
        padding: 40px;
        border-radius: 8px;
        border: 1px solid var(--border);
        position: relative;
        margin-bottom: 100px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
    }

    .legal-content {
        font-size: 14.5px;
        line-height: 1.8;
        color: #333;
    }

    .legal-content h2 {
        font-size: 18px;
        color: var(--primary);
        margin-top: 30px;
        margin-bottom: 12px;
    }

    .legal-content p {
        margin-bottom: 16px;
        text-align: justify;
    }

    .legal-content ul,
    .legal-content ol {
        padding-left: 24px;
        margin-bottom: 16px;
    }

    .legal-content li {
        margin-bottom: 8px;
        text-align: justify;
    }

    .legal-content hr {
        border: 0;
        border-top: 1px solid var(--border);
        margin: 30px 0;
    }

    /* Tombol Scroll Melayang */
    .scroll-hint {
        position: fixed;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        background: #fff;
        border: 1px solid var(--border-strong);
        padding: 10px 20px;
        border-radius: 30px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 500;
        color: #333;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        cursor: pointer;
        z-index: 99;
        transition: opacity 0.3s;
    }

    .scroll-hint svg {
        width: 20px;
        height: 20px;
        fill: var(--primary);
        animation: bounce 1.5s infinite;
    }

    @keyframes bounce {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(5px);
        }
    }
</style>

<div style="display: flex; align-items: center; margin-bottom: 20px; max-width: 800px; margin: 0 auto 20px;">
    <a href="profil.php"
        style="display: flex; align-items: center; gap: 8px; color: #333; font-weight: 600; text-decoration: none;">
        <svg viewBox="0 0 24 24" style="width: 24px; height: 24px; fill: currentColor;">
            <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z" />
        </svg>
        Kembali
    </a>
</div>

<div class="legal-container">
    <div class="legal-content">
        <p><strong>Takify</strong> sangat menghargai privasi dan kepercayaan yang Anda berikan kepada kami. Kebijakan
            Privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, menyimpan, dan melindungi Data Pribadi
            Anda saat Anda menggunakan platform Takify. Dengan menggunakan Layanan kami, Anda menyetujui praktik yang
            dijelaskan dalam Kebijakan Privasi ini.</p>

        <hr>

        <h2>1. Informasi yang Kami Kumpulkan</h2>
        <p>Kami mengumpulkan beberapa jenis informasi untuk memberikan dan meningkatkan kualitas Layanan:</p>
        <ul>
            <li><strong>Data Identitas:</strong> Nama lengkap, alamat email, dan kata sandi (disimpan dalam bentuk
                terenkripsi) saat Anda mendaftar.</li>
            <li><strong>Data Profil:</strong> Informasi opsional yang Anda tambahkan, seperti nomor telepon, jenis
                kelamin, tanggal lahir, dan foto profil.</li>
            <li><strong>Data Konten:</strong> Seluruh data tugas, kategori, deskripsi pekerjaan, dan pengingat
                (reminder) yang Anda buat di dalam sistem.</li>
            <li><strong>Data Log & Aktivitas:</strong> Informasi mengenai interaksi Anda dengan sistem, seperti waktu
                login terakhir, alamat IP (jika ada), serta aktivitas penambahan atau perubahan tugas.</li>
        </ul>

        <h2>2. Penggunaan Data</h2>
        <p>Data yang kami kumpulkan digunakan secara eksklusif untuk:</p>
        <ol>
            <li>Menyediakan fungsionalitas inti aplikasi, seperti menampilkan daftar tugas dan mengirimkan pengingat.
            </li>
            <li>Memverifikasi identitas Anda saat proses masuk (login).</li>
            <li>Menyediakan fitur dukungan pelanggan dan merespons pertanyaan/laporan kendala dari Anda.</li>
            <li>Meningkatkan performa, keamanan, dan pengalaman pengguna pada platform Takify.</li>
            <li>Memenuhi kewajiban hukum yang berlaku.</li>
        </ol>

        <h2>3. Pembagian dan Pengungkapan Data</h2>
        <p>Kami <strong>TIDAK</strong> menjual, menyewakan, atau memperdagangkan Data Pribadi Anda kepada pihak ketiga
            mana pun. Kami hanya membagikan data Anda dalam kondisi berikut:</p>
        <ul>
            <li><strong>Kepatuhan Hukum:</strong> Jika diwajibkan oleh hukum, peraturan, atau perintah pengadilan yang
                sah di Indonesia.</li>
            <li><strong>Penyedia Layanan:</strong> Kepada pihak ketiga (seperti penyedia hosting atau server) yang
                membantu kami mengoperasikan Layanan, dengan kewajiban menjaga kerahasiaan data.</li>
            <li><strong>Administrator Workspace:</strong> Jika Anda menggunakan Takify dalam sebuah tim, Admin tim Anda
                dapat melihat nama, email, dan status keaktifan akun Anda untuk keperluan manajemen internal.</li>
        </ul>

        <h2>4. Penyimpanan dan Keamanan Data</h2>
        <p>Kami menerapkan langkah-langkah keamanan teknis dan organisasi yang wajar untuk melindungi Data Pribadi Anda
            dari akses tidak sah, kehilangan, atau penyalahgunaan. Kata sandi Anda di-hash menggunakan algoritma
            kriptografi yang kuat (BCrypt). Namun, perlu Anda ketahui bahwa tidak ada metode transmisi melalui internet
            atau penyimpanan elektronik yang 100% aman. Oleh karena itu, Anda juga harus menjaga kerahasiaan kredensial
            login Anda sendiri.</p>

        <h2>5. Hak Anda Terhadap Data</h2>
        <p>Sebagai subjek data, Anda memiliki hak-hak berikut:</p>
        <ul>
            <li><strong>Hak Akses dan Pembaruan:</strong> Anda dapat melihat dan memperbarui informasi profil Anda kapan
                saja melalui menu "Profil".</li>
            <li><strong>Hak Penghapusan:</strong> Anda dapat meminta penghapusan Akun dan Data Pribadi Anda dari sistem
                kami dengan menghubungi Admin. Harap dicatat bahwa beberapa data (seperti log backup) mungkin masih
                tersimpan untuk jangka waktu tertentu guna keperluan audit.</li>
            <li><strong>Hak Menarik Persetujuan:</strong> Anda dapat berhenti menggunakan Layanan dan meminta
                penghapusan data jika tidak lagi setuju dengan Kebijakan Privasi ini.</li>
        </ul>

        <h2>6. Cookie dan Teknologi Pelacakan</h2>
        <p>Takify menggunakan sesi (session) dan cookie yang sangat penting (essential cookies) untuk menjaga agar Anda
            tetap masuk ke dalam sistem (login). Kami tidak menggunakan cookie untuk melacak aktivitas Anda di situs web
            lain (tracking pihak ketiga).</p>

        <h2>7. Perubahan Kebijakan Privasi</h2>
        <p>Kami dapat memperbarui Kebijakan Privasi ini dari waktu ke waktu untuk mencerminkan perubahan pada praktik
            kami atau karena alasan hukum. Versi terbaru akan selalu dipublikasikan di halaman ini. Kami menyarankan
            Anda untuk meninjau halaman ini secara berkala.</p>

        <h2>8. Hubungi Kami</h2>
        <p>Jika Anda memiliki pertanyaan, kekhawatiran, atau permintaan terkait dengan Kebijakan Privasi ini atau
            pemrosesan Data Pribadi Anda, silakan hubungi tim dukungan kami melalui menu Bantuan yang tersedia di
            aplikasi.</p>

        <hr>
        <p style="text-align: center; font-size: 13px; color: #888;">Terakhir diperbarui:
            <?= date('d F Y') ?>
        </p>
    </div>
</div>

<div class="scroll-hint" id="scrollBtn" onclick="window.scrollBy({top: window.innerHeight, behavior: 'smooth'})">
    Scroll ke bawah
    <svg viewBox="0 0 24 24">
        <path d="M20 12l-1.41-1.41L13 16.17V4h-2v12.17l-5.58-5.59L4 12l8 8 8-8z" />
    </svg>
</div>

<script>
    window.addEventListener('scroll', function () {
        const btn = document.getElementById('scrollBtn');
        const scrollable = document.documentElement.scrollHeight - window.innerHeight;
        if (window.scrollY >= scrollable - 100) {
            btn.style.opacity = '0'; btn.style.pointerEvents = 'none';
        } else {
            btn.style.opacity = '1'; btn.style.pointerEvents = 'auto';
        }
    });
</script>

<?php require __DIR__ . '/footer.php'; ?>