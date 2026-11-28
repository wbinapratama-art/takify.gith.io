<?php
require __DIR__ . '/bootstrap.php';
UserSession::requireLogin();

$page = 'Syarat & Ketentuan';
$subtitle = 'Ketentuan hukum penggunaan layanan Takify.';
require __DIR__ . '/header.php';
?>

<style>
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
        <p><strong>Selamat datang di Takify.</strong></p>
        <p>Harap baca Syarat dan Ketentuan ini dengan saksama sebelum Anda menggunakan aplikasi, situs web, dan layanan
            yang disediakan oleh Takify ("Layanan"). Dengan mengakses, mendaftar, atau menggunakan Layanan, Anda
            dianggap telah membaca, memahami, dan menyetujui untuk terikat oleh seluruh isi Syarat dan Ketentuan ini.
            Jika Anda tidak menyetujui salah satu bagian dari ketentuan ini, mohon untuk tidak menggunakan Layanan kami.
        </p>

        <hr>

        <h2>1. Definisi</h2>
        <ul>
            <li><strong>"Takify"</strong> atau <strong>"Kami"</strong> merujuk pada platform manajemen tugas digital
                beserta pengembang, afiliasi, dan perwakilannya.</li>
            <li><strong>"Pengguna"</strong> atau <strong>"Anda"</strong> merujuk pada individu yang mendaftar,
                mengakses, atau menggunakan Layanan Takify.</li>
            <li><strong>"Akun"</strong> adalah identitas digital unik yang diberikan kepada Pengguna untuk mengakses
                fitur Layanan.</li>
            <li><strong>"Konten"</strong> mencakup semua teks, data, informasi, tugas, kategori, gambar, atau materi
                lain yang diunggah atau dibuat oleh Pengguna di dalam sistem.</li>
        </ul>

        <h2>2. Pendaftaran Akun dan Keamanan</h2>
        <p>Untuk menggunakan fitur utama Takify, Anda harus mendaftarkan Akun. Anda setuju untuk:</p>
        <ol>
            <li>Memberikan informasi yang akurat, lengkap, dan terkini (seperti nama dan email).</li>
            <li>Menjaga kerahasiaan kata sandi (password) dan bertanggung jawab penuh atas semua aktivitas yang terjadi
                di bawah Akun Anda.</li>
            <li>Segera memberi tahu Kami jika terdapat penggunaan tidak sah atau pelanggaran keamanan atas Akun Anda.
            </li>
            <li>Takify berhak menolak, menangguhkan, atau menghapus Akun jika ditemukan pelanggaran terhadap ketentuan
                ini atau jika informasi yang diberikan terbukti palsu.</li>
        </ol>

        <h2>3. Hak dan Kewajiban Pengguna</h2>
        <p>Sebagai Pengguna, Anda memiliki hak untuk mengelola tugas, membuat kategori, serta mengubah profil Anda.
            Namun, Anda dilarang menggunakan Layanan untuk:</p>
        <ul>
            <li>Mengunggah atau menyebarkan materi yang melanggar hak cipta, merek dagang, atau hak kekayaan intelektual
                pihak lain.</li>
            <li>Menyebarkan virus, malware, atau kode berbahaya lainnya yang dapat merusak sistem Takify atau perangkat
                pengguna lain.</li>
            <li>Melakukan aktivitas peretasan, mencoba mengakses akun pengguna lain, atau mengumpulkan data secara
                ilegal (scraping).</li>
            <li>Menggunakan Layanan untuk tujuan ilegal, penipuan, atau kegiatan yang melanggar hukum yang berlaku di
                Republik Indonesia.</li>
        </ul>

        <h2>4. Hak Kekayaan Intelektual</h2>
        <p>Seluruh desain antarmuka, kode program, logo, dan materi visual yang ada pada Takify adalah milik Kami dan
            dilindungi oleh undang-undang hak cipta. Anda tidak diperkenankan untuk menyalin, memodifikasi,
            mendistribusikan, atau menjual kembali bagian mana pun dari Layanan tanpa izin tertulis dari Kami. Meskipun
            demikian, Anda tetap memiliki hak penuh atas data dan konten yang Anda buat di dalam Akun Anda.</p>

        <h2>5. Pembatasan Tanggung Jawab</h2>
        <p>Layanan Takify disediakan "sebagaimana adanya" (as is) dan "sebagaimana tersedia" (as available). Kami tidak
            menjamin bahwa Layanan akan selalu bebas dari kesalahan (error), gangguan server, atau serangan siber. Dalam
            batas maksimum yang diizinkan oleh hukum, Kami tidak bertanggung jawab atas kerugian langsung, tidak
            langsung, insidental, atau konsekuensial yang timbul dari:</p>
        <ul>
            <li>Kehilangan data (walaupun kami menyediakan fitur backup manual, sangat disarankan Pengguna melakukan
                pencadangan secara berkala).</li>
            <li>Gangguan bisnis atau kehilangan keuntungan akibat penggunaan atau ketidakmampuan menggunakan Layanan.
            </li>
            <li>Tindakan pihak ketiga yang mengakses Akun Anda tanpa izin.</li>
        </ul>

        <h2>6. Penghentian Layanan</h2>
        <p>Kami berhak untuk menangguhkan atau mengakhiri akses Anda terhadap Layanan kapan saja, tanpa pemberitahuan
            sebelumnya, jika Kami mencurigai adanya pelanggaran berat terhadap Syarat dan Ketentuan ini. Anda juga dapat
            berhenti menggunakan Layanan dan menonaktifkan Akun Anda kapan saja.</p>

        <h2>7. Perubahan Syarat dan Ketentuan</h2>
        <p>Takify dapat mengubah, memodifikasi, atau memperbarui Syarat dan Ketentuan ini dari waktu ke waktu. Setiap
            perubahan akan diinformasikan melalui notifikasi di dalam aplikasi atau pembaruan pada halaman ini.
            Penggunaan Layanan secara berkelanjutan setelah adanya perubahan berarti Anda menyetujui ketentuan yang
            baru.</p>

        <h2>8. Hukum yang Berlaku</h2>
        <p>Syarat dan Ketentuan ini diatur dan ditafsirkan sesuai dengan hukum yang berlaku di Republik Indonesia.
            Segala sengketa yang timbul terkait dengan penggunaan Layanan akan diselesaikan secara musyawarah mufakat
            terlebih dahulu, sebelum dibawa ke jalur hukum yang berwenang.</p>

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