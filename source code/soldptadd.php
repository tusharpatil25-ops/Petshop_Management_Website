<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'Add Sold Pet';
$activePage = 'sales';
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $conn = getDBConnection();
    $sdId = sanitizeInput($_POST['id'] ?? '');
    $petId = sanitizeInput($_POST['pp'] ?? '');

    if ($sdId === '' || $petId === '') {
        $message = 'Sales ID and Pet ID are required.';
        $messageType = 'error';
    } else {
        $check = $conn->prepare("SELECT COUNT(*) as cnt FROM sold_pets WHERE sd_id = ? AND pet_id = ?");
        $check->bind_param('ss', $sdId, $petId);
        $check->execute();
        $exists = $check->get_result()->fetch_assoc()['cnt'] > 0;
        $check->close();

        if ($exists) {
            $message = 'This Sales ID and Pet ID combination already exists.';
            $messageType = 'error';
        } else {
            $stmt = $conn->prepare("INSERT INTO sold_pets (sd_id, pet_id) VALUES (?, ?)");
            $stmt->bind_param('ss', $sdId, $petId);

            if ($stmt->execute()) {
                $conn->query("CALL calculations_for_pets('$petId', '$sdId')");
                setFlash("Sold pet added: Sale $sdId, Pet $petId");
                header('Location: soldpets.php');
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
        <div class="card-title">Add Sold Pet Details</div>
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
            <label for="pp">Pet ID</label>
            <input type="text" id="pp" name="pp" class="form-control" placeholder="e.g. pa01" required
                   value="<?= e($_POST['pp'] ?? '') ?>">
        </div>
        <div class="btn-group">
            <button type="submit" name="submit" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Sold Pet
            </button>
            <a href="soldpets.php" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
