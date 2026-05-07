<?php
require_once 'includes/functions.php';

$filters = [];
if (!empty($_GET['category']))   $filters['category_id'] = (int)$_GET['category'];
if (!empty($_GET['brand']))      $filters['brand_id']    = (int)$_GET['brand'];
if (!empty($_GET['min_price']))  $filters['min_price']   = (float)$_GET['min_price'];
if (!empty($_GET['max_price']))  $filters['max_price']   = (float)$_GET['max_price'];
if (!empty($_GET['search']))     $filters['search']      = sanitize($_GET['search']);
if (isset($_GET['is_featured'])) $filters['is_featured'] = 1;
if (isset($_GET['is_latest']))   $filters['is_latest']   = 1;
if (!empty($_GET['sort']))       $filters['sort']        = sanitize($_GET['sort']);

$perPage = 12;
$page    = max(1, (int)($_GET['page'] ?? 1));
$offset  = ($page - 1) * $perPage;
$total   = countProducts($filters);
$products = getProducts($filters, $perPage, $offset);
$brands  = getBrands();
$cats    = getCategories();

$params = $_GET;
unset($params['page']);
$queryStr = http_build_query($params);
$urlPattern = 'products.php?' . ($queryStr ? $queryStr . '&' : '') . 'page=%d';

$pageTitle = 'All Mobiles';
if (!empty($filters['search'])) $pageTitle = 'Search: ' . htmlspecialchars($filters['search']);
?>
<?php include 'includes/header.php'; ?>
<script>window.BASE_URL = '<?= BASE_URL ?>';</script>
<div class="loading-overlay"><div class="spinner"></div></div>

<div class="breadcrumb">
    <div class="container">
        <nav>
            <a href="<?= BASE_URL ?>">Home</a>
            <span class="sep">/</span>
            <span class="current"><?= $pageTitle ?></span>
        </nav>
    </div>
</div>

<div class="container">
    <div class="listing-layout">

        <aside class="sidebar" id="filterSidebar">
            <form method="GET" action="products.php" id="filterForm">
                
                <?php foreach (['search','is_featured','is_latest','sort'] as $k): ?>
                    <?php if (!empty($_GET[$k])): ?>
                    <input type="hidden" name="<?= $k ?>" value="<?= htmlspecialchars($_GET[$k]) ?>">
                    <?php endif; ?>
                <?php endforeach; ?>

                <div class="sidebar-card">
                    <div class="sidebar-card-header">Category</div>
                    <div class="sidebar-card-body">
                        <div class="filter-check">
                            <?php foreach ($cats as $cat): ?>
                            <label>
                                <input type="radio" name="category" value="<?= $cat['id'] ?>"
                                    <?= (isset($filters['category_id']) && $filters['category_id'] == $cat['id']) ? 'checked' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="sidebar-card">
                    <div class="sidebar-card-header">Brand</div>
                    <div class="sidebar-card-body">
                        <div class="filter-check">
                            <?php foreach ($brands as $brand): ?>
                            <label>
                                <input type="radio" name="brand" value="<?= $brand['id'] ?>"
                                    <?= (isset($filters['brand_id']) && $filters['brand_id'] == $brand['id']) ? 'checked' : '' ?>>
                                <?= htmlspecialchars($brand['name']) ?>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="sidebar-card">
                    <div class="sidebar-card-header">Price Range (₹)</div>
                    <div class="sidebar-card-body">
                        <div class="price-inputs">
                            <input type="number" name="min_price" class="form-control" placeholder="Min"
                                   value="<?= htmlspecialchars($_GET['min_price'] ?? '') ?>">
                            <input type="number" name="max_price" class="form-control" placeholder="Max"
                                   value="<?= htmlspecialchars($_GET['max_price'] ?? '') ?>">
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm btn-block" style="margin-top:12px;">Apply</button>
                        <?php if (!empty($filters)): ?>
                        <a href="products.php" class="clear-filters">Clear all filters &times;</a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="sidebar-card">
                    <div class="sidebar-card-header">Quick Filters</div>
                    <div class="sidebar-card-body">
                        <div class="filter-check">
                            <label>
                                <input type="checkbox" name="is_featured" value="1"
                                    <?= !empty($_GET['is_featured']) ? 'checked' : '' ?>>
                                Featured Products
                            </label>
                            <label>
                                <input type="checkbox" name="is_latest" value="1"
                                    <?= !empty($_GET['is_latest']) ? 'checked' : '' ?>>
                                New Arrivals
                            </label>
                        </div>
                    </div>
                </div>
            </form>
        </aside>

        <main class="listing-main">
            
            <div class="listing-toolbar">
                <div>
                    Showing <strong><?= $total ?></strong> result<?= $total !== 1 ? 's' : '' ?>
                    <?php if (!empty($filters['search'])): ?>
                        for "<strong><?= htmlspecialchars($filters['search']) ?></strong>"
                    <?php endif; ?>
                </div>
                <div style="display:flex;align-items:center;gap:12px;">
                    <button class="btn btn-outline btn-sm" onclick="document.getElementById('filterSidebar').classList.toggle('open')" 
                            style="display:none;" id="filterToggle">
                        <i class="fa fa-filter"></i> Filters
                    </button>
                    <select id="sortSelect" class="sort-select">
                        <option value="">Sort By</option>
                        <option value="price_asc"  <?= ($_GET['sort'] ?? '') === 'price_asc'  ? 'selected' : '' ?>>Price: Low to High</option>
                        <option value="price_desc" <?= ($_GET['sort'] ?? '') === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
                        <option value="name_asc"   <?= ($_GET['sort'] ?? '') === 'name_asc'   ? 'selected' : '' ?>>Name: A-Z</option>
                        <option value="popular"    <?= ($_GET['sort'] ?? '') === 'popular'    ? 'selected' : '' ?>>Most Popular</option>
                    </select>
                </div>
            </div>

            <?php if (empty($products)): ?>
            <div class="empty-state" style="background:var(--white);border:1px solid var(--border);border-radius:10px;">
                <i class="fa fa-search"></i>
                <h3>No Products Found</h3>
                <p>Try adjusting your filters or search terms.</p>
                <a href="products.php" class="btn btn-primary">Clear Filters</a>
            </div>
            <?php else: ?>
            <div class="products-grid">
                <?php foreach ($products as $p): ?>
                <?php include 'includes/product-card.php'; ?>
                <?php endforeach; ?>
            </div>

            <?= paginate($total, $perPage, $page, $urlPattern) ?>
            <?php endif; ?>
        </main>
    </div>
</div>

<script>

if (window.innerWidth < 900) document.getElementById('filterToggle').style.display = 'flex';
window.addEventListener('resize', () => {
    const ft = document.getElementById('filterToggle');
    if (ft) ft.style.display = window.innerWidth < 900 ? 'flex' : 'none';
});
</script>

<?php include 'includes/footer.php'; ?>
