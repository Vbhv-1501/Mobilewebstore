<?php

require_once dirname(__DIR__, 2) . '/includes/functions.php';

function adminGetSetting($key) {
    return getSetting($key);
}

function getLowStockProducts() {
    global $pdo;
    $threshold = (int)getSetting('low_stock_threshold') ?: 5;
    $stmt = $pdo->prepare("SELECT * FROM products WHERE stock > 0 AND stock <= ? AND status = 1 ORDER BY stock ASC");
    $stmt->execute([$threshold]);
    return $stmt->fetchAll();
}

function getAdminStats() {
    global $pdo;
    return [
        'total_orders'    => $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn(),
        'total_revenue'   => $pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE payment_status='paid'")->fetchColumn(),
        'total_products'  => $pdo->query("SELECT COUNT(*) FROM products WHERE status=1")->fetchColumn(),
        'total_users'     => $pdo->query("SELECT COUNT(*) FROM users WHERE status=1")->fetchColumn(),
        'pending_orders'  => $pdo->query("SELECT COUNT(*) FROM orders WHERE order_status='placed'")->fetchColumn(),
        'unread_messages' => $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read=0")->fetchColumn(),
    ];
}
