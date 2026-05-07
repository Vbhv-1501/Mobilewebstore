<?php
require_once __DIR__ . '/includes/functions.php';
requireAdmin();
$currentPage = 'brands';
$pageTitle   = 'Brand Management';

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM brands WHERE id=?")->execute([(int)$_GET['delete']]);
    setFlash('success','Brand deleted.'); header('Location: brands.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = (int)($_POST['id'] ?? 0);
    $name = sanitize($_POST['name'] ?? '');
    $slug = createSlug($name);
    $st   = (int)($_POST['status'] ?? 1);

    $logo = sanitize($_POST['existing_logo'] ?? '');
    if (!empty($_FILES['logo']['name'])) {
        $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','webp','svg']) && $_FILES['logo']['size'] < 1000000) {
            $fname = 'brand_' . $slug . '_' . time() . '.' . $ext;
            if (move_uploaded_file($_FILES['logo']['tmp_name'], ROOT_PATH . 'uploads/logos/' . $fname)) {
                $logo = $fname;
            }
        }
    }

    if ($name) {
        if ($id) {
            $pdo->prepare("UPDATE brands SET name=?,slug=?,logo=?,status=? WHERE id=?")->execute([$name,$slug,$logo,$st,$id]);
            setFlash('success','Brand updated.');
        } else {
            $pdo->prepare("INSERT INTO brands (name,slug,logo,status) VALUES(?,?,?,?)")->execute([$name,$slug,$logo,$st]);
            setFlash('success','Brand added.');
        }
        header('Location: brands.php'); exit;
    }
}

$editBrand = null;
if (!empty($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM brands WHERE id=?"); $stmt->execute([(int)$_GET['edit']]); $editBrand = $stmt->fetch();
}

$brands = $pdo->query("SELECT b.*, (SELECT COUNT(*) FROM products p WHERE p.brand_id=b.id) AS product_count FROM brands b ORDER BY b.name ASC")->fetchAll();

include 'includes/header.php';
$flash = getFlash(); if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 380px;gap:24px;">
    <div class="admin-card">
        <div class="admin-card-header"><div class="admin-card-title">All Brands</div></div>
        <table class="admin-table">
            <thead><tr><th>Brand</th><th>Slug</th><th>Products</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($brands as $b): ?>
            <tr>
                <td><strong><?= htmlspecialchars($b['name']) ?></strong></td>
                <td><code><?= htmlspecialchars($b['slug']) ?></code></td>
                <td><span class="badge badge-active"><?= $b['product_count'] ?></span></td>
                <td><span class="badge badge-<?= $b['status'] ? 'active':'inactive' ?>"><?= $b['status']?'Active':'Inactive' ?></span></td>
                <td><div style="display:flex;gap:6px;">
                    <a href="brands.php?edit=<?= $b['id'] ?>" class="btn btn-outline btn-sm"><i class="fa fa-edit"></i></a>
                    <a href="brands.php?delete=<?= $b['id'] ?>" class="btn btn-danger btn-sm confirm-delete"><i class="fa fa-trash"></i></a>
                </div></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="admin-card">
        <div class="admin-card-header"><div class="admin-card-title"><?= $editBrand ? 'Edit Brand' : 'Add Brand' ?></div></div>
        <div class="admin-card-body">
            <form method="POST" action="brands.php" enctype="multipart/form-data">
                <?php if ($editBrand): ?><input type="hidden" name="id" value="<?= $editBrand['id'] ?>"><input type="hidden" name="existing_logo" value="<?= htmlspecialchars($editBrand['logo']??'') ?>"><?php endif; ?>
                <div class="form-group" style="margin-bottom:14px;">
                    <label class="form-label">Brand Name *</label>
                    <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($editBrand['name']??'') ?>" placeholder="e.g. Apple">
                </div>
                <div class="form-group" style="margin-bottom:14px;">
                    <label class="form-label">Logo <span style="font-weight:400;color:var(--mid);">(optional)</span></label>
                    <input type="file" name="logo" class="form-control" accept="image/*" data-preview="brandLogoPreview">
                    <div class="img-preview" id="brandLogoPreview">
                        <?php if (!empty($editBrand['logo'])): ?><img src="<?= BASE_URL ?>uploads/logos/<?= htmlspecialchars($editBrand['logo']) ?>"><?php else: ?><i class="fa fa-image" style="font-size:1.5rem;"></i><?php endif; ?>
                    </div>
                </div>
                <div class="form-group" style="margin-bottom:16px;">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="1" <?= ($editBrand['status']??1)==1?'selected':'' ?>>Active</option>
                        <option value="0" <?= ($editBrand['status']??1)==0?'selected':'' ?>>Inactive</option>
                    </select>
                </div>
                <div style="display:flex;gap:10px;">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> <?= $editBrand ? 'Update' : 'Add Brand' ?></button>
                    <?php if ($editBrand): ?><a href="brands.php" class="btn btn-outline">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
