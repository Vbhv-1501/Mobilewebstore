<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - Admin' : 'Mob-Store Admin' ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= ADMIN_URL ?>assets/admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="admin-layout">

<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-logo">
        <div class="logo-icon"><i class="fa fa-mobile-alt"></i></div>
        <div>
            <div class="logo-text">Mob-Store</div>
            <small>Admin Panel</small>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-title">Main</div>
        <a href="<?= ADMIN_URL ?>index.php" class="sidebar-link <?= ($currentPage ?? '') === 'dashboard' ? 'active' : '' ?>">
            <i class="fa fa-th-large"></i> Dashboard
        </a>

        <div class="nav-section-title">Catalog</div>
        <a href="<?= ADMIN_URL ?>products.php" class="sidebar-link <?= ($currentPage ?? '') === 'products' ? 'active' : '' ?>">
            <i class="fa fa-mobile-alt"></i> Products
        </a>
        <a href="<?= ADMIN_URL ?>categories.php" class="sidebar-link <?= ($currentPage ?? '') === 'categories' ? 'active' : '' ?>">
            <i class="fa fa-th"></i> Categories
        </a>
        <a href="<?= ADMIN_URL ?>brands.php" class="sidebar-link <?= ($currentPage ?? '') === 'brands' ? 'active' : '' ?>">
            <i class="fa fa-tags"></i> Brands
        </a>
        <a href="<?= ADMIN_URL ?>banners.php" class="sidebar-link <?= ($currentPage ?? '') === 'banners' ? 'active' : '' ?>">
            <i class="fa fa-images"></i> Banners
        </a>

        <div class="nav-section-title">Sales</div>
        <?php
        $stats = getAdminStats();
        ?>
        <a href="<?= ADMIN_URL ?>orders.php" class="sidebar-link <?= ($currentPage ?? '') === 'orders' ? 'active' : '' ?>">
            <i class="fa fa-shopping-bag"></i> Orders
            <?php if ($stats['pending_orders'] > 0): ?>
            <span class="badge-new"><?= $stats['pending_orders'] ?></span>
            <?php endif; ?>
        </a>
        <a href="<?= ADMIN_URL ?>reports.php" class="sidebar-link <?= ($currentPage ?? '') === 'reports' ? 'active' : '' ?>">
            <i class="fa fa-chart-bar"></i> Reports
        </a>

        <div class="nav-section-title">Users</div>
        <a href="<?= ADMIN_URL ?>users.php" class="sidebar-link <?= ($currentPage ?? '') === 'users' ? 'active' : '' ?>">
            <i class="fa fa-users"></i> Users
        </a>
        <a href="<?= ADMIN_URL ?>messages.php" class="sidebar-link <?= ($currentPage ?? '') === 'messages' ? 'active' : '' ?>">
            <i class="fa fa-envelope"></i> Messages
            <?php if ($stats['unread_messages'] > 0): ?>
            <span class="badge-new"><?= $stats['unread_messages'] ?></span>
            <?php endif; ?>
        </a>

        <div class="nav-section-title">Config</div>
        <a href="<?= ADMIN_URL ?>settings.php" class="sidebar-link <?= ($currentPage ?? '') === 'settings' ? 'active' : '' ?>">
            <i class="fa fa-cog"></i> Settings
        </a>
        <a href="<?= BASE_URL ?>" target="_blank" class="sidebar-link">
            <i class="fa fa-external-link-alt"></i> View Store
        </a>
        <a href="<?= ADMIN_URL ?>logout.php" class="sidebar-link" style="color:#e87070;">
            <i class="fa fa-sign-out-alt"></i> Logout
        </a>
    </nav>

    <div class="sidebar-footer">
        &copy; 2026 Mob-Store
    </div>
</aside>

<div class="admin-main">
<div class="admin-header">
    <h1><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Dashboard' ?></h1>
    <div class="admin-header-actions">
        <a href="<?= BASE_URL ?>" target="_blank" class="btn btn-outline btn-sm">
            <i class="fa fa-external-link-alt"></i> View Store
        </a>
        <div class="admin-avatar">A</div>
    </div>
</div>
<div class="admin-body">
