<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$uid = current_user_id();
$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    flash_set('error', 'Tugas tidak ditemukan.');
    redirect_to('tasks.php');
}

$task = null;
$stmt = $mysqli->prepare('SELECT id, judul, mata_kuliah, deadline, status, created_at FROM tasks WHERE id = ? AND user_id = ? LIMIT 1');
if ($stmt) {
    $stmt->bind_param('ii', $id, $uid);
    $stmt->execute();
    $res = $stmt->get_result();
    $task = $res ? $res->fetch_assoc() : null;
    $stmt->close();
}

if (!$task) {
    flash_set('error', 'Tugas tidak ditemukan.');
    redirect_to('tasks.php');
}

$status = (string)($task['status'] ?? 'pending');
$status_text = $status === 'selesai' ? 'Selesai' : 'Belum Selesai';
$status_class = $status === 'selesai' ? 'badge-completed' : 'badge-pending';

$deadline_raw = (string)($task['deadline'] ?? '');
$deadline_display = $deadline_raw;
$deadline_dt = DateTime::createFromFormat('Y-m-d', $deadline_raw);
if ($deadline_dt) {
    $deadline_display = $deadline_dt->format('d-m-Y');
}

$title = 'TaskHub - Detail Tugas';
$active = 'tasks';
$breadcrumb = [
    ['label' => 'Dashboard', 'href' => 'dashboard.php'],
    ['label' => 'Tugas', 'href' => 'tasks.php'],
    ['label' => 'Detail'],
];
require __DIR__ . '/includes/layout_top.php';
?>

<section class="panel">
    <div class="panel-header">
        <div class="panel-title">
            <h2>Detail Tugas</h2>
            <span>Mode baca saja, biar kamu fokus lihat informasi lengkapnya.</span>
        </div>
        <a href="tasks.php#daftar" class="btn btn-ghost">Kembali</a>
    </div>
    <div class="panel-body">
        <div class="card">
            <div class="detail-grid">
                <div class="detail-row">
                    <div class="detail-label">Judul</div>
                    <div class="detail-value"><?php echo safe($task['judul'] ?? ''); ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Mata kuliah</div>
                    <div class="detail-value"><?php echo safe($task['mata_kuliah'] ?? ''); ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Deadline</div>
                    <div class="detail-value"><?php echo safe($deadline_display); ?></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Status</div>
                    <div class="detail-value"><span class="badge <?php echo $status_class; ?>"><?php echo safe($status_text); ?></span></div>
                </div>
            </div>

            <div class="form-actions">
                <a href="status.php?id=<?php echo (int)$task['id']; ?>" class="btn btn-secondary">
                    <?php echo $status === 'selesai' ? '<i class="fa-solid fa-rotate-left" aria-hidden="true"></i><span>Batal Selesai</span>' : '<i class="fa-solid fa-check" aria-hidden="true"></i><span>Tandai Selesai</span>'; ?>
                </a>
                <a href="edit.php?id=<?php echo (int)$task['id']; ?>" class="btn btn-warning"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i><span>Edit</span></a>
                <a href="hapus.php?id=<?php echo (int)$task['id']; ?>" class="btn btn-danger btn-delete"><i class="fa-solid fa-trash" aria-hidden="true"></i><span>Hapus</span></a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>

