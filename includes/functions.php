<?php
// ============================================================
// Mob-Store - Core Functions (MariaDB Compatible)
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once dirname(__DIR__) . '/config/db.php';

// ============================================================
// SANITIZATION & SECURITY
// ============================================================

function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function generateToken() {
    return bin2hex(random_bytes(32));
}

function formatPrice($amount) {
    return '₹' . number_format((float)$amount, 2);
}

function generateOrderNumber() {
    return 'ORD-' . strtoupper(substr(uniqid(), -6)) . '-' . rand(100, 999);
}

function createSlug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9\s-]/', '', $string);
    $string = preg_replace('/[\s-]+/', '-', $string);
    return trim($string, '-');
}

// ============================================================
// SETTINGS
// ============================================================

function getSetting($key) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT value FROM settings WHERE key_name = ?");
    $stmt->execute([$key]);
    $row = $stmt->fetch();
    return $row ? $row['value'] : null;
}

function getAllSettings() {
    global $pdo;
    $stmt = $pdo->query("SELECT key_name, value FROM settings");
    $settings = [];
    while ($row = $stmt->fetch()) {
        $settings[$row['key_name']] = $row['value'];
    }
    return $settings;
}

// ============================================================
// AUTHENTICATION
// ============================================================

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . 'login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

function requireAdmin() {
    if (!isAdmin()) {
        header('Location: ' . ADMIN_URL . 'login.php');
        exit;
    }
}

function getCurrentUser() {
    global $pdo;
    if (!isLoggedIn()) return null;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

// ============================================================
// PRODUCTS
// ============================================================

function getProducts($filters = [], $limit = 12, $offset = 0) {
    global $pdo;

    // Cast to int — fixes MariaDB LIMIT/OFFSET string binding error
    $limit  = (int)$limit;
    $offset = (int)$offset;

    $where  = ['p.status = 1'];
    $params = [];

    if (!empty($filters['category_id'])) {
        $where[]  = 'p.category_id = ?';
        $params[] = (int)$filters['category_id'];
    }
    if (!empty($filters['brand_id'])) {
        $where[]  = 'p.brand_id = ?';
        $params[] = (int)$filters['brand_id'];
    }
    if (!empty($filters['min_price'])) {
        $where[]  = 'COALESCE(p.sale_price, p.price) >= ?';
        $params[] = (float)$filters['min_price'];
    }
    if (!empty($filters['max_price'])) {
        $where[]  = 'COALESCE(p.sale_price, p.price) <= ?';
        $params[] = (float)$filters['max_price'];
    }
    if (!empty($filters['search'])) {
        $where[]  = '(p.name LIKE ? OR p.description LIKE ?)';
        $params[] = '%' . $filters['search'] . '%';
        $params[] = '%' . $filters['search'] . '%';
    }
    if (isset($filters['is_featured'])) {
        $where[]  = 'p.is_featured = ?';
        $params[] = (int)$filters['is_featured'];
    }
    if (isset($filters['is_latest'])) {
        $where[]  = 'p.is_latest = ?';
        $params[] = (int)$filters['is_latest'];
    }

    $orderBy = 'p.created_at DESC';
    if (!empty($filters['sort'])) {
        switch ($filters['sort']) {
            case 'price_asc':  $orderBy = 'COALESCE(p.sale_price, p.price) ASC';  break;
            case 'price_desc': $orderBy = 'COALESCE(p.sale_price, p.price) DESC'; break;
            case 'name_asc':   $orderBy = 'p.name ASC';                           break;
            case 'popular':    $orderBy = 'p.views DESC';                         break;
        }
    }

    $whereStr = implode(' AND ', $where);

    // LIMIT and OFFSET injected directly as integers
    // This avoids MariaDB rejecting quoted string values like LIMIT '8' OFFSET '0'
    $sql = "SELECT p.*, c.name AS category_name, b.name AS brand_name,
                   COALESCE(p.sale_price, p.price) AS effective_price
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN brands b ON p.brand_id = b.id
            WHERE $whereStr
            ORDER BY $orderBy
            LIMIT $limit OFFSET $offset";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function countProducts($filters = []) {
    global $pdo;
    $where  = ['p.status = 1'];
    $params = [];

    if (!empty($filters['category_id'])) { $where[] = 'p.category_id = ?';                       $params[] = (int)$filters['category_id']; }
    if (!empty($filters['brand_id']))    { $where[] = 'p.brand_id = ?';                          $params[] = (int)$filters['brand_id']; }
    if (!empty($filters['min_price']))   { $where[] = 'COALESCE(p.sale_price, p.price) >= ?';    $params[] = (float)$filters['min_price']; }
    if (!empty($filters['max_price']))   { $where[] = 'COALESCE(p.sale_price, p.price) <= ?';    $params[] = (float)$filters['max_price']; }
    if (!empty($filters['search']))      { $where[] = '(p.name LIKE ? OR p.description LIKE ?)'; $params[] = '%'.$filters['search'].'%'; $params[] = '%'.$filters['search'].'%'; }
    if (isset($filters['is_featured']))  { $where[] = 'p.is_featured = ?';                       $params[] = (int)$filters['is_featured']; }

    $whereStr = implode(' AND ', $where);
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM products p WHERE $whereStr");
    $stmt->execute($params);
    return (int)$stmt->fetchColumn();
}

function getProductBySlug($slug) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT p.*, c.name AS category_name, b.name AS brand_name,
                                   COALESCE(p.sale_price, p.price) AS effective_price
                            FROM products p
                            LEFT JOIN categories c ON p.category_id = c.id
                            LEFT JOIN brands b ON p.brand_id = b.id
                            WHERE p.slug = ? AND p.status = 1");
    $stmt->execute([$slug]);
    return $stmt->fetch();
}

