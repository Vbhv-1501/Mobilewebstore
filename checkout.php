<?php
require_once 'includes/functions.php';

$cartItems = getCartItems();
if (empty($cartItems)) { header('Location: ' . BASE_URL . 'cart.php'); exit; }

$subtotal = getCartTotal();
$shipping = ($subtotal >= (float)(getSetting('free_shipping_above') ?? 50000)) ? 0 : (float)(getSetting('shipping_charge') ?? 99);
$total    = $subtotal + $shipping;
$user     = getCurrentUser();

$errors   = [];
$formData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['name','email','phone','address','city','state','pincode'];
    foreach ($fields as $f) {
        $formData[$f] = sanitize($_POST[$f] ?? '');
        if (empty($formData[$f])) $errors[$f] = 'This field is required.';
    }

    if (!empty($formData['email']) && !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }

    $payment = in_array($_POST['payment'] ?? '', ['cod','paypal','online']) ? $_POST['payment'] : 'cod';

    if (empty($errors)) {

        $orderNum = generateOrderNumber();
        $stmt = $pdo->prepare("INSERT INTO orders 
            (order_number, user_id, name, email, phone, address, city, state, pincode, 
             payment_method, subtotal, shipping_charge, total, order_status, payment_status)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,'placed','pending')");
        $stmt->execute([
            $orderNum,
            isLoggedIn() ? $_SESSION['user_id'] : null,
            $formData['name'], $formData['email'], $formData['phone'],
            $formData['address'], $formData['city'], $formData['state'], $formData['pincode'],
            $payment, $subtotal, $shipping, $total
        ]);
        $orderId = $pdo->lastInsertId();

        foreach ($cartItems as $item) {
            $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity, subtotal)
                           VALUES (?,?,?,?,?,?)")
                ->execute([$orderId, $item['product_id'], $item['name'], $item['price'], $item['quantity'], $item['price'] * $item['quantity']]);

            $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock > 0")
                ->execute([$item['quantity'], $item['product_id']]);
        }

        $pdo->prepare("INSERT INTO order_tracking (order_id, status, note) VALUES (?, 'placed', 'Order placed successfully')")
            ->execute([$orderId]);

        clearCart();

        if ($payment === 'paypal') {
            header('Location: ' . BASE_URL . 'paypal.php?order_id=' . $orderId);
        } else {
            setFlash('success', 'Order placed successfully! Your order number is ' . $orderNum);
            header('Location: ' . BASE_URL . 'order-success.php?order=' . urlencode($orderNum));
        }
        exit;
    }
}

$pageTitle = 'Checkout';
?>
<?php include 'includes/header.php'; ?>
<script>window.BASE_URL = '<?= BASE_URL ?>';</script>
<div class="loading-overlay"><div class="spinner"></div></div>

<div class="breadcrumb">
    <div class="container">
        <nav>
            <a href="<?= BASE_URL ?>">Home</a><span class="sep">/</span>
            <a href="<?= BASE_URL ?>cart.php">Cart</a><span class="sep">/</span>
            <span class="current">Checkout</span>
        </nav>
    </div>
</div>

