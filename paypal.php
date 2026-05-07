<?php
require_once 'includes/functions.php';
$pageTitle = 'PayPal Payment';

$orderId = (int)($_GET['order_id'] ?? 0);
$order   = null;
if ($orderId) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id=?");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch();
}

if (!$order) {
    header('Location: ' . BASE_URL); exit;
}

$paypalClientId = getSetting('paypal_client_id') ?: 'YOUR_PAYPAL_CLIENT_ID';
$paypalMode     = getSetting('paypal_mode') ?: 'sandbox';
$sdkUrl = $paypalMode === 'live'
    ? "https://www.paypal.com/sdk/js?client-id={$paypalClientId}&currency=USD"
    : "https://www.sandbox.paypal.com/sdk/js?client-id={$paypalClientId}&currency=USD";

$amountUSD = number_format($order['total'] / 83, 2, '.', '');
?>
<?php include 'includes/header.php'; ?>

<div class="container" style="max-width:600px;padding:40px 20px;">
    <div style="background:var(--white);border:1px solid var(--border);border-radius:12px;overflow:hidden;">
        <div style="background:var(--black);padding:24px 30px;text-align:center;">
            <div style="font-size:1.2rem;font-weight:800;color:white;margin-bottom:4px;">Mob-Store Payment</div>
            <div style="font-size:0.85rem;color:#aaa;">Secure Payment via PayPal</div>
        </div>

        <div style="padding:30px;">
            <div style="background:var(--light);border-radius:8px;padding:20px;margin-bottom:24px;">
                <div style="display:flex;justify-content:space-between;font-size:0.88rem;margin-bottom:8px;">
                    <span style="color:var(--mid);">Order Number</span>
                    <strong><?= htmlspecialchars($order['order_number']) ?></strong>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:0.88rem;margin-bottom:8px;">
                    <span style="color:var(--mid);">Amount (INR)</span>
                    <strong>₹<?= number_format($order['total'], 2) ?></strong>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:0.88rem;">
                    <span style="color:var(--mid);">Amount (USD)</span>
                    <strong>$<?= $amountUSD ?></strong>
                </div>
            </div>

            <div id="paypal-button-container"></div>

            <div style="text-align:center;margin-top:16px;font-size:0.75rem;color:var(--mid);">
                <i class="fa fa-lock"></i> Your payment is secured by PayPal's encryption
            </div>
            <div style="text-align:center;margin-top:10px;">
                <a href="<?= BASE_URL ?>checkout.php" style="font-size:0.82rem;color:var(--mid);">← Cancel and go back</a>
            </div>
        </div>
    </div>
</div>

<script src="<?= htmlspecialchars($sdkUrl) ?>"></script>
<script>
paypal.Buttons({
    createOrder: function(data, actions) {
        return actions.order.create({
            purchase_units: [{
                description: 'Mob-Store Order #<?= htmlspecialchars($order['order_number']) ?>',
                amount: { currency_code: 'USD', value: '<?= $amountUSD ?>' }
            }]
        });
    },
    onApprove: function(data, actions) {
        return actions.order.capture().then(function(details) {

            fetch('<?= BASE_URL ?>ajax/paypal-success.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'order_id=<?= $order['id'] ?>&paypal_id=' + details.id + '&order_number=<?= urlencode($order['order_number']) ?>'
            })
            .then(r => r.json())
            .then(d => {
                if (d.success) {
                    window.location.href = '<?= BASE_URL ?>order-success.php?order=<?= urlencode($order['order_number']) ?>';
                }
            });
        });
    },
    onError: function(err) {
        alert('Payment failed. Please try again or choose a different payment method.');
    }
}).render('#paypal-button-container');
</script>

<?php include 'includes/footer.php'; ?>
