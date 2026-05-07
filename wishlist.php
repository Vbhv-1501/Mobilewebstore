<?php
require_once 'includes/functions.php';
requireLogin();
$pageTitle = 'My Wishlist';

$wishItems = $pdo->prepare("SELECT w.*, p.name, p.main_image, p.slug, p.stock,
                              COALESCE(p.sale_price, p.price) AS effective_price, p.price AS orig_price, p.sale_price
                              FROM wishlist w JOIN products p ON w.product_id = p.id WHERE w.user_id = ?");
$wishItems->execute([$_SESSION['user_id']]);
$wishItems = $wishItems->fetchAll();
?>
<?php include 'includes/header.php'; ?>
<script>window.BASE_URL = '<?= BASE_URL ?>';</script>

<div class="breadcrumb"><div class="container"><nav><a href="<?= BASE_URL ?>">Home</a><span class="sep">/</span><span class="current">Wishlist</span></nav></div></div>

<div class="container" style="padding:30px 20px;">
    <h1 style="font-size:1.4rem;font-weight:700;margin-bottom:24px;">My Wishlist (<?= count($wishItems) ?>)</h1>
    <?php if (empty($wishItems)): ?>
    <div class="empty-state" style="background:var(--white);border:1px solid var(--border);border-radius:10px;">
        <i class="fa fa-heart"></i><h3>Your wishlist is empty</h3>
        <p>Save items you love by clicking the heart icon on any product.</p>
        <a href="<?= BASE_URL ?>products.php" class="btn btn-primary">Browse Products</a>
    </div>
    <?php else: ?>
    <div class="wishlist-grid">
        <?php foreach ($wishItems as $item):
            $p = ['id' => $item['product_id'], 'name' => $item['name'], 'main_image' => $item['main_image'],
                  'slug' => $item['slug'], 'price' => $item['orig_price'], 'sale_price' => $item['sale_price'],
                  'effective_price' => $item['effective_price'], 'stock' => $item['stock'],
                  'brand_name' => '', 'is_featured' => 0];
        ?>
        <?php include 'includes/product-card.php'; ?>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
