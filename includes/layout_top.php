<?php
$title = $title ?? 'TaskHub';
$active = $active ?? '';
$breadcrumb = $breadcrumb ?? [];
$flash = flash_get();
$cssVersion = @filemtime(__DIR__ . '/../css/style.css') ?: time();
$faVersion = '6.5.0';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo safe($title); ?></title>
    <link rel="stylesheet" href="css/style.css?v=<?php echo $cssVersion; ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/<?php echo $faVersion; ?>/css/all.min.css" referrerpolicy="no-referrer">
</head>
<body>
    <div class="container">
        <header class="app-header">
            <div class="brand">
                <div class="brand-badge" aria-hidden="true"><span class="brand-glyph"></span></div>
                <div>
                    <h1 class="brand-name"><span class="brand-name-accent">Task</span>Hub</h1>
                    <p>Kelola tugasmu dengan lebih teratur dan efisien.</p>
                    <?php if (is_logged_in()) { ?>
                        <p class="brand-greeting">Halo, <b><?php echo safe(current_username()); ?></b>!</p>
                    <?php } ?>
                </div>
            </div>

            <nav class="nav">
                <?php if (is_logged_in()) { ?>
                    <a class="nav-link <?php echo $active === 'dashboard' ? 'is-active' : ''; ?>" href="dashboard.php"><i class="fa-solid fa-chart-simple" aria-hidden="true"></i><span>Dashboard</span></a>
                    <a class="nav-link <?php echo $active === 'tasks' ? 'is-active' : ''; ?>" href="tasks.php"><i class="fa-solid fa-list-check" aria-hidden="true"></i><span>Tugas</span></a>
                    <a class="nav-link" href="tasks.php#tambah"><i class="fa-solid fa-circle-plus" aria-hidden="true"></i><span>Tambah</span></a>
                    <a class="nav-link" href="logout.php"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i><span>Logout</span></a>
                <?php } else { ?>
                    <a class="nav-link <?php echo $active === 'welcome' ? 'is-active' : ''; ?>" href="welcome.php"><i class="fa-solid fa-house" aria-hidden="true"></i><span>Home</span></a>
                    <a class="nav-link <?php echo $active === 'login' ? 'is-active' : ''; ?>" href="login.php"><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i><span>Login</span></a>
                    <a class="nav-link <?php echo $active === 'register' ? 'is-active' : ''; ?>" href="register.php"><i class="fa-solid fa-user-plus" aria-hidden="true"></i><span>Registrasi</span></a>
                <?php } ?>
            </nav>

            <?php if (!empty($breadcrumb)) { ?>
                <div class="breadcrumb" aria-label="Breadcrumb">
                    <?php foreach ($breadcrumb as $index => $crumb) { ?>
                        <?php if ($index > 0) { ?><span class="breadcrumb-sep" aria-hidden="true">/</span><?php } ?>
                        <?php if (!empty($crumb['href'])) { ?>
                            <a class="breadcrumb-link" href="<?php echo safe($crumb['href']); ?>"><?php echo safe($crumb['label']); ?></a>
                        <?php } else { ?>
                            <span class="breadcrumb-current"><?php echo safe($crumb['label']); ?></span>
                        <?php } ?>
                    <?php } ?>
                </div>
            <?php } ?>
        </header>

        <?php if (!empty($flash) && !empty($flash['message'])) { ?>
            <div class="flash flash--<?php echo safe($flash['type'] ?? 'info'); ?>" role="status">
                <div class="flash-icon" aria-hidden="true">
                    <?php
                    $type = (string)($flash['type'] ?? 'info');
                    if ($type === 'success') {
                        echo '<i class="fa-solid fa-circle-check"></i>';
                    } elseif ($type === 'error') {
                        echo '<i class="fa-solid fa-triangle-exclamation"></i>';
                    } else {
                        echo '<i class="fa-solid fa-circle-info"></i>';
                    }
                    ?>
                </div>
                <div class="flash-message"><?php echo safe($flash['message']); ?></div>
            </div>
        <?php } ?>

