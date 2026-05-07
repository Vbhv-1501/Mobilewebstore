<?php
require_once __DIR__ . '/includes/functions.php';
requireAdmin();
$currentPage = 'settings';
$pageTitle   = 'Store Settings';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['site_name','site_tagline','site_email','site_phone','site_address',
               'paypal_client_id','paypal_mode','free_shipping_above','shipping_charge',
               'low_stock_threshold','meta_description'];
    foreach ($fields as $f) {
        $val = sanitize($_POST[$f] ?? '');
        $pdo->prepare("INSERT INTO settings (key_name,value) VALUES(?,?) ON DUPLICATE KEY UPDATE value=?")->execute([$f,$val,$val]);
    }
    setFlash('success','Settings saved successfully.');
    header('Location: settings.php'); exit;
}

$s = getAllSettings();
include 'includes/header.php';
$flash = getFlash(); if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
<?php endif; ?>

<form method="POST" action="settings.php">
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;">

    <div class="admin-card">
        <div class="admin-card-header"><div class="admin-card-title"><i class="fa fa-store" style="color:var(--accent);margin-right:8px;"></i> General Settings</div></div>
        <div class="admin-card-body">
            <div class="form-group" style="margin-bottom:14px;">
                <label class="form-label">Site Name</label>
                <input type="text" name="site_name" class="form-control" value="<?= htmlspecialchars($s['site_name']??'Mob-Store') ?>">
            </div>
            <div class="form-group" style="margin-bottom:14px;">
                <label class="form-label">Tagline</label>
                <input type="text" name="site_tagline" class="form-control" value="<?= htmlspecialchars($s['site_tagline']??'') ?>">
            </div>
            <div class="form-group" style="margin-bottom:14px;">
                <label class="form-label">Support Email</label>
                <input type="email" name="site_email" class="form-control" value="<?= htmlspecialchars($s['site_email']??'') ?>">
            </div>
            <div class="form-group" style="margin-bottom:14px;">
                <label class="form-label">Phone</label>
                <input type="text" name="site_phone" class="form-control" value="<?= htmlspecialchars($s['site_phone']??'') ?>">
            </div>
            <div class="form-group" style="margin-bottom:14px;">
                <label class="form-label">Address</label>
                <textarea name="site_address" class="form-control" rows="2"><?= htmlspecialchars($s['site_address']??'') ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Meta Description (SEO)</label>
                <textarea name="meta_description" class="form-control" rows="2"><?= htmlspecialchars($s['meta_description']??'') ?></textarea>
            </div>
        </div>
    </div>

    <div>
        <div class="admin-card" style="margin-bottom:24px;">
            <div class="admin-card-header"><div class="admin-card-title"><i class="fa fa-truck" style="color:var(--accent);margin-right:8px;"></i> Shipping Settings</div></div>
            <div class="admin-card-body">
                <div class="form-group" style="margin-bottom:14px;">
                    <label class="form-label">Free Shipping Above (₹)</label>
                    <input type="number" name="free_shipping_above" class="form-control" value="<?= htmlspecialchars($s['free_shipping_above']??'50000') ?>">
                    <span class="hint">Set 0 to always charge shipping.</span>
                </div>
                <div class="form-group" style="margin-bottom:14px;">
                    <label class="form-label">Standard Shipping Charge (₹)</label>
                    <input type="number" name="shipping_charge" class="form-control" value="<?= htmlspecialchars($s['shipping_charge']??'99') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Low Stock Alert Threshold</label>
                    <input type="number" name="low_stock_threshold" class="form-control" value="<?= htmlspecialchars($s['low_stock_threshold']??'5') ?>">
                    <span class="hint">Show warning when stock drops to this level.</span>
                </div>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header"><div class="admin-card-title"><i class="fab fa-paypal" style="color:#003087;margin-right:8px;"></i> PayPal Settings</div></div>
            <div class="admin-card-body">
                <div class="form-group" style="margin-bottom:14px;">
                    <label class="form-label">PayPal Client ID</label>
                    <input type="text" name="paypal_client_id" class="form-control" value="<?= htmlspecialchars($s['paypal_client_id']??'') ?>" placeholder="Your PayPal Client ID">
                </div>
                <div class="form-group">
                    <label class="form-label">PayPal Mode</label>
                    <select name="paypal_mode" class="form-control">
                        <option value="sandbox" <?= ($s['paypal_mode']??'sandbox')==='sandbox'?'selected':'' ?>>Sandbox (Testing)</option>
                        <option value="live"    <?= ($s['paypal_mode']??'')==='live'?'selected':'' ?>>Live (Production)</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

<div style="margin-top:8px;">
    <button type="submit" class="btn btn-primary btn-lg"><i class="fa fa-save"></i> Save All Settings</button>
</div>
</form>

<?php include 'includes/footer.php'; ?>
