<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'Add Animal';
$activePage = 'animals';
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $conn = getDBConnection();
    $id = sanitizeInput($_POST['id'] ?? '');
    $category = sanitizeInput($_POST['category'] ?? '');
    $breed = sanitizeInput($_POST['breed'] ?? '');
    $weight = (float)($_POST['weight'] ?? 0);
    $height = (float)($_POST['height'] ?? 0);
    $age = (int)($_POST['age'] ?? 0);
    $fur = sanitizeInput($_POST['fur'] ?? '');
    $cost = (int)($_POST['cost'] ?? 0);

    $check = $conn->prepare("SELECT COUNT(*) as cnt FROM pets WHERE pet_id = ?");
    $check->bind_param('s', $id);
    $check->execute();
    $exists = $check->get_result()->fetch_assoc()['cnt'] > 0;
    $check->close();

    if ($exists) {
        $message = 'Pet ID already exists.';
        $messageType = 'error';
    } elseif ($id === '' || $category === '' || $breed === '') {
        $message = 'Please fill all required fields.';
        $messageType = 'error';
    } else {
        $conn->begin_transaction();
        try {
            $stmt1 = $conn->prepare("INSERT INTO pets (pet_id, pet_category, cost) VALUES (?, ?, ?)");
            $stmt1->bind_param('ssi', $id, $category, $cost);
            $stmt1->execute();
            $stmt1->close();

            $stmt2 = $conn->prepare("INSERT INTO animals (pet_id, breed, weight, height, age, fur) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt2->bind_param('ssddis', $id, $breed, $weight, $height, $age, $fur);
            $stmt2->execute();
            $stmt2->close();

            $conn->commit();
            setFlash("Animal $id added successfully.");
            header('Location: animals.php');
            exit();
        } catch (Exception $ex) {
            $conn->rollback();
            $message = 'Error: ' . $ex->getMessage();
            $messageType = 'error';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="card form-container">
    <div class="card-header"><div class="card-title">Add New Animal</div></div>

    <?php if ($message): ?>
    <div class="alert alert-<?= $messageType === 'error' ? 'error' : 'success' ?>"><?= e($message) ?></div>
    <?php endif; ?>

    <form method="post" action="" data-loading>
        <div class="form-row">
            <div class="form-group">
                <label for="id">Pet ID</label>
                <input type="text" id="id" name="id" class="form-control" placeholder="e.g. pa08" required>
            </div>
            <div class="form-group">
                <label for="category">Category</label>
                <input type="text" id="category" name="category" class="form-control" placeholder="dog / cat" required>
            </div>
        </div>
        <div class="form-group">
            <label for="breed">Breed</label>
            <input type="text" id="breed" name="breed" class="form-control" required>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="weight">Weight (kg)</label>
                <input type="number" step="any" id="weight" name="weight" class="form-control" min="0.1" required>
            </div>
            <div class="form-group">
                <label for="height">Height (cm)</label>
                <input type="number" step="any" id="height" name="height" class="form-control" min="1" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="age">Age (months)</label>
                <input type="number" id="age" name="age" class="form-control" min="1" required>
            </div>
            <div class="form-group">
                <label for="fur">Fur</label>
                <input type="text" id="fur" name="fur" class="form-control" required>
            </div>
        </div>
        <div class="form-group">
            <label for="cost">Cost (₹)</label>
            <input type="number" id="cost" name="cost" class="form-control" min="0" required>
        </div>
        <div class="btn-group">
            <button type="submit" name="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save</button>
            <a href="animals.php" class="btn btn-outline">Cancel</a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
