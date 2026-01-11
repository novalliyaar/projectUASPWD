<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect_to('dashboard.php');
}

redirect_to('welcome.php');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskHub - Daftar Tugas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <?php
        $safe = function ($value) {
            return htmlspecialchars(htmlspecialchars_decode((string)$value, ENT_QUOTES), ENT_QUOTES);
        };

        $page = $_GET['page'] ?? 'welcome';
        $isTasksPage = $page === 'tasks';

        require_once __DIR__ . '/koneksi.php';

        $tasks = [];
        $totalTasks = 0;
        $completedTasks = 0;
        $pendingTasks = 0;

        $countSql = "SELECT COUNT(*) AS total, COALESCE(SUM(status = 'selesai'), 0) AS completed FROM tasks";
        if ($countRes = $mysqli->query($countSql)) {
            $row = $countRes->fetch_assoc();
            $totalTasks = (int)($row['total'] ?? 0);
            $completedTasks = (int)($row['completed'] ?? 0);
            $pendingTasks = $totalTasks - $completedTasks;
            $countRes->free();
        }

        if ($isTasksPage) {
            $listSql = "SELECT id, judul, mata_kuliah, deadline, status FROM tasks ORDER BY created_at DESC, id DESC";
            if ($listRes = $mysqli->query($listSql)) {
                while ($row = $listRes->fetch_assoc()) {
                    $tasks[] = $row;
                }
                $listRes->free();
            }
        }
        ?>

        <header class="app-header">
            <div class="brand">
                <div class="brand-badge" aria-hidden="true"><span class="brand-glyph"></span></div>
                <div>
                    <h1 class="brand-name"><span class="brand-name-accent">Task</span>Hub</h1>
                    <p>Kelola tugasmu dengan lebih teratur dan efisien.</p>
                    <p data-user-greeting hidden>Halo, <span data-user-name>Teman</span>!</p>
                </div>
            </div>
        </header>

        <?php if ($page === 'welcome') { ?>
            <section class="welcome">
                <div class="welcome-card">
                    <div class="welcome-content">
                        <h2>Selamat Datang di TaskHub</h2>
                        <p>Mulai perjalanan kecilmu hari ini. Satu tugas selesai, satu langkah lebih dekat ke tujuan.</p>
                    </div>
                    <div class="welcome-actions">
                        <a href="index.php?page=tasks" class="btn btn-primary" id="startBtn">Mulai</a>
                    </div>
                </div>
            </section>

            <section class="section">
                <div class="section-head">
                    <div>
                        <h2>Ringkasan</h2>
                        <p>Lihat progres tugasmu secara cepat.</p>
                    </div>
                    <a href="index.php?page=tasks#daftar" class="btn btn-ghost">Buka Daftar</a>
                </div>

                <div class="summary" aria-label="Ringkasan tugas">
                    <div class="summary-card summary-card--primary">
                        <div class="summary-top">
                            <div class="summary-label">Total Tugas</div>
                            <div class="summary-icon" aria-hidden="true">≡</div>
                        </div>
                        <div class="summary-value"><?php echo $totalTasks; ?></div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-top">
                            <div class="summary-label">Belum Selesai</div>
                            <div class="summary-icon summary-icon--pending" aria-hidden="true">•</div>
                        </div>
                        <div class="summary-value"><?php echo $pendingTasks; ?></div>
                    </div>
                    <div class="summary-card">
                        <div class="summary-top">
                            <div class="summary-label">Selesai</div>
                            <div class="summary-icon summary-icon--done" aria-hidden="true">✓</div>
                        </div>
                        <div class="summary-value"><?php echo $completedTasks; ?></div>
                    </div>
                </div>
            </section>

            <section class="section">
                <div class="section-head">
                    <div>
                        <h2>Tips & Info</h2>
                        <p>Strategi sederhana biar tugas tidak menumpuk.</p>
                    </div>
                </div>

                <div class="tips-grid">
                    <div class="tip-card">
                        <div class="tip-icon" aria-hidden="true">💡</div>
                        <div class="tip-body">
                            <div class="tip-title">Mulai dari deadline terdekat</div>
                            <div class="tip-text">Kerjakan tugas dengan deadline terdekat terlebih dahulu agar tidak menumpuk di akhir.</div>
                        </div>
                    </div>
                    <div class="tip-card">
                        <div class="tip-icon" aria-hidden="true">⏱️</div>
                        <div class="tip-body">
                            <div class="tip-title">Pakai blok waktu 25 menit</div>
                            <div class="tip-text">Coba fokus 25 menit, istirahat 5 menit, lalu lanjut. Lebih mudah konsisten.</div>
                        </div>
                    </div>
                    <div class="tip-card">
                        <div class="tip-icon" aria-hidden="true">✅</div>
                        <div class="tip-body">
                            <div class="tip-title">Selesaikan 1 hal kecil dulu</div>
                            <div class="tip-text">Bagi tugas besar jadi langkah kecil. Centang satu per satu bikin progres terasa.</div>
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
                    
                </div>
            </footer>
        <?php } elseif ($page === 'name') { ?>
            <section class="panel" id="nama">
                <div class="panel-header">
                    <div class="panel-title">
                        <h2>Kenalan dulu</h2>
                        <span>Kita bikin TaskHub terasa lebih personal.</span>
                    </div>
                    <a href="index.php?page=welcome" class="btn btn-ghost">Kembali</a>
                </div>
                <div class="panel-body">
                    <div class="card">
                        <div class="hero-content name-intro">
                            <h2>Hal kecil yang bikin beda</h2>
                            <p>Setiap tugas itu berat kalau dipikirin bareng-bareng. Tapi kalau pelan-pelan, satu per satu, kamu pasti bisa.</p>
                        </div>
                        <form class="form" id="nameForm" novalidate>
                            <div class="form-group">
                                <label for="userNameInput">Nama kamu</label>
                                <input type="text" id="userNameInput" name="user_name" placeholder="Contoh: Rani" autocomplete="name" required maxlength="32">
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">Lanjut ke Tugas</button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>

            <footer class="footer">
                <div class="footer-inner">
                    <div class="footer-brand">
                        <span class="footer-dot" aria-hidden="true"></span>
                        <span>TaskHub</span>
                    </div>
                    <div class="footer-text">Nama disimpan di browser (bukan ke <code>tasks.json</code>).</div>
                </div>
            </footer>
        <?php } else { ?>
            <section class="summary" aria-label="Ringkasan tugas">
                <div class="summary-card summary-card--primary">
                    <div class="summary-top">
                        <div class="summary-label">Total Tugas</div>
                        <div class="summary-icon" aria-hidden="true">≡</div>
                    </div>
                    <div class="summary-value"><?php echo $totalTasks; ?></div>
                </div>
                <div class="summary-card">
                    <div class="summary-top">
                        <div class="summary-label">Belum Selesai</div>
                        <div class="summary-icon summary-icon--pending" aria-hidden="true">•</div>
                    </div>
                    <div class="summary-value"><?php echo $pendingTasks; ?></div>
                </div>
                <div class="summary-card">
                    <div class="summary-top">
                        <div class="summary-label">Selesai</div>
                        <div class="summary-icon summary-icon--done" aria-hidden="true">✓</div>
                    </div>
                    <div class="summary-value"><?php echo $completedTasks; ?></div>
                </div>
            </section>

            <section class="panel" id="tambah">
                <div class="panel-header">
                    <div class="panel-title">
                        <h2>Tambah Tugas</h2>
                        <span>Lengkapi judul, mata kuliah, dan deadline.</span>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="card">
                        <form class="form" action="proses_tambah.php" method="POST" novalidate>
                            <div class="form-group">
                                <label for="judul">Judul Tugas</label>
                                <input type="text" id="judul" name="judul" placeholder="Contoh: Kerjakan laporan UAS" required>
                            </div>

                            <div class="form-group">
                                <label for="mata_kuliah">Nama Mata Kuliah</label>
                                <input type="text" id="mata_kuliah" name="mata_kuliah" placeholder="Contoh: Pemrograman Web Dasar" required>
                            </div>

                            <div class="form-group">
                                <label for="deadline">Deadline</label>
                                <input type="date" id="deadline" name="deadline" required>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">Simpan Tugas</button>
                                <a href="#daftar" class="btn btn-ghost">Lihat Daftar</a>
                            </div>
                        </form>
                    </div>
                </div>
            </section>

            <section class="panel" id="daftar">
                <div class="panel-header">
                    <div class="panel-title">
                        <h2>Daftar Tugas</h2>
                        <span>Gunakan tombol aksi untuk edit, hapus, atau ubah status.</span>
                    </div>
                    <a href="#tambah" class="btn btn-primary">+ Tambah Tugas</a>
                </div>

                <div class="panel-body">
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
                                            <span class="task-deadline">📅 Deadline: <?php echo $deadline_display; ?></span>
                                            <span class="deadline-warning" hidden></span>
                                        </div>
                                    </div>
                                    <div class="task-actions">
                                        <a href="status.php?id=<?php echo $id; ?>" class="btn btn-sm btn-secondary">
                                            <?php echo $status === 'selesai' ? 'Batal' : 'Selesai'; ?>
                                        </a>
                                        <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="hapus.php?id=<?php echo $id; ?>" class="btn btn-sm btn-danger btn-delete">Hapus</a>
                                    </div>
                                </div>
                                <?php
                            }
                        } else {
                            echo '<div class="empty-state">
                                    <p class="empty-title">Belum ada tugas</p>
                                    <p>Mulai dari sini: isi form <b>Tambah Tugas</b> di atas.</p>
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
                    <div class="footer-text">Tetap produktif, satu tugas selesai setiap hari.</div>
                </div>
            </footer>
        <?php } ?>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
