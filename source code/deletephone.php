<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csId = sanitizeInput($_POST['t1'] ?? '');
    $phone = sanitizeInput($_POST['t2'] ?? '');

    if ($csId !== '' && $phone !== '') {
        $stmt = $conn->prepare("DELETE FROM phone WHERE cs_id = ? AND cs_phone = ?");
        $stmt->bind_param('ss', $csId, $phone);
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            setFlash("Phone number deleted.");
            header('Location: phone.php');
            exit();
        }
        setFlash('Phone record not found.', 'error');
        $stmt->close();
    }
}

header('Location: phone.php');
exit();
