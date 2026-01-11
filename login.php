<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect_to('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        flash_set('error', 'Username dan password wajib diisi.');
        redirect_to('login.php');
    }

    $stmt = $mysqli->prepare('SELECT id, username, password_hash FROM users WHERE username = ? LIMIT 1');
    if (!$stmt) {
        flash_set('error', 'Login gagal. Coba lagi ya.');
        redirect_to('login.php');
    }

    $stmt->bind_param('s', $username);
    $stmt->execute();
    $res = $stmt->get_result();
    $user = $res ? $res->fetch_assoc() : null;
    $stmt->close();

    if (!$user || empty($user['password_hash']) || !password_verify($password, (string)$user['password_hash'])) {
        flash_set('error', 'Login gagal. Periksa username dan password kamu.');
        redirect_to('login.php');
    }

    session_login($user);
    flash_set('success', 'Berhasil login. Yuk lanjutkan tugasmu.');
    redirect_to('dashboard.php');
}

$title = 'TaskHub - Login';
$active = 'login';
$breadcrumb = [
    ['label' => 'Home', 'href' => 'welcome.php'],
    ['label' => 'Login'],
];
require __DIR__ . '/includes/layout_top.php';
?>

<section class="panel">
    <div class="panel-header">
        <div class="panel-title">
            <h2>Login</h2>
            <span>Masuk untuk mengelola tugas milikmu.</span>
        </div>
        <a href="welcome.php" class="btn btn-ghost">Kembali</a>
    </div>
    <div class="panel-body">
        <div class="card">
            <form class="form" action="login.php" method="POST" novalidate>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Contoh: rani23" required autocomplete="username" maxlength="40">
                    <div class="helper-text">Gunakan username yang kamu daftarkan.</div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">
                    <div class="helper-text">Password kamu tersimpan aman dengan hashing.</div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i><span>Masuk</span></button>
                    <a href="register.php" class="btn btn-secondary">Belum punya akun?</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>

