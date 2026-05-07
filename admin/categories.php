<?php
require_once __DIR__ . '/includes/functions.php';
requireAdmin();
$currentPage = 'categories';
$pageTitle   = 'Category Management';

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM categories WHERE id=?")->execute([(int)$_GET['delete']]);
    setFlash('success','Category deleted.'); header('Location: categories.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = (int)($_POST['id'] ?? 0);
    $name = sanitize($_POST['name'] ?? '');
    $slug = createSlug($name);
    $desc = sanitize($_POST['description'] ?? '');
    $st   = (int)($_POST['status'] ?? 1);
    if ($name) {
        if ($id) {
            $pdo->prepare("UPDATE categories SET name=?,slug=?,description=?,status=? WHERE id=?")->execute([$name,$slug,$desc,$st,$id]);
            setFlash('success','Category updated.');
        } else {
            $chk = $pdo->prepare("SELECT id FROM categories WHERE slug=?"); $chk->execute([$slug]);
            if ($chk->fetch()) $slug .= '-' . time();
            $pdo->prepare("INSERT INTO categories (name,slug,description,status) VALUES(?,?,?,?)")->execute([$name,$slug,$desc,$st]);
            setFlash('success','Category added.');
        }
        header('Location: categories.php'); exit;
    }
}

$editCat = !empty($_GET['edit']) ? $pdo->prepare("SELECT * FROM categories WHERE id=?") : null;
if ($editCat) { $editCat->execute([(int)$_GET['edit']]); $editCat = $editCat->fetch(); }

$cats = $pdo->query("SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id=c.id) AS product_count FROM categories c ORDER BY c.name ASC")->fetchAll();

include 'includes/header.php';
$flash = getFlash(); if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 400px;gap:24px;">
    
    <div class="admin-card">
        <div class="admin-card-header"><div class="admin-card-title">All Categories</div></div>
        <table class="admin-table">
            <thead><tr><th>Name</th><th>Slug</th><th>Products</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($cats as $c): ?>
            <tr>
                <td><strong><?= htmlspecialchars($c['name']) ?></strong><?php if ($c['description']): ?><br><small style="color:var(--mid);"><?= htmlspecialchars(substr($c['description'],0,50)) ?></small><?php endif; ?></td>
                <td><code><?= htmlspecialchars($c['slug']) ?></code></td>
                <td><span class="badge badge-active"><?= $c['product_count'] ?></span></td>
                <td><span class="badge badge-<?= $c['status'] ? 'active' : 'inactive' ?>"><?= $c['status'] ? 'Active' : 'Inactive' ?></span></td>
                <td><div style="display:flex;gap:6px;">
                    <a href="categories.php?edit=<?= $c['id'] ?>" class="btn btn-outline btn-sm"><i class="fa fa-edit"></i></a>
                    <a href="categories.php?delete=<?= $c['id'] ?>" class="btn btn-danger btn-sm confirm-delete"><i class="fa fa-trash"></i></a>
                </div></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($cats)): ?><tr><td colspan="5" style="text-align:center;padding:24px;color:var(--mid);">No categories yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="admin-card">
        <div class="admin-card-header"><div class="admin-card-title"><?= $editCat ? 'Edit Category' : 'Add Category' ?></div></div>
        <div class="admin-card-body">
            <form method="POST" action="categories.php">
                <?php if ($editCat): ?><input type="hidden" name="id" value="<?= $editCat['id'] ?>"><?php endif; ?>
                <div class="form-group" style="margin-bottom:14px;">
                    <label class="form-label">Category Name *</label>
                    <input type="text" name="name" class="form-control" required placeholder="e.g. Smartphones" value="<?= htmlspecialchars($editCat['name'] ?? '') ?>">
                </div>
                <div class="form-group" style="margin-bottom:14px;">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($editCat['description'] ?? '') ?></textarea>
                </div>
                <div class="form-group" style="margin-bottom:16px;">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="1" <?= ($editCat['status'] ?? 1) == 1 ? 'selected':'' ?>>Active</option>
                        <option value="0" <?= ($editCat['status'] ?? 1) == 0 ? 'selected':'' ?>>Inactive</option>
                    </select>
                </div>
                <div style="display:flex;gap:10px;">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> <?= $editCat ? 'Update' : 'Add Category' ?></button>
                    <?php if ($editCat): ?><a href="categories.php" class="btn btn-outline">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
