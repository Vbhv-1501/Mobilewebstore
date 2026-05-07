<?php
require_once __DIR__ . '/includes/functions.php';
requireAdmin();
$currentPage = 'banners';
$pageTitle   = 'Banner Management';

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM banners WHERE id=?")->execute([(int)$_GET['delete']]);
    setFlash('success','Banner deleted.'); header('Location: banners.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = (int)($_POST['id'] ?? 0);
    $title    = sanitize($_POST['title'] ?? '');
    $subtitle = sanitize($_POST['subtitle'] ?? '');
    $link     = sanitize($_POST['link'] ?? '#');
    $sort     = (int)($_POST['sort_order'] ?? 0);
    $status   = (int)($_POST['status'] ?? 1);

    $image = sanitize($_POST['existing_image'] ?? '');
    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','webp'])) {
            $bannerCount = $pdo->query("SELECT COUNT(*) FROM banners")->fetchColumn();
            $fname = 'banner' . ($bannerCount + 1) . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], ROOT_PATH . 'uploads/banners/' . $fname)) {
                $image = $fname;
            }
        }
    }

    if ($title && $image) {
        if ($id) {
            $pdo->prepare("UPDATE banners SET title=?,subtitle=?,image=?,link=?,sort_order=?,status=? WHERE id=?")->execute([$title,$subtitle,$image,$link,$sort,$status,$id]);
            setFlash('success','Banner updated.');
        } else {
            $pdo->prepare("INSERT INTO banners (title,subtitle,image,link,sort_order,status) VALUES(?,?,?,?,?,?)")->execute([$title,$subtitle,$image,$link,$sort,$status]);
            setFlash('success','Banner added.');
        }
        header('Location: banners.php'); exit;
    }
}

$editBanner = null;
if (!empty($_GET['edit'])) { $s=$pdo->prepare("SELECT * FROM banners WHERE id=?"); $s->execute([(int)$_GET['edit']]); $editBanner=$s->fetch(); }

$action  = $_GET['action'] ?? '';
$banners = $pdo->query("SELECT * FROM banners ORDER BY sort_order ASC, id ASC")->fetchAll();

include 'includes/header.php';
$flash = getFlash(); if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 380px;gap:24px;">
    <div class="admin-card">
        <div class="admin-card-header">
            <div class="admin-card-title">All Banners</div>
            <a href="banners.php?action=add" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> Add Banner</a>
        </div>
        <?php if (empty($banners)): ?>
        <div style="text-align:center;padding:40px;color:var(--mid);"><i class="fa fa-images" style="font-size:2rem;margin-bottom:10px;display:block;"></i>No banners yet. Add your first banner.</div>
        <?php else: ?>
        <table class="admin-table">
            <thead><tr><th>Preview</th><th>Title</th><th>Link</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($banners as $b): ?>
            <tr>
                <td><div style="width:100px;height:40px;background:var(--light);border-radius:4px;overflow:hidden;">
                    <img src="<?= getBannerImage($b['image']) ?>" style="width:100%;height:100%;object-fit:cover;"></div></td>
                <td><strong><?= htmlspecialchars($b['title']) ?></strong><?php if ($b['subtitle']): ?><br><small style="color:var(--mid);"><?= htmlspecialchars($b['subtitle']) ?></small><?php endif; ?></td>
                <td><small><?= htmlspecialchars($b['link']) ?></small></td>
                <td><?= $b['sort_order'] ?></td>
                <td><span class="badge badge-<?= $b['status']?'active':'inactive' ?>"><?= $b['status']?'Active':'Inactive' ?></span></td>
                <td><div style="display:flex;gap:6px;">
                    <a href="banners.php?edit=<?= $b['id'] ?>" class="btn btn-outline btn-sm"><i class="fa fa-edit"></i></a>
                    <a href="banners.php?delete=<?= $b['id'] ?>" class="btn btn-danger btn-sm confirm-delete"><i class="fa fa-trash"></i></a>
                </div></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

    <div class="admin-card">
        <div class="admin-card-header"><div class="admin-card-title"><?= $editBanner ? 'Edit Banner' : 'Add Banner' ?></div></div>
        <div class="admin-card-body">
            <form method="POST" action="banners.php" enctype="multipart/form-data">
                <?php if ($editBanner): ?><input type="hidden" name="id" value="<?= $editBanner['id'] ?>"><input type="hidden" name="existing_image" value="<?= htmlspecialchars($editBanner['image']??'') ?>"><?php endif; ?>
                <div class="form-group" style="margin-bottom:12px;">
                    <label class="form-label">Banner Title *</label>
                    <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($editBanner['title']??'') ?>" placeholder="e.g. iPhone 15 - Now Available">
                </div>
                <div class="form-group" style="margin-bottom:12px;">
                    <label class="form-label">Subtitle</label>
                    <input type="text" name="subtitle" class="form-control" value="<?= htmlspecialchars($editBanner['subtitle']??'') ?>" placeholder="Starting ₹74,999">
                </div>
                <div class="form-group" style="margin-bottom:12px;">
                    <label class="form-label">Link URL</label>
                    <input type="text" name="link" class="form-control" value="<?= htmlspecialchars($editBanner['link']??'#') ?>" placeholder="product.php?slug=...">
                </div>
                <div class="form-group" style="margin-bottom:12px;">
                    <label class="form-label">Banner Image * <span style="font-weight:400;color:var(--mid);">(JPG/PNG)</span></label>
                    <input type="file" name="image" class="form-control" accept="image/*" data-preview="bannerImgPreview" <?= $editBanner ? '' : 'required' ?>>
                    <div class="img-preview" id="bannerImgPreview" style="width:100%;height:80px;">
                        <?php if (!empty($editBanner['image'])): ?><img src="<?= getBannerImage($editBanner['image']) ?>" style="width:100%;height:100%;object-fit:cover;"><?php else: ?><i class="fa fa-image" style="font-size:1.5rem;"></i><?php endif; ?>
                    </div>
                    <span class="hint">Recommended: 1200×400px. Named banner1.jpg, banner2.jpg, etc.</span>
                </div>
                <div class="form-row" style="margin-bottom:12px;">
                    <div class="form-group">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="<?= htmlspecialchars($editBanner['sort_order']??'0') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="1" <?= ($editBanner['status']??1)==1?'selected':'' ?>>Active</option>
                            <option value="0" <?= ($editBanner['status']??1)==0?'selected':'' ?>>Inactive</option>
                        </select>
                    </div>
                </div>
                <div style="display:flex;gap:10px;">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> <?= $editBanner ? 'Update' : 'Add Banner' ?></button>
                    <?php if ($editBanner): ?><a href="banners.php" class="btn btn-outline">Cancel</a><?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
