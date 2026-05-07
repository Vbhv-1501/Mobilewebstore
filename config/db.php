<?php
// ============================================================
// Mob-Store - Database Configuration
// ============================================================

define('DB_HOST',    'sql102.infinityfree.com');
define('DB_NAME',    'if0_41849951_mob_store');
define('DB_USER',    'if0_41849951');
define('DB_PASS',    'Gxc4bW3QNV3V73d');
define('DB_CHARSET', 'utf8mb4');
define('DB_PORT',    '3306');

// Site base URL
define('BASE_URL',   'https://mobstore.great-site.net/');
define('ADMIN_URL',  BASE_URL . 'admin/');

// Paths
define('ROOT_PATH',   dirname(__DIR__) . '/');
define('UPLOAD_PATH', ROOT_PATH . 'uploads/');

// ============================================================
// PDO Database Connection
// ============================================================
function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = 'mysql:host=' . DB_HOST
                 . ';port='     . DB_PORT
                 . ';dbname='   . DB_NAME
                 . ';charset='  . DB_CHARSET;

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => true,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4",
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die('DB Error: ' . $e->getMessage());
        }
    }
    return $pdo;
}

$pdo = getDB();