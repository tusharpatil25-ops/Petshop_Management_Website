<?php
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit();
}

$username = sanitizeInput($_POST['t1'] ?? '');
$password = $_POST['t2'] ?? '';

if (!validatePassword($password)) {
    setFlash('Password must be at least 3 characters.', 'error');
    header('Location: login.php');
    exit();
}

if (validateLogin($username, $password)) {
    $_SESSION['user'] = $username;

    require_once __DIR__ . '/includes/db.php';
    $conn = getDBConnection();

    if ($conn) {
        header('Location: home.php');
        exit();
    }

    setFlash('Database connection failed. Please check configuration.', 'error');
    header('Location: login.php');
    exit();
}

setFlash('Invalid username or password.', 'error');
header('Location: login.php');
exit();
