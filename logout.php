<?php
require_once __DIR__ . '/includes/bootstrap.php';

session_logout();
flash_set('success', 'Kamu sudah logout. Sampai ketemu lagi!');
redirect_to('welcome.php');

