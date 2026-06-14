<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'Add Sales Record';
$activePage = 'sales';
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $conn = getDBConnection();
    $id = sanitizeInput($_POST['id'] ?? '');
    $csid = sanitizeInput($_POST['csid'] ?? '');
    $date = sanitizeInput($_POST['date'] ?? '');

    if ($id === '' || $csid === '' || $date === '') {
        $message = 'All fields are required.';
        $messageType = 'error';
    } else {
        $check = $conn->prepare("SELECT COUNT(*) as cnt FROM sales_details WHERE sd_id = ?");
        $check->bind_param('s', $id);
        $check->execute();
        $exists = $check->get_result()->fetch_assoc()['cnt'] > 0;
        $check->close();

        if ($exists) {
            $message = 'Sales ID already exists. Please use a unique ID.';
            $messageType = 'error';
        } else {
            $stmt = $conn->prepare("INSERT INTO sales_details (sd_id, cs_id, date, total) VALUES (?, ?, ?, 0)");
            $stmt->bind_param('sss', $id, $csid, $date);

            if ($stmt->execute()) {
                setFlash("Sales record $id created successfully. Add sold pets/products to calculate total.");
                header('Location: sales.php');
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
        <div class="card-title">Add Sales Details</div>
    </div>

    <?php if ($message): ?>
    <div class="alert alert-<?= $messageType === 'error' ? 'error' : 'success' ?>">
        <?= e($message) ?>
    </div>
    <?php endif; ?>

    <form method="post" action="" data-loading>
        <div class="form-group">
            <label for="id">Sales ID</label>
            <input type="text" id="id" name="id" class="form-control" placeholder="e.g. sd08" required
                   value="<?= e($_POST['id'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="csid">Customer ID</label>
            <input type="text" id="csid" name="csid" class="form-control" placeholder="e.g. cs01" required
                   value="<?= e($_POST['csid'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="date">Date</label>
            <input type="date" id="date" name="date" class="form-control" required
                   value="<?= e($_POST['date'] ?? date('Y-m-d')) ?>">
        </div>
        <div class="btn-group">
            <button type="submit" name="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Save
            </button>
            <a href="sales.php" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
