<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base_url = '/clockin';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    $_SESSION = array();
    session_destroy(); 
    session_start();
    $_SESSION['error'] = 'Silakan login terlebih dahulu untuk mengakses dashboard.';
    
    header('Location: ' . $base_url . '/index.php');
    exit;
}

$timeout = 1800;
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
    session_unset();
    session_destroy();
    session_start();
    $_SESSION['error'] = 'Sesi Anda telah berakhir. Silakan login kembali.';
    header('Location: ' . $base_url . '/index.php');
    exit;
}
$_SESSION['last_activity'] = time();