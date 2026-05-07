<?php
require_once __DIR__ . '/includes/functions.php';
requireAdmin();
$currentPage = 'products';
$pageTitle   = 'Product Management';

$msg = '';

if (isset($_GET['delete'])) {
    $pid = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM products WHERE id=?")->execute([$pid]);
    setFlash('success', 'Product deleted.');
    header('Location: products.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = (int)($_POST['id'] ?? 0);
    $name        = sanitize($_POST['name'] ?? '');
    $slug        = createSlug($name);
    $category_id = (int)($_POST['category_id'] ?? 0) ?: null;
    $brand_id    = (int)($_POST['brand_id'] ?? 0) ?: null;
    $price       = (float)($_POST['price'] ?? 0);
    $sale_price  = !empty($_POST['sale_price']) ? (float)$_POST['sale_price'] : null;
    $stock       = (int)($_POST['stock'] ?? 0);
    $sku         = sanitize($_POST['sku'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $specs_raw   = $_POST['specifications'] ?? '';
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $is_latest   = isset($_POST['is_latest']) ? 1 : 0;
    $status      = (int)($_POST['status'] ?? 1);

    $specs_arr = [];
    if ($specs_raw) {
        foreach (explode("\n", trim($specs_raw)) as $line) {
            $parts = explode(':', $line, 2);
            if (count($parts) === 2) {
                $specs_arr[trim($parts[0])] = trim($parts[1]);
            }
        }
    }
    $specs_json = !empty($specs_arr) ? json_encode($specs_arr) : null;

    if ($id) {
        $chk = $pdo->prepare("SELECT id FROM products WHERE slug=? AND id!=?");
        $chk->execute([$slug, $id]);
    } else {
        $chk = $pdo->prepare("SELECT id FROM products WHERE slug=?");
        $chk->execute([$slug]);
    }
    if ($chk->fetch()) $slug .= '-' . time();

    $main_image = sanitize($_POST['existing_image'] ?? 'mobile1.jpg');
    if (!empty($_FILES['main_image']['name'])) {
        $ext    = strtolower(pathinfo($_FILES['main_image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp'];
        if (in_array($ext, $allowed) && $_FILES['main_image']['size'] < 3000000) {
            $fname  = 'mobile' . time() . '.' . $ext;
            $dest   = ROOT_PATH . 'uploads/products/' . $fname;
            if (move_uploaded_file($_FILES['main_image']['tmp_name'], $dest)) {
                $main_image = $fname;
            }
        }
    }

    $extra_images = sanitize($_POST['existing_extra_images'] ?? '');
    if (!empty($_FILES['extra_images']['name'][0])) {
        $imgArr = [];
        foreach ($_FILES['extra_images']['tmp_name'] as $k => $tmp) {
            if (!$tmp) continue;
            $ext  = strtolower(pathinfo($_FILES['extra_images']['name'][$k], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp'];
            if (in_array($ext, $allowed) && $_FILES['extra_images']['size'][$k] < 3000000) {
                $fname = 'mobile' . time() . $k . '.' . $ext;
                if (move_uploaded_file($tmp, ROOT_PATH . 'uploads/products/' . $fname)) {
                    $imgArr[] = $fname;
                }
            }
        }
        if (!empty($extra_images)) $imgArr = array_merge(explode(',', $extra_images), $imgArr);
        $extra_images = implode(',', array_filter($imgArr));
    }

    if ($id) {
        $pdo->prepare("UPDATE products SET name=?,slug=?,category_id=?,brand_id=?,price=?,sale_price=?,stock=?,sku=?,description=?,specifications=?,main_image=?,images=?,is_featured=?,is_latest=?,status=? WHERE id=?")
            ->execute([$name,$slug,$category_id,$brand_id,$price,$sale_price,$stock,$sku,$description,$specs_json,$main_image,$extra_images,$is_featured,$is_latest,$status,$id]);
        $msg = 'Product updated successfully.';
    } else {
        $pdo->prepare("INSERT INTO products (name,slug,category_id,brand_id,price,sale_price,stock,sku,description,specifications,main_image,images,is_featured,is_latest,status) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")
            ->execute([$name,$slug,$category_id,$brand_id,$price,$sale_price,$stock,$sku,$description,$specs_json,$main_image,$extra_images,$is_featured,$is_latest,$status]);
        $msg = 'Product added successfully.';
    }
    setFlash('success', $msg);
    header('Location: products.php'); exit;
}

$editProduct = null;
if (!empty($_GET['edit'])) {
    $editProduct = getProductById((int)$_GET['edit']);
}

$action = $_GET['action'] ?? '';
$brands = getBrands();
$cats   = getCategories();

$perPage = 15;
$page    = max(1,(int)($_GET['page'] ?? 1));
$offset  = ($page-1)*$perPage;
$search  = sanitize($_GET['search'] ?? '');
$where   = $search ? "WHERE p.name LIKE '%$search%' OR p.sku LIKE '%$search%'" : '';
$total   = $pdo->query("SELECT COUNT(*) FROM products p $where")->fetchColumn();
$products = $pdo->query("SELECT p.*,c.name AS cat_name,b.name AS brand_name FROM products p LEFT JOIN categories c ON p.category_id=c.id LEFT JOIN brands b ON p.brand_id=b.id $where ORDER BY p.created_at DESC LIMIT $perPage OFFSET $offset")->fetchAll();
$totalPages = ceil($total/$perPage);

include 'includes/header.php';
$flash = getFlash(); if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
<?php endif; ?>

<?php if ($action === 'add' || $editProduct): ?>

<div style="margin-bottom:16px;">
    <a href="products.php" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> Back to Products</a>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <div class="admin-card-title"><?= $editProduct ? 'Edit: ' . htmlspecialchars($editProduct['name']) : 'Add New Product' ?></div>
    </div>
    <div class="admin-card-body">
        <form method="POST" action="products.php" enctype="multipart/form-data">
            <?php if ($editProduct): ?>
            <input type="hidden" name="id" value="<?= $editProduct['id'] ?>">
            <input type="hidden" name="existing_image" value="<?= htmlspecialchars($editProduct['main_image']) ?>">
            <input type="hidden" name="existing_extra_images" value="<?= htmlspecialchars($editProduct['images'] ?? '') ?>">
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Product Name *</label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g. Apple iPhone 15"
                           value="<?= htmlspecialchars($editProduct['name'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" class="form-control" placeholder="e.g. APL-IP15-128"
                           value="<?= htmlspecialchars($editProduct['sku'] ?? '') ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-control">
                        <option value="">-- Select Category --</option>
                        <?php foreach ($cats as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= ($editProduct['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Brand</label>
                    <select name="brand_id" class="form-control">
                        <option value="">-- Select Brand --</option>
                        <?php foreach ($brands as $b): ?>
                        <option value="<?= $b['id'] ?>" <?= ($editProduct['brand_id'] ?? '') == $b['id'] ? 'selected' : '' ?>><?= htmlspecialchars($b['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Regular Price (₹) *</label>
                    <input type="number" name="price" class="form-control" required step="0.01" min="0"
                           value="<?= htmlspecialchars($editProduct['price'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Sale Price (₹) <span style="font-weight:400;color:var(--mid);">(optional)</span></label>
                    <input type="number" name="sale_price" class="form-control" step="0.01" min="0"
                           value="<?= htmlspecialchars($editProduct['sale_price'] ?? '') ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Stock Quantity *</label>
                    <input type="number" name="stock" class="form-control" required min="0"
                           value="<?= htmlspecialchars($editProduct['stock'] ?? '0') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="1" <?= ($editProduct['status'] ?? 1) == 1 ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= ($editProduct['status'] ?? 1) == 0 ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
            </div>

            <div class="form-row full">
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" placeholder="Product description..."><?= htmlspecialchars($editProduct['description'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="form-row full">
                <div class="form-group">
                    <label class="form-label">Specifications <span style="font-weight:400;color:var(--mid);">(Key: Value, one per line)</span></label>
                    <textarea name="specifications" class="form-control" rows="8" placeholder="Display: 6.1-inch OLED&#10;Processor: A16 Bionic&#10;RAM: 6GB&#10;Storage: 128GB"><?php
                        if (!empty($editProduct['specifications'])) {
                            $specs = json_decode($editProduct['specifications'], true);
                            if ($specs) { foreach ($specs as $k=>$v) echo htmlspecialchars("$k: $v") . "\n"; }
                        }
                    ?></textarea>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Main Image <span style="font-weight:400;color:var(--mid);">(JPG/PNG, max 3MB)</span></label>
                    <input type="file" name="main_image" class="form-control" accept="image/*" data-preview="mainImgPreview">
                    <div class="img-preview" id="mainImgPreview">
                        <?php if (!empty($editProduct['main_image'])): ?>
                        <img src="<?= getProductImage($editProduct['main_image']) ?>">
                        <?php else: ?>
                        <i class="fa fa-image" style="font-size:1.5rem;"></i>
                        <?php endif; ?>
                    </div>
                    <span class="hint">Name file as: mobile1.jpg, mobile2.jpg, etc.</span>
                </div>
                <div class="form-group">
                    <label class="form-label">Additional Images <span style="font-weight:400;color:var(--mid);">(multiple)</span></label>
                    <input type="file" name="extra_images[]" class="form-control" accept="image/*" multiple>
                    <?php if (!empty($editProduct['images'])): ?>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:8px;">
                        <?php foreach (explode(',', $editProduct['images']) as $img): ?>
                        <div style="width:50px;height:50px;background:var(--light);border-radius:4px;overflow:hidden;">
                            <img src="<?= getProductImage(trim($img)) ?>" style="width:100%;height:100%;object-fit:contain;">
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <div style="display:flex;gap:20px;margin-bottom:20px;font-size:0.88rem;">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" name="is_featured" value="1" <?= !empty($editProduct['is_featured']) ? 'checked' : '' ?>>
                    Mark as Featured
                </label>
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="checkbox" name="is_latest" value="1" <?= !empty($editProduct['is_latest']) ? 'checked' : '' ?>>
                    Mark as New Arrival
                </label>
            </div>

            <div style="display:flex;gap:12px;">
                <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> <?= $editProduct ? 'Update Product' : 'Add Product' ?></button>
                <a href="products.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php else: ?>

<div class="admin-toolbar">
    <form method="GET" action="products.php" style="display:flex;gap:10px;flex:1;">
        <div class="admin-search">
            <input type="text" name="search" placeholder="Search by name or SKU..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <button type="submit" class="btn btn-dark btn-sm"><i class="fa fa-search"></i></button>
        <?php if ($search): ?><a href="products.php" class="btn btn-outline btn-sm">Clear</a><?php endif; ?>
    </form>
    <div style="font-size:0.85rem;color:var(--mid);"><?= $total ?> products</div>
    <a href="products.php?action=add" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Add Product</a>
</div>

<div class="admin-card">
    <div style="overflow-x:auto;">
        <table class="admin-table">
            <thead>
                <tr><th>Image</th><th>Name</th><th>Brand</th><th>Price</th><th>Stock</th><th>Featured</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td><div class="product-thumb-sm"><img src="<?= getProductImage($p['main_image']) ?>"></div></td>
                    <td>
                        <strong><?= htmlspecialchars($p['name']) ?></strong>
                        <?php if ($p['sku']): ?><br><small style="color:var(--mid);"><?= htmlspecialchars($p['sku']) ?></small><?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($p['brand_name'] ?? '-') ?></td>
                    <td>
                        <?php if ($p['sale_price']): ?>
                        <strong>₹<?= number_format($p['sale_price'],0) ?></strong>
                        <br><small style="color:var(--mid);text-decoration:line-through;">₹<?= number_format($p['price'],0) ?></small>
                        <?php else: ?>
                        <strong>₹<?= number_format($p['price'],0) ?></strong>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($p['stock'] == 0): ?>
                        <span class="badge badge-cancelled">Out</span>
                        <?php elseif ($p['stock'] <= 5): ?>
                        <span class="badge badge-packed"><?= $p['stock'] ?></span>
                        <?php else: ?>
                        <span class="badge badge-delivered"><?= $p['stock'] ?></span>
                        <?php endif; ?>
                    </td>
                    <td><?= $p['is_featured'] ? '<i class="fa fa-star" style="color:#f59e0b;"></i>' : '<i class="fa fa-star" style="color:#e0e0e0;"></i>' ?></td>
                    <td><span class="badge badge-<?= $p['status'] ? 'active' : 'inactive' ?>"><?= $p['status'] ? 'Active' : 'Inactive' ?></span></td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="products.php?edit=<?= $p['id'] ?>" class="btn btn-outline btn-sm"><i class="fa fa-edit"></i></a>
                            <a href="<?= BASE_URL ?>product.php?slug=<?= $p['slug'] ?>" target="_blank" class="btn btn-outline btn-sm"><i class="fa fa-eye"></i></a>
                            <a href="products.php?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm confirm-delete"><i class="fa fa-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($products)): ?>
                <tr><td colspan="8" style="text-align:center;padding:30px;color:var(--mid);">No products found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($totalPages > 1): ?>
    <div style="padding:16px 20px;border-top:1px solid var(--border);">
        <div class="admin-pagination">
            <?php for ($i=1;$i<=$totalPages;$i++): ?>
            <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>" class="page-link <?= $i==$page?'active':'' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
