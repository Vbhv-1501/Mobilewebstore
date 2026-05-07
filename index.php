<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
require_once 'includes/functions.php';
$pageTitle = 'Home';

$banners  = getBanners();
$featured = getProducts(['is_featured' => 1], 8);
$latest   = getProducts(['is_latest'   => 1], 8);
$brands   = getBrands();
$cats     = getCategories();
?>
<?php include 'includes/header.php'; ?>

<div class="loading-overlay"><div class="spinner"></div></div>
<script>window.BASE_URL = '<?= BASE_URL ?>';</script>

<div class="container">
    <div class="hero-slider">
        <?php if (!empty($banners)): ?>
        <div class="slider-track">
            <?php foreach ($banners as $banner): ?>
            <div class="slide">
                <img src="<?= getBannerImage($banner['image']) ?>" alt="<?= htmlspecialchars($banner['title']) ?>" loading="eager">
                <div class="slide-inner">
                    <div class="slide-content">
                        <h2><?= htmlspecialchars($banner['title']) ?></h2>
                        <p><?= htmlspecialchars($banner['subtitle'] ?? '') ?></p>
                        <a href="<?= BASE_URL . htmlspecialchars($banner['link']) ?>" class="btn btn-primary">Shop Now</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            </div>
            <button class="slider-btn slider-prev"><i class="fa fa-chevron-left"></i></button>
            <button class="slider-btn slider-next"><i class="fa fa-chevron-right"></i></button>
            <div class="slider-dots"></div>
            <?php else: ?>
            <div class="slider-placeholder" style="background:#111;min-height:260px;display:flex;align-items:center;justify-content:center;flex-direction:column;color:#fff;">
                <i class="fa fa-mobile-alt" style="font-size:3rem;color:#e85d04;margin-bottom:12px;"></i>
                <h2 style="font-size:1.8rem;font-weight:800;">Welcome to Mob-Store</h2>
                <p style="margin:10px 0 20px;color:#aaa;">Latest Smartphones at Best Prices</p>
                <a href="<?= BASE_URL ?>products.php" class="btn btn-primary">Browse All Phones</a>
            </div>
            <?php endif; ?>
    </div>
</div>

<div style="background:var(--white);border-bottom:1px solid var(--border);">
    <div class="container" style="display:grid;grid-template-columns:repeat(4,1fr);gap:0;">
        <?php
        $trust = [
            ['fa-truck',        'Free Delivery',       'On orders above ₹50,000'],
            ['fa-shield-alt',   '100% Genuine',        'All products are authentic'],
            ['fa-undo',         'Easy Returns',        '10-day hassle-free returns'],
            ['fa-headset',      '24/7 Support',        'Dedicated customer support'],
        ];
        $trustCount = count($trust);
        foreach ($trust as $index => $t): ?>
        <div style="display:flex;align-items:center;gap:14px;padding:18px 24px;<?= $index < $trustCount - 1 ? 'border-right:1px solid var(--border);' : '' ?>">
            <i class="fa <?= $t[0] ?>" style="font-size:1.6rem;color:var(--accent);flex-shrink:0;"></i>
            <div>
                <div style="font-weight:700;font-size:0.88rem;color:var(--black);"><?= $t[1] ?></div>
                <div style="font-size:0.75rem;color:var(--mid);"><?= $t[2] ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Shop by Category</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(<?= min(count($cats), 4) ?>,1fr);gap:16px;">
            <?php foreach ($cats as $cat): ?>
            <a href="<?= BASE_URL ?>products.php?category=<?= $cat['id'] ?>" 
               style="background:var(--light);border:1px solid var(--border);border-radius:10px;padding:22px 16px;text-align:left;transition:all .2s;display:block;" 
               onmouseover="this.style.borderColor='var(--accent)';this.style.boxShadow='var(--shadow)'"
               onmouseout="this.style.borderColor='var(--border)';this.style.boxShadow='none'">
                <i class="fa fa-mobile-alt" style="font-size:2.2rem;color:var(--accent);display:block;margin-bottom:10px;"></i>
                <div style="font-weight:700;font-size:0.9rem;color:var(--black);"><?= htmlspecialchars($cat['name']) ?></div>
                <?php if ($cat['description']): ?>
                <div style="font-size:0.75rem;color:var(--mid);margin-top:4px;"><?= htmlspecialchars($cat['description']) ?></div>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if (!empty($featured)): ?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Featured Products</h2>
            <a href="<?= BASE_URL ?>products.php?is_featured=1" class="view-all">View All <i class="fa fa-arrow-right fa-xs"></i></a>
        </div>
        <div class="products-grid">
            <?php foreach ($featured as $p): ?>
            <?php include 'includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section-sm section-alt">
    <div class="container">
        <div class="promo-grid">
            <div class="promo-card" style="background:var(--black);">
                <div class="promo-overlay">
                    <h3>New Arrivals 2026</h3>
                    <p>Latest smartphones with cutting-edge features</p>
                    <a href="<?= BASE_URL ?>products.php?is_latest=1" class="btn btn-primary btn-sm">Shop Now</a>
                </div>
            </div>
            <div class="promo-card" style="background:#1a1a1a;">
                <div class="promo-overlay">
                    <h3>Apple iPhone 15 Series</h3>
                    <p>Starting at ₹74,999 | Free Delivery</p>
                    <a href="<?= BASE_URL ?>products.php?brand=1" class="btn btn-primary btn-sm">Explore Apple</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($latest)): ?>
