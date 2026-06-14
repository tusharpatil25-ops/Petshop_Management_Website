<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'Birds';
$activePage = 'birds';
$conn = getDBConnection();

$result = $conn->query("SELECT P.pet_id, P.pet_category, B.type, B.noise, P.cost
    FROM pets P JOIN birds B ON P.pet_id = B.pet_id ORDER BY P.pet_id");

require_once __DIR__ . '/includes/header.php';
?>

<div class="btn-group">
    <a href="birdsadd.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Bird</a>
    <a href="birdsupdate.php" class="btn btn-outline"><i class="fas fa-edit"></i> Update Bird</a>
</div>

<div class="search-bar">
    <input type="text" id="tableSearch" class="form-control" placeholder="Search birds...">
</div>

<div class="card">
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Pet ID</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th>Noise Level</th>
                    <th>Cost (₹)</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0):
                    while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= e($row['pet_id']) ?></td>
                    <td><?= e($row['pet_category']) ?></td>
                    <td><?= e($row['type']) ?></td>
                    <td><?= e($row['noise']) ?></td>
                    <td>₹<?= number_format($row['cost']) ?></td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="5" style="text-align:center;color:var(--text-secondary)">No birds found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="delete-form">
    <form action="deletebird.php" method="post" onsubmit="return confirmDelete('Delete this bird?')">
        <input type="text" name="t1" class="form-control" placeholder="Pet ID to delete" required>
        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Delete</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
