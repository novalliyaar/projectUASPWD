<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_login();

$uid = current_user_id();

$safe = function ($value) {
    return safe($value);
};

$selectedStatus = trim($_GET['status'] ?? '');
$selectedCourse = trim($_GET['mata_kuliah'] ?? '');

$allowedStatus = ['pending', 'selesai'];
if ($selectedStatus !== '' && !in_array($selectedStatus, $allowedStatus, true)) {
    $selectedStatus = '';
}

$courses = [];
$stmt = $mysqli->prepare('SELECT DISTINCT mata_kuliah FROM tasks WHERE user_id = ? ORDER BY mata_kuliah ASC');
if ($stmt) {
    $stmt->bind_param('i', $uid);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($res && ($row = $res->fetch_assoc())) {
        $mk = (string)($row['mata_kuliah'] ?? '');
        if ($mk !== '') {
            $courses[] = $mk;
        }
    }
    $stmt->close();
}

$where = 'user_id = ?';
$types = 'i';
$params = [$uid];

if ($selectedStatus !== '') {
    $where .= ' AND status = ?';
    $types .= 's';
    $params[] = $selectedStatus;
}

if ($selectedCourse !== '') {
    $where .= ' AND mata_kuliah = ?';
    $types .= 's';
    $params[] = $selectedCourse;
}

$tasks = [];
$sql = "SELECT id, judul, mata_kuliah, deadline, status FROM tasks WHERE {$where} ORDER BY created_at DESC, id DESC";
$stmt = $mysqli->prepare($sql);
if ($stmt) {
    stmt_bind_params($stmt, $types, $params);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($res && ($row = $res->fetch_assoc())) {
        $tasks[] = $row;
    }
    $stmt->close();
}

$title = 'TaskHub - Tugas';
$active = 'tasks';
$breadcrumb = [
    ['label' => 'Dashboard', 'href' => 'dashboard.php'],
    ['label' => 'Tugas'],
];
require __DIR__ . '/includes/layout_top.php';
?>

<section class="panel" id="tambah">
    <div class="panel-header">
        <div class="panel-title">
            <h2>Tambah Tugas</h2>
            <span>Satu tugas baru, satu langkah lebih dekat.</span>
        </div>
    </div>
    <div class="panel-body">
        <div class="card">
            <form class="form" action="proses_tambah.php" method="POST" novalidate>
                <div class="form-group">
                    <label for="judul">Judul Tugas</label>
                    <input type="text" id="judul" name="judul" placeholder="Contoh: Kerjakan laporan UAS" required>
                    <div class="helper-text">Tulis singkat dan jelas, biar mudah dicari.</div>
                </div>

                <div class="form-group">
                    <label for="mata_kuliah">Nama Mata Kuliah</label>
                    <input type="text" id="mata_kuliah" name="mata_kuliah" placeholder="Contoh: Pemrograman Web Dasar" required>
                    <div class="helper-text">Gunakan nama yang konsisten untuk memudahkan filter.</div>
                </div>

                <div class="form-group">
                    <label for="deadline">Deadline</label>
                    <input type="date" id="deadline" name="deadline" required>
                    <div class="helper-text">TaskHub akan menandai deadline mepet dan terlewat.</div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i><span>Simpan</span></button>
                    <a href="#daftar" class="btn btn-ghost">Lihat daftar</a>
                </div>
            </form>
        </div>
    </div>
</section>

