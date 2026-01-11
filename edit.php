<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$uid = current_user_id();
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    flash_set('error', 'Tugas tidak ditemukan.');
    redirect_to('tasks.php#daftar');
}

$taskToEdit = null;
$stmt = $mysqli->prepare('SELECT id, judul, mata_kuliah, deadline, status FROM tasks WHERE id = ? AND user_id = ? LIMIT 1');
if ($stmt) {
    $stmt->bind_param('ii', $id, $uid);
    $stmt->execute();
    $res = $stmt->get_result();
    $taskToEdit = $res ? $res->fetch_assoc() : null;
    $stmt->close();
}

if (!$taskToEdit) {
    flash_set('error', 'Tugas tidak ditemukan.');
    redirect_to('tasks.php#daftar');
}

$title = 'TaskHub - Edit Tugas';
$active = 'tasks';
$breadcrumb = [
    ['label' => 'Dashboard', 'href' => 'dashboard.php'],
    ['label' => 'Tugas', 'href' => 'tasks.php'],
    ['label' => 'Edit'],
];
require __DIR__ . '/includes/layout_top.php';
?>

<section class="panel">
    <div class="panel-header">
        <div class="panel-title">
            <h2>Edit Tugas</h2>
            <span>Update sedikit, biar langkah kamu makin rapi.</span>
        </div>
        <a href="tasks.php#daftar" class="btn btn-ghost">Kembali</a>
    </div>
    <div class="panel-body">
        <div class="card">
            <form class="form" action="proses_edit.php" method="POST" novalidate>
                <input type="hidden" name="id" value="<?php echo (int)($taskToEdit['id'] ?? 0); ?>">

                <div class="form-group">
                    <label for="judul">Judul Tugas</label>
                    <input type="text" id="judul" name="judul" value="<?php echo safe($taskToEdit['judul'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="mata_kuliah">Nama Mata Kuliah</label>
                    <input type="text" id="mata_kuliah" name="mata_kuliah" value="<?php echo safe($taskToEdit['mata_kuliah'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="deadline">Deadline</label>
                    <input type="date" id="deadline" name="deadline" value="<?php echo safe($taskToEdit['deadline'] ?? ''); ?>" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-warning"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i><span>Simpan Perubahan</span></button>
                    <a href="tasks.php#daftar" class="btn btn-ghost">Batal</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
