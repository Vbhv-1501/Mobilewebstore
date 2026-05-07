<?php
require_once 'includes/functions.php';

$slug = sanitize($_GET['slug'] ?? '');
if (!$slug) { header('Location: ' . BASE_URL . 'products.php'); exit; }

$product = getProductBySlug($slug);
if (!$product) { header('Location: ' . BASE_URL . 'products.php'); exit; }

$pdo->prepare("UPDATE products SET views = views + 1 WHERE id = ?")->execute([$product['id']]);

$related = getRelatedProducts($product, 4);
$specs   = json_decode($product['specifications'] ?? '{}', true) ?: [];
$images  = array_filter(explode(',', $product['images'] ?? ''));
$images  = array_merge([$product['main_image']], $images);
$images  = array_unique(array_values($images));
$discount = getDiscountPercent($product['price'], $product['sale_price']);
$effPrice = $product['sale_price'] ?: $product['price'];
$isOOS    = (int)$product['stock'] === 0;
$isLowStock = !$isOOS && (int)$product['stock'] <= (int)(getSetting('low_stock_threshold') ?? 5);
$inWish   = isInWishlist($product['id']);
$pageTitle = htmlspecialchars($product['name']);
?>
<?php include 'includes/header.php'; ?>
<script>window.BASE_URL = '<?= BASE_URL ?>';</script>
<div class="loading-overlay"><div class="spinner"></div></div>

<div class="breadcrumb">
    <div class="container">
        <nav>
            <a href="<?= BASE_URL ?>">Home</a>
            <span class="sep">/</span>
            <a href="<?= BASE_URL ?>products.php">Mobiles</a>
            <?php if ($product['category_name']): ?>
            <span class="sep">/</span>
            <a href="<?= BASE_URL ?>products.php?category=<?= $product['category_id'] ?>"><?= htmlspecialchars($product['category_name']) ?></a>
            <?php endif; ?>
            <span class="sep">/</span>
            <span class="current"><?= htmlspecialchars($product['name']) ?></span>
        </nav>
    </div>
</div>

<div class="container">
    <div class="product-detail">
        <div class="product-detail-grid">

            <div class="gallery-col">
                <div class="gallery-main">
                    <img id="mainGalleryImg" src="<?= getProductImage($images[0]) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                </div>
                <?php if (count($images) > 1): ?>
                <div class="gallery-thumbs">
                    <?php foreach ($images as $i => $img): ?>
                    <div class="gallery-thumb <?= $i === 0 ? 'active' : '' ?>" data-src="<?= getProductImage($img) ?>">
                        <img src="<?= getProductImage($img) ?>" alt="Image <?= $i+1 ?>">
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="info-col">
                <?php if ($product['brand_name']): ?>
                <div class="product-brand-tag"><?= htmlspecialchars($product['brand_name']) ?></div>
                <?php endif; ?>
                <h1 class="product-title"><?= htmlspecialchars($product['name']) ?></h1>

                <div class="product-price-wrap">
                    <span class="detail-price"><?= formatPrice($effPrice) ?></span>
                    <?php if ($product['sale_price'] && $product['sale_price'] < $product['price']): ?>
                    <span class="detail-original"><?= formatPrice($product['price']) ?></span>
                    <span class="detail-discount"><?= $discount ?>% OFF</span>
                    <?php endif; ?>
                </div>

                <?php if ($isOOS): ?>
                <span class="stock-badge out-stock"><i class="fa fa-times-circle"></i> Out of Stock</span>
                <?php elseif ($isLowStock): ?>
                <span class="stock-badge low-stock"><i class="fa fa-exclamation-triangle"></i> Only <?= $product['stock'] ?> left!</span>
                <?php else: ?>
                <span class="stock-badge in-stock"><i class="fa fa-check-circle"></i> In Stock (<?= $product['stock'] ?> units)</span>
                <?php endif; ?>

                <hr class="divider">

                <p class="product-desc"><?= nl2br(htmlspecialchars($product['description'] ?? '')) ?></p>

                <?php if (!$isOOS): ?>
                
                <div class="qty-wrap">
                    <span class="qty-label">Qty:</span>
                    <button class="qty-btn" data-action="minus"><i class="fa fa-minus"></i></button>
                    <input type="number" class="qty-input" id="productQty" value="1" min="1" max="<?= $product['stock'] ?>" data-max="<?= $product['stock'] ?>">
                    <button class="qty-btn" data-action="plus"><i class="fa fa-plus"></i></button>
                </div>
                <?php endif; ?>

                <div class="product-actions">
                    <?php if ($isOOS): ?>
                        <button class="btn btn-outline btn-lg btn-block" disabled>Out of Stock</button>
                    <?php else: ?>
                        <div class="action-row">
                            <button class="btn btn-dark btn-lg js-add-cart" data-product-id="<?= $product['id'] ?>">
                                <i class="fa fa-shopping-cart"></i> Add to Cart
                            </button>
                            <button class="btn btn-primary btn-lg" onclick="buyNow(<?= $product['id'] ?>)">
                                <i class="fa fa-bolt"></i> Buy Now
                            </button>
                            <button class="btn btn-outline btn-lg js-wishlist <?= $inWish ? 'active' : '' ?>" 
                                    data-product-id="<?= $product['id'] ?>" id="wishlistBtn"
                                    style="<?= $inWish ? 'border-color:var(--accent);color:var(--accent);' : '' ?>">
                                <i class="fa<?= $inWish ? 's' : 'r' ?> fa-heart"></i>
                            </button>
                        </div>
                        <button class="btn btn-paypal btn-lg btn-block" 
                                onclick="redirectToPaypal(0, <?= number_format((float)$effPrice, 2) ?>)">
                            <i class="fab fa-paypal"></i> Pay with PayPal
                        </button>
                    <?php endif; ?>
                </div>

                <div style="margin-top:20px;font-size:0.8rem;color:var(--mid);display:flex;flex-direction:column;gap:5px;">
                    <?php if ($product['sku']): ?>
                    <span><strong>SKU:</strong> <?= htmlspecialchars($product['sku']) ?></span>
                    <?php endif; ?>
                    <?php if ($product['category_name']): ?>
                    <span><strong>Category:</strong> <a href="<?= BASE_URL ?>products.php?category=<?= $product['category_id'] ?>" style="color:var(--accent);"><?= htmlspecialchars($product['category_name']) ?></a></span>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <hr class="divider" style="margin:30px 0 20px;">
        <div class="tabs">
            <button class="tab-btn active" data-tab="tab-specs">Specifications</button>
            <button class="tab-btn" data-tab="tab-desc">Description</button>
        </div>

        <div id="tab-specs" class="tab-panel active">
            <?php if (!empty($specs)): ?>
            <table class="specs-table">
                <?php foreach ($specs as $key => $val): ?>
                <tr>
                    <td><?= htmlspecialchars($key) ?></td>
                    <td><?= htmlspecialchars($val) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
            <?php else: ?>
            <p style="color:var(--mid);font-size:0.9rem;">No specifications available.</p>
            <?php endif; ?>
        </div>

        <div id="tab-desc" class="tab-panel">
            <div style="font-size:0.9rem;color:var(--dark);line-height:1.8;max-width:800px;">
                <?= nl2br(htmlspecialchars($product['description'] ?? 'No description available.')) ?>
            </div>
        </div>
    </div>

    <?php if (!empty($related)): ?>
    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Related Products</h2>
        </div>
        <div class="products-grid">
            <?php foreach ($related as $p): ?>
            <?php include 'includes/product-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
