<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'Add Sold Product';
$activePage = 'sales';
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $conn = getDBConnection();
    $sdId = sanitizeInput($_POST['id'] ?? '');
    $ppId = sanitizeInput($_POST['pp'] ?? '');
    $quantity = (int)($_POST['quantity'] ?? 1);

    if ($quantity < 1) {
        $message = 'Quantity must be at least 1.';
        $messageType = 'error';
    } elseif ($sdId === '' || $ppId === '') {
        $message = 'Sales ID and Product ID are required.';
        $messageType = 'error';
    } else {
        $check = $conn->prepare("SELECT COUNT(*) as cnt FROM sold_products WHERE sd_id = ? AND pp_id = ?");
        $check->bind_param('ss', $sdId, $ppId);
        $check->execute();
        $exists = $check->get_result()->fetch_assoc()['cnt'] > 0;
        $check->close();

        if ($exists) {
            $message = 'This Sales ID and Product ID combination already exists.';
            $messageType = 'error';
        } else {
            $stmt = $conn->prepare("INSERT INTO sold_products (sd_id, pp_id, quantity) VALUES (?, ?, ?)");
            $stmt->bind_param('ssi', $sdId, $ppId, $quantity);

            if ($stmt->execute()) {
                $conn->query("CALL calculations_for_product('$ppId', '$sdId', $quantity)");

                // Update stock if column exists
                $colCheck = $conn->query("SHOW COLUMNS FROM pet_products LIKE 'stock_quantity'");
                if ($colCheck && $colCheck->num_rows > 0) {
                    $stockStmt = $conn->prepare("UPDATE pet_products SET stock_quantity = GREATEST(0, stock_quantity - ?) WHERE pp_id = ?");
                    $stockStmt->bind_param('is', $quantity, $ppId);
                    $stockStmt->execute();
                    $stockStmt->close();
                }

                setFlash("Sold product added: Sale $sdId, Product $ppId × $quantity");
                header('Location: soldproducts.php');
                exit();
            }

            $message = 'Error: ' . $stmt->error;
            $messageType = 'error';
            $stmt->close();
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="card form-container">
    <div class="card-header">
        <div class="card-title">Add Sold Product Details</div>
    </div>

    <?php if ($message): ?>
    <div class="alert alert-<?= $messageType === 'error' ? 'error' : 'success' ?>">
        <?= e($message) ?>
    </div>
    <?php endif; ?>

    <form method="post" action="" data-loading>
        <div class="form-group">
            <label for="id">Sales Details ID</label>
            <input type="text" id="id" name="id" class="form-control" placeholder="e.g. sd01" required
                   value="<?= e($_POST['id'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="pp">Product ID</label>
            <input type="text" id="pp" name="pp" class="form-control" placeholder="e.g. pp01" required
                   value="<?= e($_POST['pp'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="quantity">Quantity</label>
            <input type="number" id="quantity" name="quantity" class="form-control" min="1" value="1" required>
        </div>
        <div class="btn-group">
            <button type="submit" name="submit" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Sold Product
            </button>
            <a href="soldproducts.php" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
