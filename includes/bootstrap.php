<?php
session_start();

require_once __DIR__ . '/../koneksi.php';

function safe($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES);
}

function redirect_to($path)
{
    header('Location: ' . $path);
    exit;
}

function flash_set($type, $message)
{
    $_SESSION['flash'] = [
        'type' => (string)$type,
        'message' => (string)$message,
    ];
}

function flash_get()
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function is_logged_in()
{
    return !empty($_SESSION['user']) && !empty($_SESSION['user']['id']);
}

function current_user_id()
{
    return (int)($_SESSION['user']['id'] ?? 0);
}

function current_username()
{
    return (string)($_SESSION['user']['username'] ?? '');
}

function require_login()
{
    if (is_logged_in()) {
        return;
    }

    flash_set('info', 'Silakan login dulu ya, supaya tugasmu tersimpan aman.');
    redirect_to('login.php');
}

function session_login($user)
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int)($user['id'] ?? 0),
        'username' => (string)($user['username'] ?? ''),
    ];
}

function session_logout()
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}

function stmt_bind_params($stmt, $types, $params)
{
    $types = (string)$types;
    $params = array_values((array)$params);

    $refs = [];
    $refs[] = &$types;

    foreach ($params as $index => $value) {
        $params[$index] = $value;
        $refs[] = &$params[$index];
    }

    call_user_func_array([$stmt, 'bind_param'], $refs);
}

function db_table_exists($mysqli, $table)
{
    $stmt = $mysqli->prepare('SHOW TABLES LIKE ?');
    if (!$stmt) {
        return false;
    }

    $stmt->bind_param('s', $table);
    $stmt->execute();
    $res = $stmt->get_result();
    $exists = $res ? (bool)$res->fetch_array() : false;
    $stmt->close();
    return $exists;
}

function db_column_exists($mysqli, $table, $column)
{
    $allowedTables = ['tasks', 'users'];
    if (!in_array($table, $allowedTables, true)) {
        return false;
    }

    $sql = sprintf('SHOW COLUMNS FROM `%s` LIKE ?', $table);
    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        return false;
    }

    $stmt->bind_param('s', $column);
    $stmt->execute();
    $res = $stmt->get_result();
    $exists = $res ? (bool)$res->fetch_array() : false;
    $stmt->close();
    return $exists;
}

function db_index_exists($mysqli, $table, $index)
{
    $allowedTables = ['tasks', 'users'];
    if (!in_array($table, $allowedTables, true)) {
        return false;
    }

    $sql = sprintf('SHOW INDEX FROM `%s` WHERE Key_name = ?', $table);
    $stmt = $mysqli->prepare($sql);
    if (!$stmt) {
        return false;
    }

    $stmt->bind_param('s', $index);
    $stmt->execute();
    $res = $stmt->get_result();
    $exists = $res ? (bool)$res->fetch_array() : false;
    $stmt->close();
    return $exists;
}

function ensure_schema($mysqli)
{
    if (!db_table_exists($mysqli, 'users')) {
        $mysqli->query(
            "CREATE TABLE IF NOT EXISTS users (
                id INT NOT NULL AUTO_INCREMENT,
                username VARCHAR(40) NOT NULL,
                password_hash VARCHAR(255) NOT NULL,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                UNIQUE KEY unique_username (username)
            )"
        );
    }

    if (!db_table_exists($mysqli, 'tasks')) {
        $mysqli->query(
            "CREATE TABLE IF NOT EXISTS tasks (
                id INT NOT NULL AUTO_INCREMENT,
                user_id INT NOT NULL DEFAULT 0,
                judul VARCHAR(255) NOT NULL,
                mata_kuliah VARCHAR(255) NOT NULL,
                deadline DATE NOT NULL,
                status ENUM('pending','selesai') NOT NULL DEFAULT 'pending',
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                KEY idx_tasks_user_id (user_id)
            )"
        );
        return;
    }

    if (!db_column_exists($mysqli, 'tasks', 'user_id')) {
        $mysqli->query('ALTER TABLE tasks ADD COLUMN user_id INT NOT NULL DEFAULT 0 AFTER id');
    }

    if (!db_index_exists($mysqli, 'tasks', 'idx_tasks_user_id')) {
        $mysqli->query('ALTER TABLE tasks ADD KEY idx_tasks_user_id (user_id)');
    }

    $hasInvalid = false;
    $check = $mysqli->query('SELECT COUNT(*) AS c FROM tasks WHERE user_id = 0');
    if ($check) {
        $row = $check->fetch_assoc();
        $hasInvalid = (int)($row['c'] ?? 0) > 0;
        $check->free();
    }

    if (!$hasInvalid) {
        $mysqli->query(
            'ALTER TABLE tasks
             ADD CONSTRAINT fk_tasks_user
             FOREIGN KEY (user_id)
             REFERENCES users(id)
             ON DELETE CASCADE
             ON UPDATE CASCADE'
        );
    }
}

ensure_schema($mysqli);