<section class="panel" id="daftar">
    <div class="panel-header">
        <div class="panel-title">
            <h2>Daftar Tugas</h2>
            <span>Filter dulu kalau tugasmu sudah banyak.</span>
        </div>
    </div>
    <div class="panel-body">
        <form class="filters" method="GET" action="tasks.php" novalidate>
            <div class="filters-row">
                <div class="form-group">
                    <label for="filter_mk">Mata kuliah</label>
                    <select id="filter_mk" name="mata_kuliah">
                        <option value="">Semua</option>
                        <?php foreach ($courses as $mk) { ?>
                            <option value="<?php echo $safe($mk); ?>" <?php echo $selectedCourse === $mk ? 'selected' : ''; ?>><?php echo $safe($mk); ?></option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="filter_status">Status</label>
                    <select id="filter_status" name="status">
                        <option value="">Semua</option>
                        <option value="pending" <?php echo $selectedStatus === 'pending' ? 'selected' : ''; ?>>Belum Selesai</option>
                        <option value="selesai" <?php echo $selectedStatus === 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-secondary"><i class="fa-solid fa-filter" aria-hidden="true"></i><span>Terapkan</span></button>
                <a href="tasks.php#daftar" class="btn btn-ghost">Reset</a>
            </div>
        </form>

        <div class="divider"></div>

        <div class="task-list">
            <?php
            if (!empty($tasks)) {
                foreach ($tasks as $task) {
                    $status = $task['status'] ?? 'pending';
                    $status_class = $status === 'selesai' ? 'badge-completed' : 'badge-pending';
                    $status_text = $status === 'selesai' ? 'Selesai' : 'Belum Selesai';
                    $task_item_class = $status === 'selesai' ? 'task-item task-item--completed' : 'task-item';

                    $id = (int)($task['id'] ?? 0);
                    $judul = $safe($task['judul'] ?? '');
                    $mata_kuliah = $safe($task['mata_kuliah'] ?? '-');
                    $deadline_raw = $safe($task['deadline'] ?? '');

                    $deadline_display = $deadline_raw;
                    $deadline_dt = DateTime::createFromFormat('Y-m-d', $deadline_raw);
                    if ($deadline_dt) {
                        $deadline_display = $deadline_dt->format('d-m-Y');
                    }
                    ?>
                    <div class="<?php echo $task_item_class; ?>" data-deadline="<?php echo $deadline_raw; ?>" data-status="<?php echo $status; ?>">
                        <div class="task-content">
                            <h3><?php echo $judul; ?></h3>
                            <div class="task-subtitle"><?php echo $mata_kuliah; ?></div>
                            <div class="task-meta">
                                <span class="badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                                <span class="task-deadline"><i class="fa-regular fa-calendar" aria-hidden="true"></i><span>Deadline: <?php echo $deadline_display; ?></span></span>
                                <span class="deadline-warning" hidden></span>
                            </div>
                        </div>
                        <div class="task-actions">
                            <a href="detail.php?id=<?php echo $id; ?>" class="btn btn-sm btn-ghost"><i class="fa-regular fa-eye" aria-hidden="true"></i><span>Detail</span></a>
                            <a href="status.php?id=<?php echo $id; ?>" class="btn btn-sm btn-secondary">
                                <?php echo $status === 'selesai' ? '<i class="fa-solid fa-rotate-left" aria-hidden="true"></i><span>Batal</span>' : '<i class="fa-solid fa-check" aria-hidden="true"></i><span>Selesai</span>'; ?>
                            </a>
                            <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-sm btn-warning"><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i><span>Edit</span></a>
                            <a href="hapus.php?id=<?php echo $id; ?>" class="btn btn-sm btn-danger btn-delete"><i class="fa-solid fa-trash" aria-hidden="true"></i><span>Hapus</span></a>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="empty-state">
                        <p class="empty-title">Belum ada tugas</p>
                        <p>Mulai dari atas: isi form <b>Tambah Tugas</b>. Kalau lagi penuh, cukup tambah 1 tugas dulu ya.</p>
                      </div>';
            }
            ?>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <span class="footer-dot" aria-hidden="true"></span>
            <span>TaskHub</span>
        </div>
        <div class="footer-text">Deadline mepet? Filter dulu, kerjakan satu-satu.</div>
    </div>
</footer>

<?php require __DIR__ . '/includes/layout_bottom.php'; ?>

