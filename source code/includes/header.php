<?php
require_once __DIR__ . '/auth.php';
requireLogin();

$pageTitle = $pageTitle ?? 'Dashboard';
$activePage = $activePage ?? '';
$user = e($_SESSION['user'] ?? 'User');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <?php if (!empty($extraHead)) echo $extraHead; ?>
</head>
<body>
<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner"></div>
</div>

<div class="app-layout">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo"><i class="fas fa-paw"></i></div>
            <div class="sidebar-title">
                Pet Shop
                <span>Management v2.0</span>
            </div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section">
                <div class="nav-section-title">Main</div>
                <a href="home.php" class="nav-link <?= $activePage === 'dashboard' ? 'active' : '' ?>">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>
                <a href="reports.php" class="nav-link <?= $activePage === 'reports' ? 'active' : '' ?>">
                    <i class="fas fa-chart-bar"></i> Reports
                </a>
                <a href="inventory.php" class="nav-link <?= $activePage === 'inventory' ? 'active' : '' ?>">
                    <i class="fas fa-boxes"></i> Inventory
                </a>
            </div>
            <div class="nav-section">
                <div class="nav-section-title">Pets</div>
                <a href="animals.php" class="nav-link <?= $activePage === 'animals' ? 'active' : '' ?>">
                    <i class="fas fa-dog"></i> Animals
                </a>
                <a href="birds.php" class="nav-link <?= $activePage === 'birds' ? 'active' : '' ?>">
                    <i class="fas fa-dove"></i> Birds
                </a>
            </div>
            <div class="nav-section">
                <div class="nav-section-title">Business</div>
                <a href="petproducts.php" class="nav-link <?= $activePage === 'products' ? 'active' : '' ?>">
                    <i class="fas fa-shopping-bag"></i> Products
                </a>
                <a href="sales.php" class="nav-link <?= $activePage === 'sales' ? 'active' : '' ?>">
                    <i class="fas fa-receipt"></i> Sales
                </a>
                <a href="customer.php" class="nav-link <?= $activePage === 'customers' ? 'active' : '' ?>">
                    <i class="fas fa-users"></i> Customers
                </a>
                <a href="phone.php" class="nav-link <?= $activePage === 'phones' ? 'active' : '' ?>">
                    <i class="fas fa-phone"></i> Phone Numbers
                </a>
            </div>
        </nav>
    </aside>

    <main class="main-content">
        <header class="top-bar">
            <div>
                <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle menu">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="page-title"><?= e($pageTitle) ?></div>
                <?php if (!empty($pageSubtitle)): ?>
                    <div class="page-subtitle"><?= e($pageSubtitle) ?></div>
                <?php endif; ?>
            </div>
            <div class="top-bar-actions">
                <div class="user-badge">
                    <i class="fas fa-user-circle"></i>
                    <?= $user ?>
                </div>
                <a href="logout.php" class="btn btn-danger btn-sm">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </header>
        <div class="content-area">
            <?php
            $flash = getFlash();
            if ($flash):
            ?>
            <div class="alert alert-<?= $flash['type'] === 'error' ? 'error' : 'success' ?>">
                <i class="fas fa-<?= $flash['type'] === 'error' ? 'exclamation-circle' : 'check-circle' ?>"></i>
                <?= e($flash['message']) ?>
            </div>
            <?php endif; ?>
