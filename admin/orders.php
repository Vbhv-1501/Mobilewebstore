<?php
require_once __DIR__ . '/includes/functions.php';
requireAdmin();
$currentPage = 'orders';
$pageTitle   = 'Order Management';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_order'])) {
    $oid      = (int)$_POST['order_id'];
    $status   = sanitize($_POST['order_status']);
    $payStatus= sanitize($_POST['payment_status']);
    $note     = sanitize($_POST['tracking_note'] ?? '');
    $validSt  = ['placed','packed','shipped','in_transit','out_for_delivery','delivered','cancelled'];
    $validPay = ['pending','paid','failed','refunded'];

    if (in_array($status, $validSt) && in_array($payStatus, $validPay)) {
        $pdo->prepare("UPDATE orders SET order_status=?, payment_status=? WHERE id=?")
            ->execute([$status, $payStatus, $oid]);
        $pdo->prepare("INSERT INTO order_tracking (order_id, status, note, updated_by) VALUES (?,?,?,'admin')")
            ->execute([$oid, $status, $note ?: getOrderStatusLabel($status)]);
        setFlash('success', 'Order updated successfully.');
        header('Location: orders.php?view=' . $oid);
        exit;
    }
}

$viewOrder = null;
if (!empty($_GET['view'])) {
    $viewOrder = $pdo->prepare("SELECT o.*, u.name AS user_name, u.email AS user_email FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE o.id = ?");
    $viewOrder->execute([(int)$_GET['view']]);
    $viewOrder = $viewOrder->fetch();
}

$search   = sanitize($_GET['search'] ?? '');
$statusF  = sanitize($_GET['status'] ?? '');
$perPage  = 15;
$page     = max(1, (int)($_GET['page'] ?? 1));
$offset   = ($page - 1) * $perPage;

$where  = ['1=1'];
$params = [];
if ($search)  { $where[] = '(o.order_number LIKE ? OR o.name LIKE ? OR o.email LIKE ?)'; $params = array_merge($params, ["%$search%","%$search%","%$search%"]); }
if ($statusF) { $where[] = 'o.order_status = ?'; $params[] = $statusF; }
$whereStr = implode(' AND ', $where);

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM orders o WHERE $whereStr");
$countStmt->execute($params);
$totalOrders = $countStmt->fetchColumn();
$totalPages  = ceil($totalOrders / $perPage);

$orders = $pdo->prepare("SELECT o.*, u.name AS user_name FROM orders o LEFT JOIN users u ON o.user_id = u.id WHERE $whereStr ORDER BY o.created_at DESC LIMIT $perPage OFFSET $offset");
$orders->execute($params);
$orders = $orders->fetchAll();

include 'includes/header.php';
?>

<?php $flash = getFlash(); if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
<?php endif; ?>

<?php if ($viewOrder): ?>

<div style="margin-bottom:16px;"><a href="orders.php" class="btn btn-outline btn-sm"><i class="fa fa-arrow-left"></i> Back to Orders</a></div>

