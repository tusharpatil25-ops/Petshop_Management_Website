<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'Sales Details';
$activePage = 'sales';
$conn = getDBConnection();

$result = $conn->query("SELECT sd_id, cs_id, date, total FROM sales_details ORDER BY date DESC");

require_once __DIR__ . '/includes/header.php';
?>

<div class="btn-group">
    <a href="salesadd.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Sales</a>
    <a href="salesupdate.php" class="btn btn-outline"><i class="fas fa-edit"></i> Update Sales</a>
    <a href="soldproducts.php" class="btn btn-outline"><i class="fas fa-shopping-bag"></i> Sold Products</a>
    <a href="soldpets.php" class="btn btn-outline"><i class="fas fa-paw"></i> Sold Pets</a>
</div>

<div class="search-bar">
    <input type="text" id="tableSearch" class="form-control" placeholder="Search sales...">
</div>

<div class="card">
    <div class="table-wrapper">
        <table class="data-table" id="salesTable">
            <thead>
                <tr>
                    <th>Sales ID</th>
                    <th>Customer ID</th>
                    <th>Date</th>
                    <th>Total (₹)</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0):
                    while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= e($row['sd_id']) ?></td>
                    <td><?= e($row['cs_id']) ?></td>
                    <td><?= e($row['date']) ?></td>
                    <td>₹<?= number_format($row['total']) ?></td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="4" style="text-align:center;color:var(--text-secondary)">No sales records found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="delete-form">
    <form action="deletesales.php" method="post" onsubmit="return confirmDelete('Delete this sales record?')">
        <input type="text" name="t1" class="form-control" placeholder="Sales ID to delete" required>
        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Delete</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
