<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$conn = getDBConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ppId = sanitizeInput($_POST['t1'] ?? '');

    if ($ppId !== '') {
        $check = $conn->prepare("SELECT COUNT(*) as cnt FROM pet_products WHERE pp_id = ?");
        $check->bind_param('s', $ppId);
        $check->execute();
        $exists = $check->get_result()->fetch_assoc()['cnt'] > 0;
        $check->close();

        if ($exists) {
            $stmt = $conn->prepare("DELETE FROM pet_products WHERE pp_id = ?");
            $stmt->bind_param('s', $ppId);
            if ($stmt->execute()) {
                setFlash("Product $ppId deleted successfully.");
                header('Location: petproducts.php');
                exit();
            }
        }
        setFlash('Product not found.', 'error');
    }
}

header('Location: petproducts.php');
exit();
