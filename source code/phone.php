<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'Phone Numbers';
$activePage = 'phones';
$conn = getDBConnection();

$result = $conn->query("SELECT cs_id, cs_phone FROM phone ORDER BY cs_id");

require_once __DIR__ . '/includes/header.php';
?>

<div class="btn-group">
    <a href="phoneadd.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Phone</a>
    <a href="customer.php" class="btn btn-outline"><i class="fas fa-users"></i> Customers</a>
</div>

<div class="search-bar">
    <input type="text" id="tableSearch" class="form-control" placeholder="Search phone numbers...">
</div>

<div class="card">
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Customer ID</th>
                    <th>Phone Number</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0):
                    while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= e($row['cs_id']) ?></td>
                    <td><?= e($row['cs_phone']) ?></td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="2" style="text-align:center;color:var(--text-secondary)">No phone numbers found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="delete-form">
    <form action="deletephone.php" method="post" onsubmit="return confirmDelete('Delete this phone number?')">
        <input type="text" name="t1" class="form-control" placeholder="Customer ID" required>
        <input type="text" name="t2" class="form-control" placeholder="Phone Number" required>
        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Delete</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
