<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = sanitizeInput($_POST['t1'] ?? '');

    if ($id !== '') {
        $check = $conn->prepare("SELECT COUNT(*) as cnt FROM customer WHERE cs_id = ?");
        $check->bind_param('s', $id);
        $check->execute();
        $exists = $check->get_result()->fetch_assoc()['cnt'] > 0;
        $check->close();

        if ($exists) {
            $stmt = $conn->prepare("DELETE FROM customer WHERE cs_id = ?");
            $stmt->bind_param('s', $id);
            if ($stmt->execute()) {
                setFlash("Customer $id deleted successfully.");
                header('Location: customer.php');
                exit();
            }
        }
        setFlash('Customer not found.', 'error');
    }
}

header('Location: customer.php');
exit();
