<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'Animals';
$activePage = 'animals';
$conn = getDBConnection();

$result = $conn->query("SELECT P.pet_id, P.pet_category, A.breed, A.weight, A.height, A.age, A.fur, P.cost
    FROM pets P JOIN animals A ON P.pet_id = A.pet_id ORDER BY P.pet_id");

require_once __DIR__ . '/includes/header.php';
?>

<div class="btn-group">
    <a href="animalsadd.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Animal</a>
    <a href="animalsupdate.php" class="btn btn-outline"><i class="fas fa-edit"></i> Update Animal</a>
</div>

<div class="search-bar">
    <input type="text" id="tableSearch" class="form-control" placeholder="Search animals...">
</div>

<div class="card">
    <div class="table-wrapper">
        <table class="data-table" id="animalsTable">
            <thead>
                <tr>
                    <th>Pet ID</th>
                    <th>Category</th>
                    <th>Breed</th>
                    <th>Weight (kg)</th>
                    <th>Height (cm)</th>
                    <th>Age (m)</th>
                    <th>Fur</th>
                    <th>Cost (₹)</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0):
                    while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= e($row['pet_id']) ?></td>
                    <td><?= e($row['pet_category']) ?></td>
                    <td><?= e($row['breed']) ?></td>
                    <td><?= e($row['weight']) ?></td>
                    <td><?= e($row['height']) ?></td>
                    <td><?= e($row['age']) ?></td>
                    <td><?= e($row['fur']) ?></td>
                    <td>₹<?= number_format($row['cost']) ?></td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="8" style="text-align:center;color:var(--text-secondary)">No animals found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="delete-form">
    <form action="deleteanimal.php" method="post" onsubmit="return confirmDelete('Delete this animal? This cannot be undone.')">
        <input type="text" name="t1" class="form-control" placeholder="Pet ID to delete" required>
        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Delete</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
