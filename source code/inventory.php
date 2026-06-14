<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'Inventory Management';
$activePage = 'inventory';
$conn = getDBConnection();
$message = '';
$messageType = '';

$hasStock = $conn->query("SHOW COLUMNS FROM pet_products LIKE 'stock_quantity'")->num_rows > 0;

// Handle stock update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_stock']) && $hasStock) {
    $ppId = sanitizeInput($_POST['pp_id'] ?? '');
    $newStock = (int)($_POST['stock_quantity'] ?? 0);

    if ($ppId !== '' && $newStock >= 0) {
        $stmt = $conn->prepare("UPDATE pet_products SET stock_quantity = ? WHERE pp_id = ?");
        $stmt->bind_param('is', $newStock, $ppId);
        if ($stmt->execute()) {
            setFlash("Stock updated for product $ppId");
            header('Location: inventory.php');
            exit();
        }
        $message = 'Update failed: ' . $stmt->error;
        $messageType = 'error';
        $stmt->close();
    }
}

$threshold = LOW_STOCK_THRESHOLD;
$sql = $hasStock
    ? "SELECT pp_id, pp_name, pp_type, cost, belongs_to, stock_quantity,
        CASE WHEN stock_quantity <= $threshold THEN 'low' ELSE 'ok' END as status
       FROM pet_products ORDER BY stock_quantity ASC, pp_id"
    : "SELECT pp_id, pp_name, pp_type, cost, belongs_to FROM pet_products ORDER BY pp_id";

$result = $conn->query($sql);

require_once __DIR__ . '/includes/header.php';
?>

<?php if (!$hasStock): ?>
<div class="alert alert-warning">
    <i class="fas fa-info-circle"></i>
    Stock tracking is not enabled. Run <code>migrations.sql</code> to add inventory columns.
</div>
<?php endif; ?>

<?php if ($message): ?>
<div class="alert alert-<?= $messageType === 'error' ? 'error' : 'success' ?>"><?= e($message) ?></div>
<?php endif; ?>

<div class="btn-group">
    <a href="petproducts.php" class="btn btn-outline"><i class="fas fa-shopping-bag"></i> Manage Products</a>
    <a href="productsadd.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Product</a>
    <a href="reports.php?type=inventory" class="btn btn-outline"><i class="fas fa-chart-bar"></i> Inventory Report</a>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-boxes"></i> Product Inventory</div>
        <?php if ($hasStock): ?>
        <span class="badge badge-warning">Low stock threshold: <?= $threshold ?> units</span>
        <?php endif; ?>
    </div>
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Cost (₹)</th>
                    <th>Category</th>
                    <?php if ($hasStock): ?>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Update</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0):
                    while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= e($row['pp_id']) ?></td>
                    <td><?= e($row['pp_name']) ?></td>
                    <td><?= e($row['pp_type']) ?></td>
                    <td>₹<?= number_format($row['cost']) ?></td>
                    <td><?= e($row['belongs_to']) ?></td>
                    <?php if ($hasStock): ?>
                    <td><?= e($row['stock_quantity']) ?></td>
                    <td>
                        <?php if ($row['status'] === 'low'): ?>
                        <span class="badge badge-danger">Low Stock</span>
                        <?php else: ?>
                        <span class="badge badge-success">In Stock</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <form method="post" style="display:flex;gap:6px;align-items:center">
                            <input type="hidden" name="pp_id" value="<?= e($row['pp_id']) ?>">
                            <input type="number" name="stock_quantity" class="form-control" style="width:80px;padding:6px"
                                   value="<?= e($row['stock_quantity']) ?>" min="0">
                            <button type="submit" name="update_stock" class="btn btn-sm btn-primary">Save</button>
                        </form>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="8" style="text-align:center;color:var(--text-secondary)">No products found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
