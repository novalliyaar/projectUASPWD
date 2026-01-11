<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/includes/bootstrap.php';
    require_login();

    $judul = trim($_POST['judul'] ?? '');
    $mata_kuliah = trim($_POST['mata_kuliah'] ?? '');
    $deadline = trim($_POST['deadline'] ?? '');

    if ($judul === '' || $mata_kuliah === '' || $deadline === '') {
        flash_set('error', 'Mohon lengkapi judul, mata kuliah, dan deadline.');
        redirect_to('tasks.php#tambah');
    }

    $uid = current_user_id();
    $stmt = $mysqli->prepare("INSERT INTO tasks (user_id, judul, mata_kuliah, deadline, status) VALUES (?, ?, ?, ?, 'pending')");
    if ($stmt) {
        $stmt->bind_param('isss', $uid, $judul, $mata_kuliah, $deadline);
        $ok = $stmt->execute();
        $stmt->close();
        if ($ok) {
            flash_set('success', 'Tugas berhasil ditambahkan.');
        } else {
            flash_set('error', 'Gagal menambahkan tugas. Coba lagi ya.');
        }
    } else {
        flash_set('error', 'Gagal menambahkan tugas. Coba lagi ya.');
    }

    redirect_to('tasks.php#daftar');
}

require_once __DIR__ . '/includes/bootstrap.php';
redirect_to('welcome.php');
?>