function getProductById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT p.*, c.name AS category_name, b.name AS brand_name
                            FROM products p
                            LEFT JOIN categories c ON p.category_id = c.id
                            LEFT JOIN brands b ON p.brand_id = b.id
                            WHERE p.id = ?");
    $stmt->execute([(int)$id]);
    return $stmt->fetch();
}

function getRelatedProducts($product, $limit = 4) {
    global $pdo;
    $limit = (int)$limit;
    $sql   = "SELECT p.*, COALESCE(p.sale_price, p.price) AS effective_price
              FROM products p
              WHERE p.status = 1 AND p.id != ?
              AND (p.category_id = ? OR p.brand_id = ?)
              ORDER BY RAND()
              LIMIT $limit";
    $stmt  = $pdo->prepare($sql);
    $stmt->execute([(int)$product['id'], (int)$product['category_id'], (int)$product['brand_id']]);
    return $stmt->fetchAll();
}

// ============================================================
// CART
// ============================================================

function getCartItems() {
    global $pdo;
    if (isLoggedIn()) {
        $stmt = $pdo->prepare("SELECT c.*, p.name, p.main_image, p.stock,
                                       COALESCE(p.sale_price, p.price) AS price
                                FROM cart c
                                JOIN products p ON c.product_id = p.id
                                WHERE c.user_id = ?");
        $stmt->execute([(int)$_SESSION['user_id']]);
    } else {
        $sid  = session_id();
        $stmt = $pdo->prepare("SELECT c.*, p.name, p.main_image, p.stock,
                                       COALESCE(p.sale_price, p.price) AS price
                                FROM cart c
                                JOIN products p ON c.product_id = p.id
                                WHERE c.session_id = ?");
        $stmt->execute([$sid]);
    }
    return $stmt->fetchAll();
}

function getCartCount() {
    global $pdo;
    if (isLoggedIn()) {
        $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
        $stmt->execute([(int)$_SESSION['user_id']]);
    } else {
        $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart WHERE session_id = ?");
        $stmt->execute([session_id()]);
    }
    return (int)$stmt->fetchColumn();
}

function getCartTotal() {
    $items = getCartItems();
    $total = 0;
    foreach ($items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    return $total;
}

function addToCart($product_id, $quantity = 1) {
    global $pdo;
    $product  = getProductById($product_id);
    if (!$product || $product['stock'] < 1) return false;
    $quantity = (int)$quantity;

    if (isLoggedIn()) {
        $uid  = (int)$_SESSION['user_id'];
        $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$uid, (int)$product_id]);
        $existing = $stmt->fetch();
        if ($existing) {
            $newQty = min($existing['quantity'] + $quantity, $product['stock']);
            $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?")->execute([$newQty, $existing['id']]);
        } else {
            $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?,?,?)")
                ->execute([$uid, (int)$product_id, min($quantity, $product['stock'])]);
        }
    } else {
        $sid  = session_id();
        $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE session_id = ? AND product_id = ?");
        $stmt->execute([$sid, (int)$product_id]);
        $existing = $stmt->fetch();
        if ($existing) {
            $newQty = min($existing['quantity'] + $quantity, $product['stock']);
            $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?")->execute([$newQty, $existing['id']]);
        } else {
            $pdo->prepare("INSERT INTO cart (session_id, product_id, quantity) VALUES (?,?,?)")
                ->execute([$sid, (int)$product_id, min($quantity, $product['stock'])]);
        }
    }
    return true;
}

