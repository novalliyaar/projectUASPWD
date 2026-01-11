<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/includes/bootstrap.php';
    require_login();

    $id = (int)($_POST['id'] ?? 0);
    $judul = trim($_POST['judul'] ?? '');
    $mata_kuliah = trim($_POST['mata_kuliah'] ?? '');
    $deadline = trim($_POST['deadline'] ?? '');

    if ($id <= 0 || $judul === '' || $mata_kuliah === '' || $deadline === '') {
        flash_set('error', 'Mohon lengkapi semua field yang wajib diisi.');
        redirect_to('edit.php?id=' . $id);
    }

    $uid = current_user_id();
    $stmt = $mysqli->prepare('UPDATE tasks SET judul = ?, mata_kuliah = ?, deadline = ? WHERE id = ? AND user_id = ?');
    if ($stmt) {
        $stmt->bind_param('sssii', $judul, $mata_kuliah, $deadline, $id, $uid);
        $ok = $stmt->execute();
        $stmt->close();
        if (!$ok) {
            flash_set('error', 'Gagal menyimpan perubahan.');
        } elseif ($mysqli->affected_rows > 0) {
            flash_set('success', 'Perubahan berhasil disimpan.');
        } else {
            $check = $mysqli->prepare('SELECT id FROM tasks WHERE id = ? AND user_id = ? LIMIT 1');
            if ($check) {
                $check->bind_param('ii', $id, $uid);
                $check->execute();
                $res = $check->get_result();
                $exists = $res ? (bool)$res->fetch_assoc() : false;
                $check->close();
                if ($exists) {
                    flash_set('info', 'Tidak ada perubahan yang disimpan.');
                } else {
                    flash_set('error', 'Tugas tidak ditemukan.');
                }
            } else {
                flash_set('error', 'Gagal menyimpan perubahan.');
            }
        }
    } else {
        flash_set('error', 'Gagal menyimpan perubahan.');
    }

    redirect_to('tasks.php#daftar');
}

require_once __DIR__ . '/includes/bootstrap.php';
redirect_to('welcome.php');
?>
