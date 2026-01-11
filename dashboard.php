<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$uid = current_user_id();

$totalTasks = 0;
$completedTasks = 0;
$pendingTasks = 0;

$stmt = $mysqli->prepare("SELECT COUNT(*) AS total, COALESCE(SUM(status = 'selesai'), 0) AS completed FROM tasks WHERE user_id = ?");
if ($stmt) {
    $stmt->bind_param('i', $uid);
    $stmt->execute();
    $res = $stmt->get_result();
    $row = $res ? $res->fetch_assoc() : null;
    $totalTasks = (int)($row['total'] ?? 0);
    $completedTasks = (int)($row['completed'] ?? 0);
    $pendingTasks = $totalTasks - $completedTasks;
    $stmt->close();
}

$title = 'TaskHub - Dashboard';
$active = 'dashboard';
$breadcrumb = [
    ['label' => 'Dashboard'],
];
require __DIR__ . '/includes/layout_top.php';
?>

<section class="hero">
    <div class="hero-content">
        <h2>Dashboard</h2>
        <p>Lihat progresmu hari ini, lalu pilih satu tugas yang paling penting.</p>
    </div>
    <div class="hero-actions">
        <a href="tasks.php#tambah" class="btn btn-primary"><i class="fa-solid fa-circle-plus" aria-hidden="true"></i><span>Tambah Tugas</span></a>
        <a href="tasks.php" class="btn btn-secondary"><i class="fa-solid fa-list-check" aria-hidden="true"></i><span>Lihat Tugas</span></a>
    </div>
</section>

<section class="summary" aria-label="Ringkasan tugas">
    <div class="summary-card summary-card--primary">
        <div class="summary-top">
            <div class="summary-label">Total Tugas</div>
            <div class="summary-icon" aria-hidden="true"><i class="fa-solid fa-layer-group"></i></div>
        </div>
        <div class="summary-value"><?php echo $totalTasks; ?></div>
    </div>
    <div class="summary-card">
        <div class="summary-top">
            <div class="summary-label">Belum Selesai</div>
            <div class="summary-icon summary-icon--pending" aria-hidden="true"><i class="fa-solid fa-hourglass-half"></i></div>
        </div>
        <div class="summary-value"><?php echo $pendingTasks; ?></div>
    </div>
    <div class="summary-card">
        <div class="summary-top">
            <div class="summary-label">Selesai</div>
            <div class="summary-icon summary-icon--done" aria-hidden="true"><i class="fa-solid fa-check"></i></div>
        </div>
        <div class="summary-value"><?php echo $completedTasks; ?></div>
    </div>
</section>

<section class="section">
    <div class="section-head">
        <div>
            <h2>Ritme yang enak</h2>
            <p>Kalau bingung mulai dari mana, pilih deadline terdekat dulu.</p>
        </div>
        <a href="tasks.php" class="btn btn-ghost">Buka Tugas</a>
    </div>

    <div class="tips-grid">
        <div class="tip-card">
            <div class="tip-icon" aria-hidden="true"><i class="fa-solid fa-bullseye"></i></div>
            <div class="tip-body">
                <div class="tip-title">Fokus 1 hal dulu</div>
                <div class="tip-text">Satu tugas selesai lebih baik daripada banyak tugas setengah jalan.</div>
            </div>
        </div>
        <div class="tip-card">
            <div class="tip-icon" aria-hidden="true"><i class="fa-solid fa-clock"></i></div>
            <div class="tip-body">
                <div class="tip-title">25 menit, lalu rehat</div>
                <div class="tip-text">Pakai pola 25/5 biar kamu nggak cepat capek.</div>
            </div>
        </div>
        <div class="tip-card">
            <div class="tip-icon" aria-hidden="true"><i class="fa-solid fa-sparkles"></i></div>
            <div class="tip-body">
                <div class="tip-title">Progres itu nyata</div>
                <div class="tip-text">Setiap centang bikin kamu makin dekat ke target semester.</div>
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
        <div class="footer-text">Tugasmu hanya terlihat oleh akunmu sendiri.</div>
    </div>
</footer>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>

