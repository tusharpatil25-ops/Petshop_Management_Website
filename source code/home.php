<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$conn = getDBConnection();

// Dashboard statistics
$totalSales = 0;
$totalRevenue = 0;
$totalPets = 0;
$totalCustomers = 0;
$totalProducts = 0;
$recentSales = [];
$monthlyData = [];
$lowStock = [];

$r = $conn->query("SELECT COUNT(*) as cnt, COALESCE(SUM(total), 0) as revenue FROM sales_details");
if ($r) { $row = $r->fetch_assoc(); $totalSales = $row['cnt']; $totalRevenue = $row['revenue']; }

$r = $conn->query("SELECT COUNT(*) as cnt FROM pets");
if ($r) { $totalPets = $r->fetch_assoc()['cnt']; }

$r = $conn->query("SELECT COUNT(*) as cnt FROM customer");
if ($r) { $totalCustomers = $r->fetch_assoc()['cnt']; }

$r = $conn->query("SELECT COUNT(*) as cnt FROM pet_products");
if ($r) { $totalProducts = $r->fetch_assoc()['cnt']; }

$r = $conn->query("SELECT sd.sd_id, sd.date, sd.total, c.cs_fname, c.cs_lname
    FROM sales_details sd
    JOIN customer c ON sd.cs_id = c.cs_id
    ORDER BY sd.date DESC LIMIT 5");
if ($r) {
    while ($row = $r->fetch_assoc()) {
        $recentSales[] = $row;
    }
}

$r = $conn->query("SELECT DATE_FORMAT(date, '%Y-%m') as month, SUM(total) as revenue
    FROM sales_details
    GROUP BY DATE_FORMAT(date, '%Y-%m')
    ORDER BY month DESC LIMIT 6");
if ($r) {
    while ($row = $r->fetch_assoc()) {
        $monthlyData[] = $row;
    }
    $monthlyData = array_reverse($monthlyData);
}

// Check if stock_quantity column exists
$colCheck = $conn->query("SHOW COLUMNS FROM pet_products LIKE 'stock_quantity'");
if ($colCheck && $colCheck->num_rows > 0) {
    $threshold = LOW_STOCK_THRESHOLD;
    $r = $conn->query("SELECT pp_id, pp_name, stock_quantity FROM pet_products WHERE stock_quantity <= $threshold ORDER BY stock_quantity ASC LIMIT 5");
    if ($r) {
        while ($row = $r->fetch_assoc()) {
            $lowStock[] = $row;
        }
    }
}

$pageTitle = 'Dashboard';
$activePage = 'dashboard';
$pageSubtitle = 'Welcome back, ' . e($_SESSION['user'] ?? 'Admin');

$chartLabels = json_encode(array_column($monthlyData, 'month'));
$chartData = json_encode(array_column($monthlyData, 'revenue'));

$extraHead = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>';
$extraScripts = <<<JS
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('revenueChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {$chartLabels},
                datasets: [{
                    label: 'Revenue (₹)',
                    data: {$chartData},
                    backgroundColor: 'rgba(99, 102, 241, 0.6)',
                    borderColor: 'rgba(99, 102, 241, 1)',
                    borderWidth: 2,
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { labels: { color: '#94a3b8' } } },
                scales: {
                    x: { ticks: { color: '#94a3b8' }, grid: { color: '#334155' } },
                    y: { ticks: { color: '#94a3b8' }, grid: { color: '#334155' } }
                }
            }
        });
    }
});
</script>
JS;

require_once __DIR__ . '/includes/header.php';
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-rupee-sign"></i></div>
        <div class="stat-info">
            <h3>₹<?= number_format($totalRevenue) ?></h3>
            <p>Total Revenue</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-receipt"></i></div>
        <div class="stat-info">
            <h3><?= $totalSales ?></h3>
            <p>Total Sales</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-paw"></i></div>
        <div class="stat-info">
            <h3><?= $totalPets ?></h3>
            <p>Total Pets</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <h3><?= $totalCustomers ?></h3>
            <p>Customers</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-shopping-bag"></i></div>
        <div class="stat-info">
            <h3><?= $totalProducts ?></h3>
            <p>Products</p>
        </div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-chart-bar"></i> Monthly Revenue</div>
        </div>
        <canvas id="revenueChart" height="200"></canvas>
    </div>
    <div class="card">
        <div class="card-header">
            <div class="card-title"><i class="fas fa-clock"></i> Recent Transactions</div>
            <a href="sales.php" class="btn btn-outline btn-sm">View All</a>
        </div>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Sale ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentSales)): ?>
                    <tr><td colspan="4" style="text-align:center;color:var(--text-secondary)">No sales yet</td></tr>
                    <?php else: foreach ($recentSales as $sale): ?>
                    <tr>
                        <td><?= e($sale['sd_id']) ?></td>
                        <td><?= e($sale['cs_fname'] . ' ' . $sale['cs_lname']) ?></td>
                        <td><?= e($sale['date']) ?></td>
                        <td>₹<?= number_format($sale['total']) ?></td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if (!empty($lowStock)): ?>
<div class="card" style="margin-bottom:28px">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-exclamation-triangle" style="color:var(--warning)"></i> Low Stock Alerts</div>
        <a href="inventory.php" class="btn btn-warning btn-sm">Manage Inventory</a>
    </div>
    <div class="table-wrapper">
        <table class="data-table">
            <thead><tr><th>Product ID</th><th>Name</th><th>Stock</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($lowStock as $item): ?>
                <tr>
                    <td><?= e($item['pp_id']) ?></td>
                    <td><?= e($item['pp_name']) ?></td>
                    <td><?= e($item['stock_quantity']) ?></td>
                    <td><span class="badge badge-warning">Low Stock</span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <div class="card-title"><i class="fas fa-th"></i> Quick Access</div>
    </div>
    <div class="module-grid">
        <a href="animals.php" class="module-card animals"><i class="fas fa-dog"></i><span>Animals</span></a>
        <a href="birds.php" class="module-card birds"><i class="fas fa-dove"></i><span>Birds</span></a>
        <a href="petproducts.php" class="module-card products"><i class="fas fa-shopping-bag"></i><span>Products</span></a>
        <a href="sales.php" class="module-card sales"><i class="fas fa-receipt"></i><span>Sales</span></a>
        <a href="customer.php" class="module-card customers"><i class="fas fa-users"></i><span>Customers</span></a>
        <a href="reports.php" class="module-card"><i class="fas fa-chart-pie"></i><span>Reports</span></a>
        <a href="inventory.php" class="module-card"><i class="fas fa-boxes"></i><span>Inventory</span></a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