function removeFromCart($cart_id) {
    global $pdo;
    if (isLoggedIn()) {
        $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?")->execute([(int)$cart_id, (int)$_SESSION['user_id']]);
    } else {
        $pdo->prepare("DELETE FROM cart WHERE id = ? AND session_id = ?")->execute([(int)$cart_id, session_id()]);
    }
}

function updateCartQuantity($cart_id, $quantity) {
    global $pdo;
    $quantity = (int)$quantity;
    if ($quantity < 1) { removeFromCart($cart_id); return; }
    if (isLoggedIn()) {
        $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?")
            ->execute([$quantity, (int)$cart_id, (int)$_SESSION['user_id']]);
    } else {
        $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND session_id = ?")
            ->execute([$quantity, (int)$cart_id, session_id()]);
    }
}

function clearCart() {
    global $pdo;
    if (isLoggedIn()) {
        $pdo->prepare("DELETE FROM cart WHERE user_id = ?")->execute([(int)$_SESSION['user_id']]);
    } else {
        $pdo->prepare("DELETE FROM cart WHERE session_id = ?")->execute([session_id()]);
    }
}

function mergeGuestCart($user_id) {
    global $pdo;
    $sid        = session_id();
    $guestItems = $pdo->prepare("SELECT * FROM cart WHERE session_id = ?");
    $guestItems->execute([$sid]);
    foreach ($guestItems->fetchAll() as $item) {
        $exists = $pdo->prepare("SELECT id FROM cart WHERE user_id = ? AND product_id = ?");
        $exists->execute([(int)$user_id, (int)$item['product_id']]);
        if ($exists->fetch()) {
            $pdo->prepare("UPDATE cart SET quantity = quantity + ? WHERE user_id = ? AND product_id = ?")
                ->execute([(int)$item['quantity'], (int)$user_id, (int)$item['product_id']]);
        } else {
            $pdo->prepare("UPDATE cart SET user_id = ?, session_id = NULL WHERE id = ?")
                ->execute([(int)$user_id, (int)$item['id']]);
        }
    }
    $pdo->prepare("DELETE FROM cart WHERE session_id = ?")->execute([$sid]);
}

// ============================================================
// WISHLIST
// ============================================================

function isInWishlist($product_id) {
    global $pdo;
    if (!isLoggedIn()) return false;
    $stmt = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt->execute([(int)$_SESSION['user_id'], (int)$product_id]);
    return (bool)$stmt->fetch();
}

function getWishlistCount() {
    global $pdo;
    if (!isLoggedIn()) return 0;
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
    $stmt->execute([(int)$_SESSION['user_id']]);
    return (int)$stmt->fetchColumn();
}