<section class="section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Latest Arrivals</h2>
            <a href="<?= BASE_URL ?>products.php?is_latest=1" class="view-all">View All <i class="fa fa-arrow-right fa-xs"></i></a>
        </div>
        <div class="products-grid">
            <?php foreach ($latest as $p): ?>
            <?php include 'includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($brands)): ?>
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Shop by Brand</h2>
            <a href="<?= BASE_URL ?>products.php" class="view-all">All Brands <i class="fa fa-arrow-right fa-xs"></i></a>
        </div>
        <div class="brands-grid">
            <?php foreach ($brands as $brand):

                $logoUrl = '';
                $exts = ['png','jpg','webp','jpeg'];
                foreach ($exts as $ext) {
                    $filePath = ROOT_PATH . 'uploads/logos/brand_' . $brand['slug'] . '.' . $ext;
                    if (file_exists($filePath)) {
                        $logoUrl = BASE_URL . 'uploads/logos/brand_' . $brand['slug'] . '.' . $ext;
                        break;
                    }
                }

                if (!$logoUrl && !empty($brand['logo'])) {
                    $filePath = ROOT_PATH . 'uploads/logos/' . $brand['logo'];
                    if (file_exists($filePath)) {
                        $logoUrl = BASE_URL . 'uploads/logos/' . $brand['logo'];
                    }
                }
            ?>
            <a href="<?= BASE_URL ?>products.php?brand=<?= $brand['id'] ?>" class="brand-card">
                <?php if ($logoUrl): ?>
                    <img src="<?= $logoUrl ?>" alt="<?= htmlspecialchars($brand['name']) ?>"
                         style="height:46px;width:auto;max-width:120px;object-fit:contain;margin-bottom:8px;display:block;margin-left:auto;margin-right:auto;">
                <?php else: ?>
                    <i class="fa fa-mobile-alt"></i>
                <?php endif; ?>
                <span><?= htmlspecialchars($brand['name']) ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="container">
        <div class="section-header" style="margin-bottom:36px;">
            <h2 class="section-title">Why Choose Mob-Store?</h2>
        </div>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:24px;">
            <?php
            $why = [
                ['fa-certificate', 'Genuine Products', 'All smartphones are 100% authentic with valid manufacturer warranty.'],
                ['fa-tags',        'Best Prices',      'We guarantee the best prices with regular offers and discounts.'],
                ['fa-shipping-fast','Fast Delivery',   'Quick delivery across India with real-time order tracking.'],
            ];
            foreach ($why as $w): ?>
            <div style="text-align:left;padding:28px 20px;background:var(--white);border:1px solid var(--border);border-radius:10px;">
                <i class="fa <?= $w[0] ?>" style="font-size:2.2rem;color:var(--accent);margin-bottom:14px;display:block;"></i>
                <h3 style="font-size:1rem;font-weight:700;color:var(--black);margin-bottom:8px;"><?= $w[1] ?></h3>
                <p style="font-size:0.85rem;color:var(--mid);line-height:1.6;"><?= $w[2] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
