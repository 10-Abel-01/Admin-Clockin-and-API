<?php
require_once __DIR__ . "/../clockin-api/config/connect.php";
session_start();
ob_start();
$base_url = '/clockin';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username == '' || $password == '') {
        $_SESSION['error'] = 'Username dan password wajib diisi.';
        header('Location: ' . $base_url . '/index.php');
        exit;
    }
    $query = "SELECT id_admin, password FROM admin WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();

        if (password_verify($password, $admin['password'])) {
            session_regenerate_id(true);
            $_SESSION['id_admin'] = $admin['id_admin'];
            $_SESSION['loggedin'] = true;
            header('Location: ' . $base_url . '/template/dashboard.php');
            exit;
        } else {
            $_SESSION['error'] = 'Password salah.';
            header('Location: ' . $base_url . '/index.php');
            exit;
        }
    } else {
        $_SESSION['error'] = 'Admin tidak ditemukan.';
        header('Location: ' . $base_url . '/index.php');
        exit;
    }

    $stmt->close();
}
