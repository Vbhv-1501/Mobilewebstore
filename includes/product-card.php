<?php

$discount   = getDiscountPercent($p['price'], $p['sale_price']);
$isOOS      = (int)$p['stock'] === 0;
$isLowStock = !$isOOS && (int)$p['stock'] <= (int)(getSetting('low_stock_threshold') ?? 5);
$inWish     = isInWishlist($p['id']);
$imgUrl     = getProductImage($p['main_image']);
$effPrice   = $p['sale_price'] ?: $p['price'];
?>
<div class="product-card">
    <div class="card-image">
        <a href="<?= BASE_URL ?>product.php?slug=<?= urlencode($p['slug']) ?>">
            <img src="<?= $imgUrl ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy">
        </a>
        <div class="card-badges">
            <?php if ($isOOS): ?><span class="badge-out">Out of Stock</span>
            <?php elseif ($isLowStock): ?><span class="badge-low">Low Stock</span>
            <?php elseif ($discount > 0): ?><span class="badge-discount">-<?= $discount ?>%</span>
            <?php endif; ?>
            <?php if ($p['is_featured']): ?><span class="badge-featured">Featured</span><?php endif; ?>
        </div>
        <div class="card-actions">
            <button class="card-action-btn js-wishlist <?= $inWish ? 'active' : '' ?>" 
                    data-product-id="<?= $p['id'] ?>" title="Wishlist">
                <i class="fa<?= $inWish ? 's' : 'r' ?> fa-heart"></i>
            </button>
            <a href="<?= BASE_URL ?>product.php?slug=<?= urlencode($p['slug']) ?>" 
               class="card-action-btn" title="Quick View">
                <i class="far fa-eye"></i>
            </a>
        </div>
    </div>
    <div class="card-body">
        <?php if (!empty($p['brand_name'])): ?>
        <div class="card-brand"><?= htmlspecialchars($p['brand_name']) ?></div>
        <?php endif; ?>
        <div class="card-name">
            <a href="<?= BASE_URL ?>product.php?slug=<?= urlencode($p['slug']) ?>">
                <?= htmlspecialchars($p['name']) ?>
            </a>
        </div>
        <div class="card-price">
            <span class="price-sale"><?= formatPrice($effPrice) ?></span>
            <?php if ($p['sale_price'] && $p['sale_price'] < $p['price']): ?>
            <span class="price-original"><?= formatPrice($p['price']) ?></span>
            <?php endif; ?>
        </div>
        <div class="card-footer">
            <?php if ($isOOS): ?>
                <button class="btn-cart btn-disabled" disabled colspan="2" style="grid-column:span 2;">Out of Stock</button>
            <?php else: ?>
                <button class="btn-cart js-add-cart" data-product-id="<?= $p['id'] ?>">
                    <i class="fa fa-shopping-cart"></i> Cart
                </button>
                <button class="btn-buy" onclick="buyNow(<?= $p['id'] ?>)">
                    Buy Now
                </button>
            <?php endif; ?>
        </div>
    </div>
</div>
