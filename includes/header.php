<?php
if (!defined('ROOT_PATH')) {
    require_once dirname(__DIR__) . '/includes/functions.php';
}
$cartCount = getCartCount();
$wishCount = getWishlistCount();
$categories = getCategories();
$settings   = getAllSettings();
$siteName   = $settings['site_name'] ?? 'Mob-Store';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="<?= htmlspecialchars($settings['meta_description'] ?? 'Mob-Store - Buy latest smartphones') ?>">
<title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' . $siteName : $siteName . ' | Buy Smartphones Online' ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="top-bar">
    <div class="container top-bar-inner">
        <span><i class="fa fa-phone"></i> <?= htmlspecialchars($settings['site_phone'] ?? '+91 98765 43210') ?></span>
        <span><i class="fa fa-envelope"></i> <?= htmlspecialchars($settings['site_email'] ?? 'support@mobstore.com') ?></span>
        <span class="top-bar-right">
            <?php if (isLoggedIn()): ?>
                <a href="<?= BASE_URL ?>dashboard.php"><i class="fa fa-user"></i> My Account</a>
                <a href="<?= BASE_URL ?>logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>login.php"><i class="fa fa-sign-in-alt"></i> Login</a>
                <a href="<?= BASE_URL ?>register.php"><i class="fa fa-user-plus"></i> Register</a>
            <?php endif; ?>
        </span>
    </div>
</div>

<header class="site-header">
    <div class="container header-inner">
        
        <a href="<?= BASE_URL ?>" class="site-logo">
    <?php 
    $logoFile = ROOT_PATH . 'uploads/logos/logo.png';
    $logoFileW = ROOT_PATH . 'uploads/logos/logo.webp';
    if (file_exists($logoFile) || file_exists($logoFileW)):
        $logoSrc = file_exists($logoFile) ? BASE_URL . 'uploads/logos/logo.png' : BASE_URL . 'uploads/logos/logo.webp';
    ?>
        <img src="<?= $logoSrc ?>" alt="Mob-Store" style="height:40px;width:auto;max-width:180px;object-fit:contain;display:block;">
    <?php else: ?>
        <span class="logo-icon"><i class="fa fa-mobile-alt"></i></span>
        <span class="logo-text">Mob<span class="logo-accent">-</span>Store</span>
    <?php endif; ?>
</a>

        <form class="search-form" action="<?= BASE_URL ?>products.php" method="GET">
            <div class="search-wrap">
                <input type="text" name="search" placeholder="Search for mobiles, brands..." 
                       value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" autocomplete="off" id="searchInput">
                <button type="submit" class="search-btn"><i class="fa fa-search"></i></button>
            </div>
        </form>

        <div class="header-icons">
            <a href="<?= BASE_URL ?>wishlist.php" class="icon-btn" title="Wishlist">
                <i class="fa fa-heart"></i>
                <?php if ($wishCount > 0): ?>
                    <span class="badge"><?= $wishCount ?></span>
                <?php endif; ?>
            </a>
            <a href="<?= BASE_URL ?>cart.php" class="icon-btn cart-icon" title="Cart">
                <i class="fa fa-shopping-cart"></i>
                <span class="badge" id="cartBadge"><?= $cartCount ?></span>
            </a>
            <?php if (isLoggedIn()): ?>
                <a href="<?= BASE_URL ?>dashboard.php" class="icon-btn" title="Account">
                    <i class="fa fa-user-circle"></i>
                </a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>login.php" class="icon-btn" title="Login">
                    <i class="fa fa-user"></i>
                </a>
            <?php endif; ?>
        </div>

        <button class="hamburger" id="menuToggle" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<nav class="main-nav" id="mainNav">
    <div class="container nav-inner">
        
        <div class="nav-item has-dropdown">
            <a href="<?= BASE_URL ?>products.php" class="nav-link">
                <i class="fa fa-th-large"></i> All Categories <i class="fa fa-chevron-down fa-xs"></i>
            </a>
            <div class="dropdown-menu">
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= BASE_URL ?>products.php?category=<?= $cat['id'] ?>">
                        <i class="fa fa-mobile-alt"></i> <?= htmlspecialchars($cat['name']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        <a href="<?= BASE_URL ?>products.php?is_featured=1" class="nav-link">Featured</a>
        <a href="<?= BASE_URL ?>products.php?is_latest=1" class="nav-link">New Arrivals</a>
        <a href="<?= BASE_URL ?>products.php?brand=1" class="nav-link">Apple</a>
        <a href="<?= BASE_URL ?>products.php?brand=2" class="nav-link">Samsung</a>
        <a href="<?= BASE_URL ?>products.php?brand=3" class="nav-link">OnePlus</a>
        <a href="<?= BASE_URL ?>products.php?brand=4" class="nav-link">Vivo</a>
        <a href="<?= BASE_URL ?>order-tracking.php" class="nav-link">Track Order</a>
        <a href="<?= BASE_URL ?>contact.php" class="nav-link">Contact</a>
    </div>
</nav>

<?php $flash = getFlash(); if ($flash): ?>
<div class="alert-bar <?= $flash['type'] === 'success' ? 'alert-success' : 'alert-error' ?>">
    <div class="container"><?= htmlspecialchars($flash['message']) ?> 
        <button onclick="this.parentElement.parentElement.remove()" class="alert-close">&times;</button>
    </div>
</div>
<?php endif; ?>
