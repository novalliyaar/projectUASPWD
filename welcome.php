<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect_to('dashboard.php');
}

$title = 'TaskHub - Welcome';
$active = 'welcome';
require __DIR__ . '/includes/layout_top.php';
?>

<section class="welcome">
    <div class="welcome-card">
        <div class="welcome-content">
            <h2>Selamat Datang di TaskHub</h2>
            <p>Login dulu ya, biar semua tugasmu tersimpan aman dan bisa kamu lanjut kapan pun.</p>
        </div>
        <div class="welcome-actions">
            <a href="login.php" class="btn btn-primary"><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i><span>Login</span></a>
            <a href="register.php" class="btn btn-secondary"><i class="fa-solid fa-user-plus" aria-hidden="true"></i><span>Registrasi</span></a>
        </div>
    </div>
</section>

<section class="section">
    <div class="section-head">
        <div>
            <h2>Mulai dengan langkah kecil</h2>
            <p>TaskHub bantu kamu fokus: catat, pantau, selesaikan.</p>
        </div>
    </div>

    <div class="tips-grid">
        <div class="tip-card">
            <div class="tip-icon" aria-hidden="true"><i class="fa-solid fa-bolt"></i></div>
            <div class="tip-body">
                <div class="tip-title">Tambah tugas dalam 10 detik</div>
                <div class="tip-text">Tulis judul, mata kuliah, deadline. Sisanya biar TaskHub yang ingetin.</div>
            </div>
        </div>
        <div class="tip-card">
            <div class="tip-icon" aria-hidden="true"><i class="fa-solid fa-calendar-days"></i></div>
            <div class="tip-body">
                <div class="tip-title">Deadline lebih kelihatan</div>
                <div class="tip-text">Tugas yang mepet dan terlewat akan ditandai jelas supaya kamu bisa prioritas.</div>
            </div>
        </div>
        <div class="tip-card">
            <div class="tip-icon" aria-hidden="true"><i class="fa-solid fa-check"></i></div>
            <div class="tip-body">
                <div class="tip-title">Satu centang, satu progres</div>
                <div class="tip-text">Tandai selesai biar ringkasan dashboard kamu makin naik.</div>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <span class="footer-dot" aria-hidden="true"></span>
            <span>TaskHub</span>
        </div>
        <div class="footer-text">Akun kamu terpisah, tugas kamu privat.</div>
    </div>
</footer>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>