<div style="display:grid;grid-template-columns:1fr 360px;gap:24px;">
    <div>
        
        <div class="admin-card" style="margin-bottom:20px;">
            <div class="admin-card-header">
                <div class="admin-card-title">Order #<?= htmlspecialchars($viewOrder['order_number']) ?></div>
                <span class="badge badge-<?= $viewOrder['order_status'] ?>"><?= getOrderStatusLabel($viewOrder['order_status']) ?></span>
            </div>
            <div class="admin-card-body">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;font-size:0.87rem;margin-bottom:20px;">
                    <div><strong>Customer:</strong> <?= htmlspecialchars($viewOrder['name']) ?><br><small><?= htmlspecialchars($viewOrder['email']) ?></small><br><small><?= htmlspecialchars($viewOrder['phone']) ?></small></div>
                    <div><strong>Order Date:</strong> <?= date('d M Y, h:i A', strtotime($viewOrder['created_at'])) ?><br><strong>Payment:</strong> <?= strtoupper($viewOrder['payment_method']) ?><br><strong>Pay Status:</strong> <span class="badge badge-<?= $viewOrder['payment_status'] ?>"><?= ucfirst($viewOrder['payment_status']) ?></span></div>
                    <div><strong>Delivery Address:</strong><br><?= htmlspecialchars($viewOrder['address'] . ', ' . $viewOrder['city'] . ', ' . $viewOrder['state'] . ' - ' . $viewOrder['pincode']) ?></div>
                    <div><strong>Order Total:</strong> ₹<?= number_format($viewOrder['total'], 2) ?><br><small>Subtotal: ₹<?= number_format($viewOrder['subtotal'], 2) ?></small><br><small>Shipping: ₹<?= number_format($viewOrder['shipping_charge'], 2) ?></small></div>
                </div>

                <strong style="font-size:0.88rem;display:block;margin-bottom:10px;">Order Items</strong>
                <?php $items = getOrderItems($viewOrder['id']); ?>
                <table class="admin-table">
                    <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
                    <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div class="product-thumb-sm"><img src="<?= getProductImage($item['main_image'] ?? '') ?>"></div>
                                <?= htmlspecialchars($item['product_name']) ?>
                            </div>
                        </td>
                        <td>₹<?= number_format($item['price'], 2) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td><strong>₹<?= number_format($item['subtotal'], 2) ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header"><div class="admin-card-title">Tracking History</div></div>
            <div class="admin-card-body">
                <?php $tracking = getOrderTracking($viewOrder['id']); ?>
                <?php if (empty($tracking)): ?>
                <p style="color:var(--mid);font-size:0.85rem;">No tracking history yet.</p>
                <?php else: ?>
                <?php foreach (array_reverse($tracking) as $t): ?>
                <div style="display:flex;gap:12px;margin-bottom:14px;padding-bottom:14px;border-bottom:1px solid var(--border);">
                    <div style="width:10px;height:10px;background:var(--accent);border-radius:50%;flex-shrink:0;margin-top:5px;"></div>
                    <div>
                        <div style="font-weight:700;font-size:0.85rem;"><?= getOrderStatusLabel($t['status']) ?></div>
                        <div style="font-size:0.8rem;color:var(--mid);"><?= htmlspecialchars($t['note'] ?? '') ?></div>
                        <div style="font-size:0.76rem;color:#aaa;margin-top:2px;"><?= date('d M Y, h:i A', strtotime($t['created_at'])) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div>
        <div class="admin-card" style="position:sticky;top:20px;">
            <div class="admin-card-header"><div class="admin-card-title">Update Order</div></div>
            <div class="admin-card-body">
                <form method="POST" action="orders.php?view=<?= $viewOrder['id'] ?>">
                    <input type="hidden" name="update_order" value="1">
                    <input type="hidden" name="order_id" value="<?= $viewOrder['id'] ?>">
                    <div class="form-group" style="margin-bottom:14px;">
                        <label class="form-label">Order Status</label>
                        <select name="order_status" class="form-control">
                            <?php foreach (['placed','packed','shipped','in_transit','out_for_delivery','delivered','cancelled'] as $s): ?>
                            <option value="<?= $s ?>" <?= $viewOrder['order_status'] === $s ? 'selected' : '' ?>><?= getOrderStatusLabel($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom:14px;">
                        <label class="form-label">Payment Status</label>
                        <select name="payment_status" class="form-control">
                            <?php foreach (['pending','paid','failed','refunded'] as $s): ?>
                            <option value="<?= $s ?>" <?= $viewOrder['payment_status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom:16px;">
                        <label class="form-label">Tracking Note (optional)</label>
                        <textarea name="tracking_note" class="form-control" rows="3" placeholder="e.g. Dispatched via Blue Dart, AWB: 123456"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-save"></i> Update Order</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php else: ?>

<div class="admin-toolbar">
    <form method="GET" action="orders.php" style="display:flex;gap:10px;flex:1;flex-wrap:wrap;">
        <div class="admin-search">
            <input type="text" name="search" placeholder="Search order #, name, email..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <select name="status" class="form-control" style="width:auto;">
            <option value="">All Statuses</option>
            <?php foreach (['placed','packed','shipped','in_transit','out_for_delivery','delivered','cancelled'] as $s): ?>
            <option value="<?= $s ?>" <?= $statusF === $s ? 'selected' : '' ?>><?= getOrderStatusLabel($s) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-dark btn-sm"><i class="fa fa-search"></i> Filter</button>
        <a href="orders.php" class="btn btn-outline btn-sm">Clear</a>
    </form>
    <div style="font-size:0.85rem;color:var(--mid);">Total: <strong><?= $totalOrders ?></strong></div>
</div>

<div class="admin-card">
    <div style="overflow-x:auto;">
        <table class="admin-table">
            <thead>
                <tr><th>Order #</th><th>Customer</th><th>Date</th><th>Total</th><th>Payment</th><th>Method</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($o['order_number']) ?></strong></td>
                    <td><?= htmlspecialchars($o['name']) ?><br><small style="color:var(--mid);"><?= htmlspecialchars($o['email'] ?? '') ?></small></td>
                    <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                    <td><strong>₹<?= number_format($o['total'], 2) ?></strong></td>
                    <td><span class="badge badge-<?= $o['payment_status'] ?>"><?= ucfirst($o['payment_status']) ?></span></td>
                    <td><?= strtoupper($o['payment_method']) ?></td>
                    <td><span class="badge badge-<?= $o['order_status'] ?>"><?= getOrderStatusLabel($o['order_status']) ?></span></td>
                    <td><a href="orders.php?view=<?= $o['id'] ?>" class="btn btn-outline btn-sm">Manage</a></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($orders)): ?>
                <tr><td colspan="8" style="text-align:center;padding:30px;color:var(--mid);">No orders found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php if ($totalPages > 1): ?>
    <div style="padding:16px 20px;border-top:1px solid var(--border);">
        <div class="admin-pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($statusF) ?>" 
               class="page-link <?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
