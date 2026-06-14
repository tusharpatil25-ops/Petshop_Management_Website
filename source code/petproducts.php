<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'Pet Products';
$activePage = 'products';
$conn = getDBConnection();

$hasStock = $conn->query("SHOW COLUMNS FROM pet_products LIKE 'stock_quantity'")->num_rows > 0;
$sql = $hasStock
    ? "SELECT pp_id, pp_name, pp_type, cost, belongs_to, stock_quantity FROM pet_products ORDER BY pp_id"
    : "SELECT pp_id, pp_name, pp_type, cost, belongs_to FROM pet_products ORDER BY pp_id";
$result = $conn->query($sql);

require_once __DIR__ . '/includes/header.php';
?>

<div class="btn-group">
    <a href="productsadd.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Product</a>
    <a href="productupdate.php" class="btn btn-outline"><i class="fas fa-edit"></i> Update Product</a>
    <a href="inventory.php" class="btn btn-outline"><i class="fas fa-boxes"></i> Inventory</a>
</div>

<div class="search-bar">
    <input type="text" id="tableSearch" class="form-control" placeholder="Search products...">
</div>

<div class="card">
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Cost (₹)</th>
                    <th>Category</th>
                    <?php if ($hasStock): ?><th>Stock</th><?php endif; ?>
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
                    <td>
                        <?php if ($row['stock_quantity'] <= LOW_STOCK_THRESHOLD): ?>
                        <span class="badge badge-warning"><?= e($row['stock_quantity']) ?></span>
                        <?php else: ?>
                        <?= e($row['stock_quantity']) ?>
                        <?php endif; ?>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="6" style="text-align:center;color:var(--text-secondary)">No products found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="delete-form">
    <form action="deleteproducts.php" method="post" onsubmit="return confirmDelete('Delete this product?')">
        <input type="text" name="t1" class="form-control" placeholder="Product ID to delete" required>
        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Delete</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
