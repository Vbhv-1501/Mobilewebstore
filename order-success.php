<?php
require_once 'includes/functions.php';
$orderNum = sanitize($_GET['order'] ?? '');
$order    = $orderNum ? getOrderByNumber($orderNum) : null;
$pageTitle = 'Order Placed Successfully';
?>
<?php include 'includes/header.php'; ?>

<div class="container" style="padding:60px 20px;max-width:700px;margin:0 auto;text-align:center;">
    <div style="background:var(--white);border:1px solid var(--border);border-radius:12px;padding:50px 40px;">
        <div style="width:80px;height:80px;background:#dcfce7;border-radius:50%;display:grid;place-items:center;margin:0 auto 24px;font-size:2rem;color:#16a34a;">
            <i class="fa fa-check"></i>
        </div>
        <h1 style="font-size:1.6rem;font-weight:800;color:var(--black);margin-bottom:12px;">Order Placed Successfully!</h1>
        <?php if ($order): ?>
        <p style="font-size:1rem;color:var(--mid);margin-bottom:6px;">Thank you, <strong><?= htmlspecialchars($order['name']) ?></strong>!</p>
        <p style="font-size:0.9rem;color:var(--mid);margin-bottom:24px;">
            Your order confirmation has been sent to <strong><?= htmlspecialchars($order['email']) ?></strong>
        </p>

        <div style="background:var(--lighter);border:1px solid var(--border);border-radius:8px;padding:20px;margin-bottom:28px;text-align:left;">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:0.88rem;">
                <div><span style="color:var(--mid);">Order Number</span><br><strong style="color:var(--accent);font-size:1rem;"><?= htmlspecialchars($order['order_number']) ?></strong></div>
                <div><span style="color:var(--mid);">Total Amount</span><br><strong><?= formatPrice($order['total']) ?></strong></div>
                <div><span style="color:var(--mid);">Payment Method</span><br><strong><?= strtoupper($order['payment_method']) ?></strong></div>
                <div><span style="color:var(--mid);">Order Status</span><br><span class="status-badge status-placed">Order Placed</span></div>
            </div>
        </div>

        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a href="<?= BASE_URL ?>order-tracking.php?order=<?= urlencode($order['order_number']) ?>" class="btn btn-primary">
                <i class="fa fa-map-marker-alt"></i> Track Order
            </a>
            <?php if (isLoggedIn()): ?>
            <a href="<?= BASE_URL ?>dashboard.php" class="btn btn-dark">
                <i class="fa fa-th-large"></i> My Dashboard
            </a>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>products.php" class="btn btn-outline">
                <i class="fa fa-shopping-bag"></i> Continue Shopping
            </a>
        </div>
        <?php else: ?>
        <p style="color:var(--mid);margin-bottom:24px;">Your order has been placed. You can track it using your order number.</p>
        <a href="<?= BASE_URL ?>order-tracking.php" class="btn btn-primary">Track Order</a>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
