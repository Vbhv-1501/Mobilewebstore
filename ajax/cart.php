<?php
require_once dirname(__DIR__) . '/includes/functions.php';
header('Content-Type: application/json');

$action = sanitize($_POST['action'] ?? '');

switch ($action) {
    case 'add':
        $pid = (int)($_POST['product_id'] ?? 0);
        $qty = max(1, (int)($_POST['quantity'] ?? 1));
        $ok  = addToCart($pid, $qty);
        echo json_encode([
            'success'    => $ok,
            'cart_count' => getCartCount(),
            'message'    => $ok ? 'Added to cart!' : 'Could not add item. Check stock.',
        ]);
        break;

    case 'remove':
        $cartId = (int)($_POST['cart_id'] ?? 0);
        removeFromCart($cartId);
        $subtotal = getCartTotal();
        $shipping = ($subtotal >= (float)(getSetting('free_shipping_above') ?? 50000)) ? 0 : (float)(getSetting('shipping_charge') ?? 99);
        echo json_encode([
            'success'    => true,
            'cart_count' => getCartCount(),
            'subtotal'   => number_format($subtotal, 2),
            'total'      => number_format($subtotal + $shipping, 2),
            'message'    => 'Item removed.',
        ]);
        break;

    case 'update':
        $cartId  = (int)($_POST['cart_id'] ?? 0);
        $qty     = max(1, (int)($_POST['quantity'] ?? 1));
        updateCartQuantity($cartId, $qty);

        $items   = getCartItems();
        $itemSub = 0;
        foreach ($items as $item) {
            if ($item['id'] == $cartId) { $itemSub = $item['price'] * $item['quantity']; break; }
        }
        $subtotal = getCartTotal();
        $shipping = ($subtotal >= (float)(getSetting('free_shipping_above') ?? 50000)) ? 0 : (float)(getSetting('shipping_charge') ?? 99);
        echo json_encode([
            'success'       => true,
            'cart_count'    => getCartCount(),
            'item_subtotal' => number_format($itemSub, 2),
            'subtotal'      => number_format($subtotal, 2),
            'total'         => number_format($subtotal + $shipping, 2),
        ]);
        break;

    case 'count':
        echo json_encode(['count' => getCartCount()]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action.']);
}
