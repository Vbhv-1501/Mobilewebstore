<?php
require_once dirname(__DIR__) . '/includes/functions.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'redirect' => BASE_URL . 'login.php', 'message' => 'Please login to use wishlist.']);
    exit;
}

$pid = (int)($_POST['product_id'] ?? 0);
if (!$pid) { echo json_encode(['success' => false, 'message' => 'Invalid product.']); exit; }

$check = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
$check->execute([$_SESSION['user_id'], $pid]);

if ($check->fetch()) {
    $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?")->execute([$_SESSION['user_id'], $pid]);
    echo json_encode(['success' => true, 'in_wishlist' => false, 'message' => 'Removed from wishlist.']);
} else {
    $pdo->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)")->execute([$_SESSION['user_id'], $pid]);
    echo json_encode(['success' => true, 'in_wishlist' => true, 'message' => 'Added to wishlist!']);
}
