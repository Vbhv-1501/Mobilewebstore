<?php
require_once 'includes/functions.php';
$pageTitle  = 'Track Order';
$orderNum   = sanitize($_GET['order'] ?? '');
$order      = null;
$orderItems = [];
$tracking   = [];

if ($orderNum) {
    $order = getOrderByNumber($orderNum);
    if ($order) {
        $orderItems = getOrderItems($order['id']);
        $tracking   = getOrderTracking($order['id']);
    }
}

$allSteps = [
    'placed'           => ['Order Placed',       'fa-shopping-bag'],
    'packed'           => ['Packed',              'fa-box'],
    'shipped'          => ['Shipped',             'fa-shipping-fast'],
    'in_transit'       => ['In Transit',          'fa-truck'],
    'out_for_delivery' => ['Out for Delivery',    'fa-map-marker-alt'],
    'delivered'        => ['Delivered',           'fa-check-circle'],
];
$statusOrder = array_keys($allSteps);
$currentIdx  = $order ? array_search($order['order_status'], $statusOrder) : -1;
?>
<?php include 'includes/header.php'; ?>

<div class="page-hero">
    <div class="container">
        <h1>Track Your Order</h1>
        <p>Enter your order number to see the latest delivery status</p>
    </div>
</div>

<div class="container">
<div class="tracking-box">
    
    <form method="GET" action="order-tracking.php">
        <div class="tracking-search">
            <input type="text" name="order" class="form-control" 
                   placeholder="Enter Order Number (e.g. ORD-XXXX-123)"
                   value="<?= htmlspecialchars($orderNum) ?>">
            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Track</button>
        </div>
    </form>

    <?php if ($orderNum && !$order): ?>
    <div style="text-align:center;padding:30px;background:var(--light);border-radius:8px;">
        <i class="fa fa-exclamation-circle" style="font-size:2rem;color:var(--accent);margin-bottom:12px;"></i>
        <p style="font-weight:600;color:var(--black);">Order not found</p>
        <p style="font-size:0.85rem;color:var(--mid);">Please check your order number and try again.</p>
    </div>
    <?php endif; ?>

    <?php if ($order): ?>
    
    <div class="order-info-grid">
        <div class="info-card">
            <div class="info-label">Order Number</div>
            <div class="info-value text-orange"><?= htmlspecialchars($order['order_number']) ?></div>
        </div>
        <div class="info-card">
            <div class="info-label">Order Date</div>
            <div class="info-value"><?= date('d M Y', strtotime($order['created_at'])) ?></div>
        </div>
        <div class="info-card">
            <div class="info-label">Total Amount</div>
            <div class="info-value"><?= formatPrice($order['total']) ?></div>
        </div>
        <div class="info-card">
            <div class="info-label">Payment</div>
            <div class="info-value"><span class="status-badge status-<?= $order['payment_status'] ?>"><?= strtoupper($order['payment_status']) ?></span></div>
        </div>
        <div class="info-card">
            <div class="info-label">Current Status</div>
            <div class="info-value"><span class="status-badge status-<?= $order['order_status'] ?>"><?= getOrderStatusLabel($order['order_status']) ?></span></div>
        </div>
        <div class="info-card">
            <div class="info-label">Deliver To</div>
            <div class="info-value" style="font-size:0.85rem;"><?= htmlspecialchars($order['city'] . ', ' . $order['state']) ?></div>
        </div>
    </div>

    <?php if (!empty($orderItems)): ?>
    <h3 style="font-size:0.95rem;font-weight:700;margin-bottom:14px;color:var(--black);">Items in this Order</h3>
    <div style="background:var(--light);border-radius:8px;padding:16px;margin-bottom:28px;">
        <?php foreach ($orderItems as $item): ?>
        <div style="display:flex;gap:12px;align-items:center;<?= !$loop_first = true ? 'border-top:1px solid var(--border);padding-top:12px;margin-top:12px;' : '' ?>">
            <div style="width:55px;height:55px;background:white;border-radius:6px;overflow:hidden;flex-shrink:0;">
                <img src="<?= getProductImage($item['main_image'] ?? '') ?>" style="width:100%;height:100%;object-fit:contain;padding:4px;">
            </div>
            <div style="flex:1;">
                <div style="font-weight:600;font-size:0.88rem;"><?= htmlspecialchars($item['product_name']) ?></div>
                <div style="font-size:0.78rem;color:var(--mid);">Qty: <?= $item['quantity'] ?> × <?= formatPrice($item['price']) ?></div>
            </div>
            <div style="font-weight:700;"><?= formatPrice($item['subtotal']) ?></div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <h3 style="font-size:0.95rem;font-weight:700;margin-bottom:20px;color:var(--black);">Delivery Timeline</h3>
    <div class="tracking-timeline">
        <?php foreach ($allSteps as $key => [$label, $icon]): 
            $idx    = array_search($key, $statusOrder);
            $done   = $order['order_status'] !== 'cancelled' && $idx <= $currentIdx;
            $cur    = $key === $order['order_status'];
            $pending = !$done;
            $cls    = $done ? 'done' : ($cur ? 'current' : 'pending');
            if ($order['order_status'] === 'cancelled' && $key !== 'placed') { $cls = 'pending'; $done = false; }

            $trackEntry = null;
            foreach ($tracking as $t) {
                if ($t['status'] === $key) { $trackEntry = $t; break; }
            }
        ?>
        <div class="timeline-step <?= $cls ?>">
            <div class="step-icon"><i class="fa <?= $icon ?>"></i></div>
            <div class="step-info">
                <h4><?= $label ?></h4>
                <?php if ($trackEntry): ?>
                    <p><?= htmlspecialchars($trackEntry['note'] ?? '') ?></p>
                    <div class="step-date"><?= date('d M Y, h:i A', strtotime($trackEntry['created_at'])) ?></div>
                <?php elseif ($cur): ?>
                    <p>Your order is currently at this stage</p>
                <?php else: ?>
                    <p><?= $done ? 'Completed' : 'Pending' ?></p>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>
</div>

<?php include 'includes/footer.php'; ?>
