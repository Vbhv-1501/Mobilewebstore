<?php
require_once __DIR__ . '/includes/functions.php';
requireAdmin();
$currentPage = 'dashboard';
$pageTitle   = 'Dashboard';

$stats      = getAdminStats();
$lowStock   = getLowStockProducts();

$recentOrders = $pdo->query("SELECT o.*, u.name AS user_name FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 10")->fetchAll();

$monthlyRev = $pdo->query("SELECT DATE_FORMAT(created_at,'%b %Y') AS month, SUM(total) AS revenue
                            FROM orders WHERE payment_status='paid' AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                            GROUP BY YEAR(created_at), MONTH(created_at) ORDER BY created_at ASC")->fetchAll();

include 'includes/header.php';
?>

<div class="admin-stats">
    <div class="admin-stat">
        <div class="admin-stat-icon icon-orange"><i class="fa fa-shopping-bag"></i></div>
        <div><div class="admin-stat-num"><?= number_format($stats['total_orders']) ?></div><div class="admin-stat-label">Total Orders</div></div>
    </div>
    <div class="admin-stat">
        <div class="admin-stat-icon icon-green"><i class="fa fa-rupee-sign"></i></div>
        <div><div class="admin-stat-num">₹<?= number_format($stats['total_revenue'], 0) ?></div><div class="admin-stat-label">Total Revenue</div></div>
    </div>
    <div class="admin-stat">
        <div class="admin-stat-icon icon-dark"><i class="fa fa-mobile-alt"></i></div>
        <div><div class="admin-stat-num"><?= number_format($stats['total_products']) ?></div><div class="admin-stat-label">Total Products</div></div>
    </div>
    <div class="admin-stat">
        <div class="admin-stat-icon icon-red"><i class="fa fa-users"></i></div>
        <div><div class="admin-stat-num"><?= number_format($stats['total_users']) ?></div><div class="admin-stat-label">Registered Users</div></div>
    </div>
</div>

<?php if (!empty($lowStock)): ?>
<div class="low-stock-warn">
    <i class="fa fa-exclamation-triangle" style="font-size:1.2rem;color:#d97706;"></i>
    <div>
        <strong><?= count($lowStock) ?> product<?= count($lowStock) > 1 ? 's' : '' ?> running low on stock!</strong>
        <?php foreach ($lowStock as $ls): ?>
        <span style="margin-left:10px;background:rgba(0,0,0,.08);padding:2px 8px;border-radius:4px;font-size:0.8rem;">
            <?= htmlspecialchars($ls['name']) ?> (<?= $ls['stock'] ?> left)
        </span>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1fr 340px;gap:24px;">
    
    <div class="admin-card">
        <div class="admin-card-header">
            <div class="admin-card-title">Recent Orders</div>
            <a href="orders.php" class="btn btn-outline btn-sm">View All</a>
        </div>
        <div style="overflow-x:auto;">
            <table class="admin-table">
                <thead>
                    <tr><th>Order #</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $o): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($o['order_number']) ?></strong></td>
                        <td><?= htmlspecialchars($o['name']) ?></td>
                        <td><strong>₹<?= number_format($o['total'], 2) ?></strong></td>
                        <td><span class="badge badge-<?= $o['payment_status'] ?>"><?= ucfirst($o['payment_status']) ?></span></td>
                        <td><span class="badge badge-<?= $o['order_status'] ?>"><?= getOrderStatusLabel($o['order_status']) ?></span></td>
                        <td><?= date('d M', strtotime($o['created_at'])) ?></td>
                        <td><a href="orders.php?view=<?= $o['id'] ?>" class="btn btn-outline btn-sm">View</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div>
        <div class="admin-card" style="margin-bottom:20px;">
            <div class="admin-card-header"><div class="admin-card-title">Quick Actions</div></div>
            <div class="admin-card-body" style="display:flex;flex-direction:column;gap:10px;">
                <a href="products.php?action=add" class="btn btn-primary btn-block"><i class="fa fa-plus"></i> Add Product</a>
                <a href="orders.php" class="btn btn-dark btn-block"><i class="fa fa-shopping-bag"></i> Manage Orders</a>
                <a href="banners.php?action=add" class="btn btn-outline btn-block"><i class="fa fa-images"></i> Add Banner</a>
                <a href="reports.php" class="btn btn-outline btn-block"><i class="fa fa-chart-bar"></i> View Reports</a>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header"><div class="admin-card-title">Order Status Summary</div></div>
            <div class="admin-card-body">
                <?php
                $statuses = ['placed','packed','shipped','in_transit','out_for_delivery','delivered','cancelled'];
                foreach ($statuses as $s):
                    $cnt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE order_status=?");
                    $cnt->execute([$s]);
                    $c = $cnt->fetchColumn();
                ?>
                <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid var(--border);font-size:0.84rem;">
                    <span><?= getOrderStatusLabel($s) ?></span>
                    <span class="badge badge-<?= $s ?>"><?= $c ?></span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
