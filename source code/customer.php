<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$pageTitle = 'Customers';
$activePage = 'customers';
$conn = getDBConnection();

$result = $conn->query("SELECT cs_id, cs_fname, cs_minit, cs_lname, cs_address FROM customer ORDER BY cs_id");

require_once __DIR__ . '/includes/header.php';
?>

<div class="btn-group">
    <a href="customeradd.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Customer</a>
    <a href="customerupdate.php" class="btn btn-outline"><i class="fas fa-edit"></i> Update Customer</a>
    <a href="phone.php" class="btn btn-outline"><i class="fas fa-phone"></i> Phone Numbers</a>
</div>

<div class="search-bar">
    <input type="text" id="tableSearch" class="form-control" placeholder="Search customers...">
</div>

<div class="card">
    <div class="table-wrapper">
        <table class="data-table" id="customersTable">
            <thead>
                <tr>
                    <th>Customer ID</th>
                    <th>First Name</th>
                    <th>Middle Initial</th>
                    <th>Last Name</th>
                    <th>Address</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0):
                    while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= e($row['cs_id']) ?></td>
                    <td><?= e($row['cs_fname']) ?></td>
                    <td><?= e($row['cs_minit']) ?></td>
                    <td><?= e($row['cs_lname']) ?></td>
                    <td><?= e($row['cs_address']) ?></td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="5" style="text-align:center;color:var(--text-secondary)">No customers found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="delete-form">
    <form action="deletecustomer.php" method="post" onsubmit="return confirmDelete('Delete this customer?')">
        <input type="text" name="t1" class="form-control" placeholder="Customer ID to delete" required>
        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Delete</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
