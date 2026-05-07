<?php
require_once dirname(__DIR__) . '/includes/functions.php';
header('Content-Type: application/json');

$orderId   = (int)($_POST['order_id'] ?? 0);
$paypalId  = sanitize($_POST['paypal_id'] ?? '');
$orderNum  = sanitize($_POST['order_number'] ?? '');

if (!$orderId || !$paypalId) {
    echo json_encode(['success' => false]); exit;
}

$pdo->prepare("UPDATE orders SET payment_status='paid', payment_id=? WHERE id=?")
    ->execute([$paypalId, $orderId]);

$pdo->prepare("INSERT INTO order_tracking (order_id, status, note) VALUES (?, 'placed', 'Payment received via PayPal. Transaction ID: " . $paypalId . "')")
    ->execute([$orderId]);

echo json_encode(['success' => true, 'order_number' => $orderNum]);
