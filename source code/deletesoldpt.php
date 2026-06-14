<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = sanitizeInput($_POST['t1'] ?? '');
    $petId = sanitizeInput($_POST['t2'] ?? '');

    if ($id !== '' && $petId !== '') {
        $stmt = $conn->prepare("DELETE FROM sold_pets WHERE sd_id = ? AND pet_id = ?");
        $stmt->bind_param('ss', $id, $petId);
        if ($stmt->execute() && $stmt->affected_rows > 0) {
            setFlash("Sold pet record deleted.");
            header('Location: soldpets.php');
            exit();
        }
        setFlash('Record not found.', 'error');
        $stmt->close();
    }
}

header('Location: soldpets.php');
exit();
