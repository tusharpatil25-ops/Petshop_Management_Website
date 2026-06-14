<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = sanitizeInput($_POST['t1'] ?? '');
    $ppId = sanitizeInput($_POST['t2'] ?? '');

    if ($id !== '' && $ppId !== '') {
        $stmt = $conn->prepare("DELETE FROM sold_products WHERE sd_id = ? AND pp_id = ?");
        $stmt->bind_param('ss', $id, $ppId);
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            setFlash("Sold product record deleted.");
            header('Location: soldproducts.php');
            exit();
        }
        setFlash('Record not found.', 'error');
        $stmt->close();
    }
}

header('Location: soldproducts.php');
exit();