<div class="container">
<form method="POST" action="checkout.php" class="validate" id="checkoutForm">
<div class="checkout-layout">

    <div>
        
        <div class="checkout-card">
            <div class="checkout-card-header">
                <span class="step-num">1</span> Shipping Details
            </div>
            <div class="checkout-card-body">
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Full Name <span class="req">*</span></label>
                        <input type="text" name="name" class="form-control <?= isset($errors['name']) ? 'error' : '' ?>" 
                               required value="<?= htmlspecialchars($formData['name'] ?? $user['name'] ?? '') ?>">
                        <span class="error-msg"><?= $errors['name'] ?? '' ?></span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email Address <span class="req">*</span></label>
                        <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'error' : '' ?>" 
                               required value="<?= htmlspecialchars($formData['email'] ?? $user['email'] ?? '') ?>">
                        <span class="error-msg"><?= $errors['email'] ?? '' ?></span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone Number <span class="req">*</span></label>
                        <input type="tel" name="phone" class="form-control <?= isset($errors['phone']) ? 'error' : '' ?>" 
                               required placeholder="10-digit mobile number"
                               value="<?= htmlspecialchars($formData['phone'] ?? $user['phone'] ?? '') ?>">
                        <span class="error-msg"><?= $errors['phone'] ?? '' ?></span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">City <span class="req">*</span></label>
                        <input type="text" name="city" class="form-control <?= isset($errors['city']) ? 'error' : '' ?>" 
                               required value="<?= htmlspecialchars($formData['city'] ?? $user['city'] ?? '') ?>">
                        <span class="error-msg"><?= $errors['city'] ?? '' ?></span>
                    </div>
                    <div class="form-group full">
                        <label class="form-label">Full Address <span class="req">*</span></label>
                        <textarea name="address" class="form-control <?= isset($errors['address']) ? 'error' : '' ?>" 
                                  required rows="2"><?= htmlspecialchars($formData['address'] ?? $user['address'] ?? '') ?></textarea>
                        <span class="error-msg"><?= $errors['address'] ?? '' ?></span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">State <span class="req">*</span></label>
                        <select name="state" class="form-control <?= isset($errors['state']) ? 'error' : '' ?>" required>
                            <option value="">Select State</option>
                            <?php
                            $states = ['Andhra Pradesh','Assam','Bihar','Delhi','Gujarat','Haryana','Himachal Pradesh','Jharkhand','Karnataka','Kerala','Madhya Pradesh','Maharashtra','Odisha','Punjab','Rajasthan','Tamil Nadu','Telangana','Uttar Pradesh','Uttarakhand','West Bengal'];
                            foreach ($states as $s) {
                                $sel = (($formData['state'] ?? $user['state'] ?? '') === $s) ? 'selected' : '';
                                echo "<option value=\"$s\" $sel>$s</option>";
                            }
                            ?>
                        </select>
                        <span class="error-msg"><?= $errors['state'] ?? '' ?></span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">PIN Code <span class="req">*</span></label>
                        <input type="text" name="pincode" class="form-control <?= isset($errors['pincode']) ? 'error' : '' ?>" 
                               required maxlength="6" placeholder="6-digit PIN"
                               value="<?= htmlspecialchars($formData['pincode'] ?? $user['pincode'] ?? '') ?>">
                        <span class="error-msg"><?= $errors['pincode'] ?? '' ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="checkout-card">
            <div class="checkout-card-header">
                <span class="step-num">2</span> Payment Method
            </div>
            <div class="checkout-card-body">
                <div class="payment-options">
                    <div class="payment-option selected" onclick="selectPayment('cod')">
                        <div class="payment-option-inner">
                            <input type="radio" name="payment" value="cod" id="pay_cod" checked>
                            <div>
                                <label for="pay_cod"><i class="fa fa-money-bill-wave" style="color:var(--green);margin-right:6px;"></i> Cash on Delivery</label>
                                <small>Pay when your order arrives at your doorstep</small>
                            </div>
                        </div>
                    </div>
                    <div class="payment-option" onclick="selectPayment('paypal')">
                        <div class="payment-option-inner">
                            <input type="radio" name="payment" value="paypal" id="pay_paypal">
                            <div>
                                <label for="pay_paypal"><i class="fab fa-paypal" style="color:#003087;margin-right:6px;"></i> PayPal</label>
                                <small>Secure payment via PayPal gateway</small>
                            </div>
                        </div>
                    </div>
                    <div class="payment-option" onclick="selectPayment('online')">
                        <div class="payment-option-inner">
                            <input type="radio" name="payment" value="online" id="pay_online">
                            <div>
                                <label for="pay_online"><i class="fa fa-credit-card" style="color:var(--accent);margin-right:6px;"></i> UPI / Net Banking</label>
                                <small>Pay via UPI, Debit/Credit Card or Net Banking</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div>
        <div class="order-summary" style="position:sticky;top:90px;">
            <div class="summary-header">Order Summary</div>
            <div class="summary-body">
                
                <div style="margin-bottom:16px;">
                    <?php foreach ($cartItems as $item): ?>
                    <div style="display:flex;gap:10px;margin-bottom:12px;align-items:center;">
                        <div style="width:50px;height:50px;background:var(--light);border-radius:6px;overflow:hidden;flex-shrink:0;">
                            <img src="<?= getProductImage($item['main_image']) ?>" style="width:100%;height:100%;object-fit:contain;padding:4px;">
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:0.82rem;font-weight:600;color:var(--black);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($item['name']) ?></div>
                            <div style="font-size:0.78rem;color:var(--mid);">Qty: <?= $item['quantity'] ?></div>
                        </div>
                        <div style="font-size:0.88rem;font-weight:700;flex-shrink:0;"><?= formatPrice($item['price'] * $item['quantity']) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <hr class="summary-divider">
                <div class="summary-row"><span>Subtotal</span><span><?= formatPrice($subtotal) ?></span></div>
                <div class="summary-row">
                    <span>Shipping</span>
                    <span><?= $shipping === 0 ? '<span style="color:var(--green);font-weight:600;">FREE</span>' : formatPrice($shipping) ?></span>
                </div>
                <hr class="summary-divider">
                <div class="summary-total"><span>Total</span><span><?= formatPrice($total) ?></span></div>

                <button type="submit" class="btn btn-primary btn-lg btn-block" id="placeOrderBtn">
                    <i class="fa fa-check"></i> Place Order
                </button>
                <div style="text-align:center;margin-top:12px;font-size:0.76rem;color:var(--mid);">
                    <i class="fa fa-lock"></i> Your data is safe & encrypted
                </div>
            </div>
        </div>
    </div>

</div>
</form>
</div>

<script>
function selectPayment(method) {
    document.querySelectorAll('.payment-option').forEach(o => o.classList.remove('selected'));
    const opt = document.getElementById('pay_' + method)?.closest('.payment-option');
    if (opt) {
        opt.classList.add('selected');
        document.getElementById('pay_' + method).checked = true;
    }

    const btn = document.getElementById('placeOrderBtn');
    if (btn) {
        btn.innerHTML = method === 'paypal' 
            ? '<i class="fab fa-paypal"></i> Continue to PayPal' 
            : '<i class="fa fa-check"></i> Place Order';
    }
}

document.getElementById('checkoutForm')?.addEventListener('submit', function() {
    showLoading();
});
</script>
<?php include 'includes/footer.php'; ?>
