<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'Reports';
$activePage = 'reports';
$conn = getDBConnection();
$reportType = sanitizeInput($_GET['type'] ?? 'sales');

// Handle CSV export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $reportType . '_report.csv"');

    $out = fopen('php://output', 'w');

    switch ($reportType) {
        case 'sales':
            fputcsv($out, ['Sales ID', 'Customer ID', 'Date', 'Total']);
            $r = $conn->query("SELECT sd_id, cs_id, date, total FROM sales_details ORDER BY date DESC");
            while ($row = $r->fetch_assoc()) fputcsv($out, $row);
            break;
        case 'inventory':
            fputcsv($out, ['Product ID', 'Name', 'Type', 'Cost', 'Category', 'Stock']);
            $hasStock = $conn->query("SHOW COLUMNS FROM pet_products LIKE 'stock_quantity'")->num_rows > 0;
            $sql = $hasStock
                ? "SELECT pp_id, pp_name, pp_type, cost, belongs_to, stock_quantity FROM pet_products"
                : "SELECT pp_id, pp_name, pp_type, cost, belongs_to, 'N/A' as stock_quantity FROM pet_products";
            $r = $conn->query($sql);
            while ($row = $r->fetch_assoc()) fputcsv($out, $row);
            break;
        case 'customers':
            fputcsv($out, ['Customer ID', 'First Name', 'Middle', 'Last Name', 'Address']);
            $r = $conn->query("SELECT cs_id, cs_fname, cs_minit, cs_lname, cs_address FROM customer");
            while ($row = $r->fetch_assoc()) fputcsv($out, $row);
            break;
        case 'pets':
            fputcsv($out, ['Pet ID', 'Category', 'Cost']);
            $r = $conn->query("SELECT pet_id, pet_category, cost FROM pets");
            while ($row = $r->fetch_assoc()) fputcsv($out, $row);
            break;
    }

    fclose($out);
    exit();
}

// Fetch report data for display
$reportData = [];
$reportHeaders = [];
$reportTitle = '';

switch ($reportType) {
    case 'sales':
        $reportTitle = 'Sales Report';
        $reportHeaders = ['Sales ID', 'Customer ID', 'Date', 'Total (₹)'];
        $r = $conn->query("SELECT sd_id, cs_id, date, total FROM sales_details ORDER BY date DESC");
        while ($row = $r->fetch_assoc()) $reportData[] = $row;
        break;
    case 'inventory':
        $reportTitle = 'Inventory Report';
        $hasStock = $conn->query("SHOW COLUMNS FROM pet_products LIKE 'stock_quantity'")->num_rows > 0;
        $reportHeaders = $hasStock
            ? ['Product ID', 'Name', 'Type', 'Cost (₹)', 'Category', 'Stock']
            : ['Product ID', 'Name', 'Type', 'Cost (₹)', 'Category'];
        $sql = $hasStock
            ? "SELECT pp_id, pp_name, pp_type, cost, belongs_to, stock_quantity FROM pet_products ORDER BY pp_id"
            : "SELECT pp_id, pp_name, pp_type, cost, belongs_to FROM pet_products ORDER BY pp_id";
        $r = $conn->query($sql);
        while ($row = $r->fetch_assoc()) $reportData[] = $row;
        break;
    case 'customers':
        $reportTitle = 'Customer Report';
        $reportHeaders = ['Customer ID', 'First Name', 'Middle', 'Last Name', 'Address'];
        $r = $conn->query("SELECT cs_id, cs_fname, cs_minit, cs_lname, cs_address FROM customer ORDER BY cs_id");
        while ($row = $r->fetch_assoc()) $reportData[] = $row;
        break;
    case 'pets':
        $reportTitle = 'Pets Report';
        $reportHeaders = ['Pet ID', 'Category', 'Cost (₹)'];
        $r = $conn->query("SELECT pet_id, pet_category, cost FROM pets ORDER BY pet_id");
        while ($row = $r->fetch_assoc()) $reportData[] = $row;
        break;
    default:
        $reportType = 'sales';
        header('Location: reports.php?type=sales');
        exit();
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="btn-group">
    <a href="reports.php?type=sales" class="btn <?= $reportType === 'sales' ? 'btn-primary' : 'btn-outline' ?>">
        <i class="fas fa-receipt"></i> Sales
    </a>
    <a href="reports.php?type=inventory" class="btn <?= $reportType === 'inventory' ? 'btn-primary' : 'btn-outline' ?>">
        <i class="fas fa-boxes"></i> Inventory
    </a>
    <a href="reports.php?type=customers" class="btn <?= $reportType === 'customers' ? 'btn-primary' : 'btn-outline' ?>">
        <i class="fas fa-users"></i> Customers
    </a>
    <a href="reports.php?type=pets" class="btn <?= $reportType === 'pets' ? 'btn-primary' : 'btn-outline' ?>">
        <i class="fas fa-paw"></i> Pets
    </a>
    <a href="reports.php?type=<?= e($reportType) ?>&export=csv" class="btn btn-success">
        <i class="fas fa-file-csv"></i> Export CSV
    </a>
    <button onclick="printReport()" class="btn btn-outline">
        <i class="fas fa-print"></i> Print / PDF
    </button>
</div>

<div class="card" id="reportContent">
    <div class="card-header">
        <div class="card-title"><?= e($reportTitle) ?> — <?= count($reportData) ?> records</div>
        <span style="color:var(--text-secondary);font-size:0.85rem"><?= date('d M Y, H:i') ?></span>
    </div>
    <div class="table-wrapper">
        <table class="data-table" id="reportTable">
            <thead>
                <tr>
                    <?php foreach ($reportHeaders as $h): ?>
                    <th><?= e($h) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reportData)): ?>
                <tr><td colspan="<?= count($reportHeaders) ?>" style="text-align:center;color:var(--text-secondary)">No data</td></tr>
                <?php else: foreach ($reportData as $row): ?>
                <tr>
                    <?php foreach ($row as $val): ?>
                    <td><?= is_numeric($val) && $val > 999 ? '₹' . number_format($val) : e($val) ?></td>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
