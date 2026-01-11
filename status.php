<?php
if (isset($_GET['id'])) {
    require_once __DIR__ . '/includes/bootstrap.php';
    require_login();

    $uid = current_user_id();
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $stmt = $mysqli->prepare("UPDATE tasks SET status = IF(status = 'selesai', 'pending', 'selesai') WHERE id = ? AND user_id = ?");
        if ($stmt) {
            $stmt->bind_param('ii', $id, $uid);
            $stmt->execute();
            $stmt->close();
            if ($mysqli->affected_rows > 0) {
                flash_set('success', 'Status tugas diperbarui.');
            } else {
                flash_set('error', 'Tugas tidak ditemukan.');
            }
        } else {
            flash_set('error', 'Gagal memperbarui status.');
        }
    }
}

require_once __DIR__ . '/includes/bootstrap.php';
redirect_to('tasks.php#daftar');
?>
