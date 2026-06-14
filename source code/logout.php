<?php
require_once __DIR__ . '/includes/auth.php';

$_SESSION = [];
if (session_status() === PHP_SESSION_ACTIVE) {
    session_destroy();
}
session_start();
setFlash('You have been logged out successfully.');
header('Location: login.php');
exit();
