<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect_to('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');

    if ($username === '' || $password === '' || $confirm === '') {
        flash_set('error', 'Semua field wajib diisi.');
        redirect_to('register.php');
    }

    if (strlen($username) < 3) {
        flash_set('error', 'Username minimal 3 karakter.');
        redirect_to('register.php');
    }

    if ($password !== $confirm) {
        flash_set('error', 'Konfirmasi password tidak sama.');
        redirect_to('register.php');
    }

    if (strlen($password) < 6) {
        flash_set('error', 'Password minimal 6 karakter.');
        redirect_to('register.php');
    }

    $check = $mysqli->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
    if (!$check) {
        flash_set('error', 'Registrasi gagal. Coba lagi ya.');
        redirect_to('register.php');
    }
    $check->bind_param('s', $username);
    $check->execute();
    $res = $check->get_result();
    $exists = $res ? (bool)$res->fetch_assoc() : false;
    $check->close();

    if ($exists) {
        flash_set('error', 'Username sudah dipakai. Coba yang lain ya.');
        redirect_to('register.php');
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    if (!$hash) {
        flash_set('error', 'Registrasi gagal. Coba lagi ya.');
        redirect_to('register.php');
    }

    $stmt = $mysqli->prepare('INSERT INTO users (username, password_hash) VALUES (?, ?)');
    if (!$stmt) {
        flash_set('error', 'Registrasi gagal. Coba lagi ya.');
        redirect_to('register.php');
    }

    $stmt->bind_param('ss', $username, $hash);
    $ok = $stmt->execute();
    $newId = (int)$stmt->insert_id;
    $stmt->close();

    if (!$ok || $newId <= 0) {
        flash_set('error', 'Registrasi gagal. Coba lagi ya.');
        redirect_to('register.php');
    }

    $claim = $mysqli->prepare('UPDATE tasks SET user_id = ? WHERE user_id = 0');
    if ($claim) {
        $claim->bind_param('i', $newId);
        $claim->execute();
        $claim->close();
    }

    session_login(['id' => $newId, 'username' => $username]);
    flash_set('success', 'Akun berhasil dibuat. Selamat datang di TaskHub!');
    redirect_to('dashboard.php');
}

$title = 'TaskHub - Registrasi';
$active = 'register';
$breadcrumb = [
    ['label' => 'Home', 'href' => 'welcome.php'],
    ['label' => 'Registrasi'],
];
require __DIR__ . '/includes/layout_top.php';
?>

<section class="panel">
    <div class="panel-header">
        <div class="panel-title">
            <h2>Registrasi</h2>
            <span>Buat akun mahasiswa agar tugasmu tersimpan per pengguna.</span>
        </div>
        <a href="welcome.php" class="btn btn-ghost">Kembali</a>
    </div>
    <div class="panel-body">
        <div class="card">
            <form class="form" action="register.php" method="POST" novalidate>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Contoh: rani23" required autocomplete="username" maxlength="40">
                    <div class="helper-text">Username harus unik (tidak boleh sama dengan pengguna lain).</div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required autocomplete="new-password">
                    <div class="helper-text">Buat password yang mudah kamu ingat, tapi sulit ditebak.</div>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Konfirmasi Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="Ulangi password" required autocomplete="new-password">
                    <div class="helper-text">Pastikan sama persis dengan password di atas.</div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-user-plus" aria-hidden="true"></i><span>Buat Akun</span></button>
                    <a href="login.php" class="btn btn-secondary">Sudah punya akun?</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
