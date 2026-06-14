<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$conn = getDBConnection();
$backUrl = 'birds.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $petId = sanitizeInput($_POST['t1'] ?? '');

    if ($petId !== '') {
        $check = $conn->prepare("SELECT COUNT(*) as cnt FROM pets WHERE pet_id = ?");
        $check->bind_param('s', $petId);
        $check->execute();
        $exists = $check->get_result()->fetch_assoc()['cnt'] > 0;
        $check->close();

        if ($exists) {
            $stmt = $conn->prepare("DELETE FROM pets WHERE pet_id = ?");
            $stmt->bind_param('s', $petId);
            if ($stmt->execute()) {
                setFlash("Bird $petId deleted successfully.");
                header('Location: birds.php');
                exit();
            }
        }
        setFlash('Bird not found or delete failed.', 'error');
    }
}

header('Location: birds.php');
exit();
