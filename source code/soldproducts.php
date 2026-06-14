<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'Sold Products';
$activePage = 'sales';
$conn = getDBConnection();

$result = $conn->query("SELECT sd_id, pp_id, quantity FROM sold_products ORDER BY sd_id");

require_once __DIR__ . '/includes/header.php';
?>

<div class="btn-group">
    <a href="sales.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back to Sales</a>
    <a href="soldpdadd.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Sold Product</a>
</div>

<div class="search-bar">
    <input type="text" id="tableSearch" class="form-control" placeholder="Search sold products...">
</div>

<div class="card">
    <div class="table-wrapper">
        <table class="data-table" id="soldProductsTable">
            <thead>
                <tr>
                    <th>Sales ID</th>
                    <th>Product ID</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0):
                    while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= e($row['sd_id']) ?></td>
                    <td><?= e($row['pp_id']) ?></td>
                    <td><?= e($row['quantity']) ?></td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="3" style="text-align:center;color:var(--text-secondary)">No sold products found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="delete-form">
    <form action="deletesoldpd.php" method="post" onsubmit="return confirmDelete('Delete this sold product record?')">
        <input type="text" name="t1" class="form-control" placeholder="Sales ID" required>
        <input type="text" name="t2" class="form-control" placeholder="Product ID" required>
        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Delete</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