// ============================================================
// ORDERS
// ============================================================

function getOrderByNumber($order_number) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ?");
    $stmt->execute([$order_number]);
    return $stmt->fetch();
}

function getOrderItems($order_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT oi.*, p.main_image FROM order_items oi
                            LEFT JOIN products p ON oi.product_id = p.id
                            WHERE oi.order_id = ?");
    $stmt->execute([(int)$order_id]);
    return $stmt->fetchAll();
}

function getOrderTracking($order_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM order_tracking WHERE order_id = ? ORDER BY created_at ASC");
    $stmt->execute([(int)$order_id]);
    return $stmt->fetchAll();
}

function getOrderStatusLabel($status) {
    $labels = [
        'placed'           => 'Order Placed',
        'packed'           => 'Packed',
        'shipped'          => 'Shipped',
        'in_transit'       => 'In Transit',
        'out_for_delivery' => 'Out for Delivery',
        'delivered'        => 'Delivered',
        'cancelled'        => 'Cancelled',
    ];
    return $labels[$status] ?? ucfirst($status);
}

function getStatusSteps() {
    return ['placed', 'packed', 'shipped', 'in_transit', 'out_for_delivery', 'delivered'];
}

// ============================================================
// CATEGORIES & BRANDS
// ============================================================

function getCategories() {
    global $pdo;
    return $pdo->query("SELECT * FROM categories WHERE status = 1 ORDER BY name ASC")->fetchAll();
}

function getBrands() {
    global $pdo;
    return $pdo->query("SELECT * FROM brands WHERE status = 1 ORDER BY name ASC")->fetchAll();
}

function getBanners() {
    global $pdo;
    return $pdo->query("SELECT * FROM banners WHERE status = 1 ORDER BY sort_order ASC")->fetchAll();
}

// ============================================================
// PAGINATION
// ============================================================

function paginate($total, $per_page, $current_page, $url_pattern) {
    $total_pages = ceil($total / $per_page);
    if ($total_pages <= 1) return '';
    $html = '<div class="pagination">';
    if ($current_page > 1) {
        $html .= '<a href="' . sprintf($url_pattern, $current_page - 1) . '" class="page-btn">&#8249;</a>';
    }
    for ($i = 1; $i <= $total_pages; $i++) {
        $active = $i == $current_page ? ' active' : '';
        $html  .= '<a href="' . sprintf($url_pattern, $i) . '" class="page-btn' . $active . '">' . $i . '</a>';
    }
    if ($current_page < $total_pages) {
        $html .= '<a href="' . sprintf($url_pattern, $current_page + 1) . '" class="page-btn">&#8250;</a>';
    }
    $html .= '</div>';
    return $html;
}

// ============================================================
// IMAGE HELPERS
// ============================================================

function getProductImage($filename, $size = '') {
    if (empty($filename)) $filename = 'mobile1.jpg';
    $path = 'uploads/products/' . $filename;
    if (!file_exists(ROOT_PATH . $path)) {
        return BASE_URL . 'assets/images/placeholder.jpg';
    }
    return BASE_URL . $path;
}

function getBannerImage($filename) {
    $path = 'uploads/banners/' . $filename;
    if (!file_exists(ROOT_PATH . $path)) {
        return BASE_URL . 'assets/images/banner-placeholder.jpg';
    }
    return BASE_URL . $path;
}

function getDiscountPercent($price, $sale_price) {
    if (!$sale_price || $sale_price >= $price) return 0;
    return round((($price - $sale_price) / $price) * 100);
}

// ============================================================
// FLASH MESSAGES
// ============================================================

function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function showFlash() {
    $flash = getFlash();
    if ($flash) {
        $class = $flash['type'] === 'success' ? 'alert-success' : ($flash['type'] === 'error' ? 'alert-error' : 'alert-info');
        return '<div class="alert ' . $class . '">' . sanitize($flash['message']) . '</div>';
    }
    return '';
}
