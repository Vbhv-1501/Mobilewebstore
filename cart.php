<?php
require_once 'includes/functions.php';
$pageTitle = 'Shopping Cart';
$cartItems = getCartItems();
$subtotal  = getCartTotal();
$shipping  = ($subtotal >= (float)(getSetting('free_shipping_above') ?? 50000)) ? 0 : (float)(getSetting('shipping_charge') ?? 99);
$total     = $subtotal + $shipping;
?>
<?php include 'includes/header.php'; ?>
<script>window.BASE_URL = '<?= BASE_URL ?>';</script>

<div class="breadcrumb">
    <div class="container">
        <nav>
            <a href="<?= BASE_URL ?>">Home</a><span class="sep">/</span>
            <span class="current">Cart</span>
        </nav>
    </div>
</div>

<div class="container">
    <?php if (empty($cartItems)): ?>
    <div class="empty-state" style="padding:80px 20px;">
        <i class="fa fa-shopping-cart"></i>
        <h3>Your Cart is Empty</h3>
        <p>Looks like you haven't added anything yet.</p>
        <a href="<?= BASE_URL ?>products.php" class="btn btn-primary">Start Shopping</a>
    </div>
    <?php else: ?>
    <div class="cart-layout">
        
        <div>
            <div class="cart-table">
                <table>
                    <thead>
                        <tr>
                            <th style="width:50%">Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="cartTableBody">
                        <?php foreach ($cartItems as $item): ?>
                        <tr id="cartRow<?= $item['id'] ?>">
                            <td>
                                <div class="cart-product">
                                    <div class="cart-thumb">
                                        <img src="<?= getProductImage($item['main_image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                                    </div>
                                    <div>
                                        <a href="<?= BASE_URL ?>product.php?slug=<?= urlencode($item['product_id']) ?>" 
                                           class="cart-product-name"><?= htmlspecialchars($item['name']) ?></a>
                                        <div>
                                            <span class="cart-remove js-remove-cart" data-cart-id="<?= $item['id'] ?>">
                                                <i class="fa fa-trash-alt"></i> Remove
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td><strong><?= formatPrice($item['price']) ?></strong></td>
                            <td>
                                <div style="display:flex;align-items:center;gap:0;width:110px;">
                                    <button class="qty-btn" onclick="changeCartQty(<?= $item['id'] ?>, -1, this)" 
                                            style="width:32px;height:32px;border:1px solid var(--border);background:var(--light);border-radius:4px 0 0 4px;cursor:pointer;font-size:0.9rem;">−</button>
                                    <input type="number" class="cart-qty-input" 
                                           value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stock'] ?>"
                                           data-cart-id="<?= $item['id'] ?>"
                                           style="width:44px;height:32px;border:1px solid var(--border);border-left:none;border-right:none;text-align:center;font-family:var(--font);font-size:0.88rem;">
                                    <button class="qty-btn" onclick="changeCartQty(<?= $item['id'] ?>, 1, this)"
                                            style="width:32px;height:32px;border:1px solid var(--border);background:var(--light);border-radius:0 4px 4px 0;cursor:pointer;font-size:0.9rem;">+</button>
                                </div>
                            </td>
                            <td class="cart-subtotal" id="sub<?= $item['id'] ?>">
                                <strong><?= formatPrice($item['price'] * $item['quantity']) ?></strong>
                            </td>
                            <td>
                                <button class="js-remove-cart" data-cart-id="<?= $item['id'] ?>"
                                        style="color:var(--mid);font-size:1rem;background:none;border:none;cursor:pointer;padding:4px;">
                                    <i class="fa fa-times"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;">
                <a href="<?= BASE_URL ?>products.php" class="btn btn-outline">
                    <i class="fa fa-arrow-left"></i> Continue Shopping
                </a>
            </div>
        </div>

        <div>
            <div class="order-summary">
                <div class="summary-header">Order Summary</div>
                <div class="summary-body">
                    <div class="summary-row">
                        <span>Subtotal (<?= count($cartItems) ?> items)</span>
                        <span id="cartSubtotal"><?= formatPrice($subtotal) ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span id="cartShipping">
                            <?php if ($shipping === 0): ?>
                            <span style="color:var(--green);font-weight:600;">FREE</span>
                            <?php else: ?>
                            <?= formatPrice($shipping) ?>
                            <?php endif; ?>
                        </span>
                    </div>
                    <?php if ($shipping > 0): ?>
                    <div style="font-size:0.75rem;color:var(--mid);margin-bottom:10px;">
                        Add <?= formatPrice((float)(getSetting('free_shipping_above') ?? 50000) - $subtotal) ?> more for free shipping
                    </div>
                    <?php endif; ?>
                    <hr class="summary-divider">
                    <div class="summary-total">
                        <span>Total</span>
                        <span id="cartTotal"><?= formatPrice($total) ?></span>
                    </div>
                    <a href="<?= BASE_URL ?>checkout.php" class="btn btn-primary btn-lg btn-block">
                        Proceed to Checkout <i class="fa fa-arrow-right"></i>
                    </a>
                    <div style="text-align:center;margin-top:14px;font-size:0.78rem;color:var(--mid);">
                        <i class="fa fa-lock"></i> Secure & Encrypted Checkout
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
function changeCartQty(cartId, delta, btn) {
    const row   = document.getElementById('cartRow' + cartId);
    const input = row?.querySelector('.cart-qty-input');
    if (!input) return;
    const max = parseInt(input.max) || 99;
    let qty = parseInt(input.value) + delta;
    qty = Math.max(1, Math.min(qty, max));
    input.value = qty;
    fetch(BASE_URL + 'ajax/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=update&cart_id=${cartId}&quantity=${qty}`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            updateCartBadge(data.cart_count);
            if (data.item_subtotal !== undefined) {
                const sub = document.getElementById('sub' + cartId);
                if (sub) sub.innerHTML = '<strong>₹' + parseFloat(data.item_subtotal).toFixed(2) + '</strong>';
            }
            const st = document.getElementById('cartSubtotal');
            const tt = document.getElementById('cartTotal');
            if (st && data.subtotal) st.textContent = '₹' + parseFloat(data.subtotal).toFixed(2);
            if (tt && data.total)    tt.textContent = '₹' + parseFloat(data.total).toFixed(2);
        }
    });
}
</script>
<?php include 'includes/footer.php'; ?>
