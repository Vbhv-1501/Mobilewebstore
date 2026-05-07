<?php
require_once __DIR__ . '/includes/functions.php';
requireAdmin();
$currentPage = 'reports';
$pageTitle   = 'Sales Reports';

$from = sanitize($_GET['from'] ?? date('Y-m-01'));
$to   = sanitize($_GET['to']   ?? date('Y-m-d'));

$summary = $pdo->prepare("SELECT COUNT(*) AS total_orders, COALESCE(SUM(total),0) AS revenue, COALESCE(SUM(subtotal),0) AS subtotal, COALESCE(SUM(shipping_charge),0) AS shipping
                           FROM orders WHERE DATE(created_at) BETWEEN ? AND ? AND payment_status != 'failed'");
$summary->execute([$from, $to]);
$summary = $summary->fetch();

$byStatus = $pdo->prepare("SELECT order_status, COUNT(*) AS cnt FROM orders WHERE DATE(created_at) BETWEEN ? AND ? GROUP BY order_status");
$byStatus->execute([$from, $to]);
$byStatus = $byStatus->fetchAll();

$topProducts = $pdo->prepare("SELECT oi.product_name, SUM(oi.quantity) AS qty_sold, SUM(oi.subtotal) AS revenue
                               FROM order_items oi JOIN orders o ON oi.order_id=o.id
                               WHERE DATE(o.created_at) BETWEEN ? AND ? AND o.payment_status != 'failed'
                               GROUP BY oi.product_id, oi.product_name ORDER BY revenue DESC LIMIT 10");
$topProducts->execute([$from, $to]);
$topProducts = $topProducts->fetchAll();

$orders = $pdo->prepare("SELECT o.*, u.name AS user_name FROM orders o LEFT JOIN users u ON o.user_id=u.id WHERE DATE(o.created_at) BETWEEN ? AND ? ORDER BY o.created_at DESC");
$orders->execute([$from, $to]);
$orders = $orders->fetchAll();

include 'includes/header.php';
?>

<div class="admin-card" style="margin-bottom:24px;">
    <div class="admin-card-body" style="padding:16px;">
        <form method="GET" style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
            <div style="display:flex;align-items:center;gap:8px;font-size:0.87rem;font-weight:600;">
                <label>From:</label>
                <input type="date" name="from" class="form-control" style="width:160px;" value="<?= htmlspecialchars($from) ?>">
            </div>
            <div style="display:flex;align-items:center;gap:8px;font-size:0.87rem;font-weight:600;">
                <label>To:</label>
                <input type="date" name="to" class="form-control" style="width:160px;" value="<?= htmlspecialchars($to) ?>">
            </div>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-filter"></i> Generate Report</button>
            <button type="button" onclick="window.print()" class="btn btn-dark btn-sm"><i class="fa fa-print"></i> Print Report</button>
        </form>
    </div>
</div>

<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-bottom:24px;">
    <?php
    $stats = [
        ['Total Orders',    $summary['total_orders'], 'fa-shopping-bag', 'icon-orange'],
        ['Total Revenue',   '₹'.number_format($summary['revenue'],2), 'fa-rupee-sign', 'icon-green'],
        ['Subtotal',        '₹'.number_format($summary['subtotal'],2), 'fa-tags', 'icon-dark'],
        ['Shipping Income', '₹'.number_format($summary['shipping'],2), 'fa-truck', 'icon-red'],
    ];
    foreach ($stats as [$label, $val, $icon, $cls]):
    ?>
    <div class="admin-stat">
        <div class="admin-stat-icon <?= $cls ?>"><i class="fa <?= $icon ?>"></i></div>
        <div><div class="admin-stat-num"><?= $val ?></div><div class="admin-stat-label"><?= $label ?></div></div>
    </div>
    <?php endforeach; ?>
</div>

<div style="display:grid;grid-template-columns:1fr 300px;gap:24px;margin-bottom:24px;">
    
    <div class="admin-card">
        <div class="admin-card-header"><div class="admin-card-title">Top Selling Products</div></div>
        <table class="admin-table">
            <thead><tr><th>#</th><th>Product</th><th>Units Sold</th><th>Revenue</th></tr></thead>
            <tbody>
            <?php foreach ($topProducts as $i => $p): ?>
            <tr>
                <td><?= $i+1 ?></td>
                <td><?= htmlspecialchars($p['product_name']) ?></td>
                <td><strong><?= $p['qty_sold'] ?></strong></td>
                <td><strong>₹<?= number_format($p['revenue'],2) ?></strong></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($topProducts)): ?><tr><td colspan="4" style="text-align:center;padding:20px;color:var(--mid);">No sales in this period.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="admin-card">
        <div class="admin-card-header"><div class="admin-card-title">Orders by Status</div></div>
        <div class="admin-card-body">
            <?php foreach ($byStatus as $s): ?>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);font-size:0.85rem;">
                <span><?= getOrderStatusLabel($s['order_status']) ?></span>
                <span class="badge badge-<?= $s['order_status'] ?>"><?= $s['cnt'] ?></span>
            </div>
            <?php endforeach; ?>
            <?php if (empty($byStatus)): ?><p style="color:var(--mid);font-size:0.85rem;">No orders in this period.</p><?php endif; ?>
        </div>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-header">
        <div class="admin-card-title">All Orders in Period (<?= count($orders) ?>)</div>
    </div>
    <div style="overflow-x:auto;">
        <table class="admin-table">
            <thead><tr><th>Order #</th><th>Customer</th><th>Date</th><th>Payment</th><th>Status</th><th>Total</th></tr></thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
            <tr>
                <td><?= htmlspecialchars($o['order_number']) ?></td>
                <td><?= htmlspecialchars($o['name']) ?></td>
                <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                <td><span class="badge badge-<?= $o['payment_status'] ?>"><?= ucfirst($o['payment_status']) ?></span></td>
                <td><span class="badge badge-<?= $o['order_status'] ?>"><?= getOrderStatusLabel($o['order_status']) ?></span></td>
                <td><strong>₹<?= number_format($o['total'],2) ?></strong></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($orders)): ?><tr><td colspan="6" style="text-align:center;padding:20px;color:var(--mid);">No orders in this date range.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
@media print {
    .admin-sidebar,.admin-header form,.btn { display:none!important; }
    .admin-main { margin-left:0; }
    .admin-header h1 { font-size:1.5rem; }
}
</style>

<?php include 'includes/footer.php'; ?>
