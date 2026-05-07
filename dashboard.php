<?php
require_once 'includes/functions.php';
requireLogin();
$user = getCurrentUser();

$tab = sanitize($_GET['tab'] ?? 'overview');

$profileMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name    = sanitize($_POST['name'] ?? '');
    $phone   = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $city    = sanitize($_POST['city'] ?? '');
    $state   = sanitize($_POST['state'] ?? '');
    $pincode = sanitize($_POST['pincode'] ?? '');
    if ($name) {
        $pdo->prepare("UPDATE users SET name=?, phone=?, address=?, city=?, state=?, pincode=? WHERE id=?")
            ->execute([$name, $phone, $address, $city, $state, $pincode, $_SESSION['user_id']]);
        $_SESSION['user_name'] = $name;
        $user = getCurrentUser();
        $profileMsg = 'success';
    }

    if (!empty($_POST['new_password'])) {
        if (strlen($_POST['new_password']) >= 6 && $_POST['new_password'] === ($_POST['confirm_password'] ?? '')) {
            $hash = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([$hash, $_SESSION['user_id']]);
            $profileMsg = 'password';
        }
    }
}

$orders = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$orders->execute([$_SESSION['user_id']]);
$orders = $orders->fetchAll();

$wishItems = $pdo->prepare("SELECT w.*, p.name, p.main_image, p.slug, COALESCE(p.sale_price, p.price) AS price
                              FROM wishlist w JOIN products p ON w.product_id = p.id WHERE w.user_id = ?");
$wishItems->execute([$_SESSION['user_id']]);
$wishItems = $wishItems->fetchAll();

$pageTitle = 'My Dashboard';
?>
<?php include 'includes/header.php'; ?>
<script>window.BASE_URL = '<?= BASE_URL ?>';</script>

<div class="page-hero">
    <div class="container">
        <h1>My Dashboard</h1>
        <p>Manage your profile, orders and wishlist</p>
    </div>
</div>

<div class="container">
<div class="dashboard-layout">
    
    <aside class="dash-sidebar">
        <div class="dash-user">
            <div class="dash-avatar"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
            <div class="dash-name"><?= htmlspecialchars($user['name']) ?></div>
            <div class="dash-email"><?= htmlspecialchars($user['email']) ?></div>
        </div>
        <nav class="dash-menu">
            <a href="?tab=overview"  class="<?= $tab === 'overview'  ? 'active' : '' ?>"><i class="fa fa-th-large"></i> Overview</a>
            <a href="?tab=orders"    class="<?= $tab === 'orders'    ? 'active' : '' ?>"><i class="fa fa-shopping-bag"></i> My Orders</a>
            <a href="?tab=wishlist"  class="<?= $tab === 'wishlist'  ? 'active' : '' ?>"><i class="fa fa-heart"></i> Wishlist</a>
            <a href="?tab=profile"   class="<?= $tab === 'profile'   ? 'active' : '' ?>"><i class="fa fa-user"></i> Profile</a>
            <a href="<?= BASE_URL ?>order-tracking.php"><i class="fa fa-map-marker-alt"></i> Track Order</a>
            <a href="<?= BASE_URL ?>logout.php" style="color:var(--red);"><i class="fa fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="dash-content">

        <?php if ($tab === 'overview'): ?>
        
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon orange"><i class="fa fa-shopping-bag"></i></div>
                <div><div class="stat-num"><?= count($orders) ?></div><div class="stat-label">Total Orders</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fa fa-check-circle"></i></div>
                <div><div class="stat-num"><?= count(array_filter($orders, fn($o) => $o['order_status'] === 'delivered')) ?></div><div class="stat-label">Delivered</div></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon red"><i class="fa fa-heart"></i></div>
                <div><div class="stat-num"><?= count($wishItems) ?></div><div class="stat-label">Wishlist Items</div></div>
            </div>
        </div>

        <div class="dash-card">
            <div class="dash-card-title">Recent Orders</div>
            <?php if (empty($orders)): ?>
            <div class="empty-state" style="padding:30px;"><i class="fa fa-shopping-bag"></i><h3>No orders yet</h3><a href="<?= BASE_URL ?>products.php" class="btn btn-primary btn-sm" style="margin-top:12px;">Start Shopping</a></div>
            <?php else: ?>
            <table class="data-table">
                <thead><tr><th>Order #</th><th>Date</th><th>Total</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach (array_slice($orders, 0, 5) as $o): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($o['order_number']) ?></strong></td>
                    <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                    <td><strong><?= formatPrice($o['total']) ?></strong></td>
                    <td><span class="status-badge status-<?= $o['order_status'] ?>"><?= getOrderStatusLabel($o['order_status']) ?></span></td>
                    <td><a href="<?= BASE_URL ?>order-tracking.php?order=<?= urlencode($o['order_number']) ?>" class="btn btn-outline btn-sm">Track</a></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <div style="margin-top:14px;"><a href="?tab=orders" class="view-all">View All Orders <i class="fa fa-arrow-right fa-xs"></i></a></div>
            <?php endif; ?>
        </div>

        <?php elseif ($tab === 'orders'): ?>
        <div class="dash-card">
            <div class="dash-card-title">My Orders</div>
            <?php if (empty($orders)): ?>
            <div class="empty-state"><i class="fa fa-shopping-bag"></i><h3>No orders found</h3><a href="<?= BASE_URL ?>products.php" class="btn btn-primary btn-sm" style="margin-top:12px;">Shop Now</a></div>
            <?php else: ?>
            <table class="data-table">
                <thead><tr><th>Order #</th><th>Date</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach ($orders as $o):
                    $itemCount = $pdo->prepare("SELECT SUM(quantity) FROM order_items WHERE order_id=?");
                    $itemCount->execute([$o['id']]);
                    $cnt = $itemCount->fetchColumn();
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($o['order_number']) ?></strong></td>
                    <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                    <td><?= $cnt ?> item<?= $cnt > 1 ? 's' : '' ?></td>
                    <td><strong><?= formatPrice($o['total']) ?></strong></td>
                    <td><span class="status-badge status-<?= $o['payment_status'] ?>"><?= ucfirst($o['payment_status']) ?></span></td>
                    <td><span class="status-badge status-<?= $o['order_status'] ?>"><?= getOrderStatusLabel($o['order_status']) ?></span></td>
                    <td><a href="<?= BASE_URL ?>order-tracking.php?order=<?= urlencode($o['order_number']) ?>" class="btn btn-outline btn-sm">Track</a></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>

        <?php elseif ($tab === 'wishlist'): ?>
        <div class="dash-card">
            <div class="dash-card-title">My Wishlist (<?= count($wishItems) ?>)</div>
            <?php if (empty($wishItems)): ?>
            <div class="empty-state"><i class="fa fa-heart"></i><h3>Your wishlist is empty</h3><a href="<?= BASE_URL ?>products.php" class="btn btn-primary btn-sm" style="margin-top:12px;">Browse Products</a></div>
            <?php else: ?>
            <div class="wishlist-grid">
                <?php foreach ($wishItems as $item): ?>
                <div style="background:var(--lighter);border:1px solid var(--border);border-radius:8px;overflow:hidden;">
                    <div style="aspect-ratio:1;background:var(--light);overflow:hidden;">
                        <img src="<?= getProductImage($item['main_image']) ?>" alt="" style="width:100%;height:100%;object-fit:contain;padding:10px;">
                    </div>
                    <div style="padding:12px;">
                        <div style="font-size:0.85rem;font-weight:600;margin-bottom:6px;"><?= htmlspecialchars($item['name']) ?></div>
                        <div style="font-size:0.95rem;font-weight:700;color:var(--black);margin-bottom:10px;"><?= formatPrice($item['price']) ?></div>
                        <a href="<?= BASE_URL ?>product.php?slug=<?= urlencode($item['slug']) ?>" class="btn btn-primary btn-sm btn-block">View Product</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <?php elseif ($tab === 'profile'): ?>
        <div class="dash-card">
            <div class="dash-card-title">Edit Profile</div>
            <?php if ($profileMsg === 'success'): ?>
            <div style="background:#dcfce7;color:#166534;padding:10px 14px;border-radius:6px;margin-bottom:16px;font-size:0.85rem;">Profile updated successfully!</div>
            <?php elseif ($profileMsg === 'password'): ?>
            <div style="background:#dcfce7;color:#166534;padding:10px 14px;border-radius:6px;margin-bottom:16px;font-size:0.85rem;">Password changed successfully!</div>
            <?php endif; ?>
            <form method="POST" action="?tab=profile">
                <input type="hidden" name="update_profile" value="1">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" readonly disabled style="background:var(--light);">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone</label>
                        <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">City</label>
                        <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($user['city'] ?? '') ?>">
                    </div>
                    <div class="form-group full">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="2"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">State</label>
                        <input type="text" name="state" class="form-control" value="<?= htmlspecialchars($user['state'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">PIN Code</label>
                        <input type="text" name="pincode" class="form-control" value="<?= htmlspecialchars($user['pincode'] ?? '') ?>">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="margin-top:8px;">Save Changes</button>
            </form>

            <hr class="divider">
            <div class="dash-card-title" style="font-size:0.95rem;margin-bottom:16px;">Change Password</div>
            <form method="POST" action="?tab=profile">
                <input type="hidden" name="update_profile" value="1">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control" placeholder="Min. 6 characters">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Repeat new password">
                    </div>
                </div>
                <button type="submit" class="btn btn-dark btn-sm" style="margin-top:8px;">Update Password</button>
            </form>
        </div>
        <?php endif; ?>
    </main>
</div>
</div>

<?php include 'includes/footer.php'; ?>
