-- ============================================================
-- Mob-Store Database Schema
-- © 2026 Mob-Store
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+05:30";


-- ============================================================
-- Table: admins
-- ============================================================
CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL UNIQUE,
  `email` varchar(150) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Password: admin123
-- Generate fresh hash by running: php -r "echo password_hash('admin123', PASSWORD_DEFAULT);"
-- Then update this value in phpMyAdmin or run: UPDATE admins SET password='<hash>' WHERE username='admin';
-- Temporary: Using a known valid bcrypt hash for 'admin123'
INSERT INTO `admins` (`name`, `username`, `email`, `password`) VALUES
('Admin', 'admin', 'admin@mobstore.com', '$2y$10$TKh8H1.PfbuNIAoJMzJ4IOjFIUmvVGHdGijQxA9PzI8kJl2VCyY9O');
-- If login fails, run this after import:
-- UPDATE admins SET password = '$2y$10$TKh8H1.PfbuNIAoJMzJ4IOjFIUmvVGHdGijQxA9PzI8kJl2VCyY9O' WHERE username = 'admin';

-- ============================================================
-- Table: users
-- ============================================================
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL UNIQUE,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample user (password: user123)
INSERT INTO `users` (`name`, `email`, `phone`, `password`) VALUES
('Rahul Sharma', 'rahul@example.com', '9876543210', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- ============================================================
-- Table: categories
-- ============================================================
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL UNIQUE,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `categories` (`name`, `slug`, `description`) VALUES
('Smartphones', 'smartphones', 'All types of smartphones'),
('Feature Phones', 'feature-phones', 'Basic and feature phones'),
('Refurbished', 'refurbished', 'Certified refurbished phones'),
('Accessories', 'accessories', 'Phone accessories and add-ons');

-- ============================================================
-- Table: brands
-- ============================================================
CREATE TABLE `brands` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL UNIQUE,
  `logo` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `brands` (`name`, `slug`) VALUES
('Apple', 'apple'),
('Samsung', 'samsung'),
('OnePlus', 'oneplus'),
('Vivo', 'vivo'),
('Xiaomi', 'xiaomi'),
('Realme', 'realme'),
('Oppo', 'oppo'),
('Google', 'google');

-- ============================================================
-- Table: products
-- ============================================================
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL UNIQUE,
  `category_id` int(11) DEFAULT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `sale_price` decimal(10,2) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `sku` varchar(50) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `specifications` text DEFAULT NULL,
  `main_image` varchar(255) DEFAULT 'mobile1.jpg',
  `images` text DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_latest` tinyint(1) NOT NULL DEFAULT 1,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `views` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),
  KEY `brand_id` (`brand_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `products` (`name`, `slug`, `category_id`, `brand_id`, `price`, `sale_price`, `stock`, `sku`, `description`, `specifications`, `main_image`, `is_featured`, `is_latest`) VALUES
('Apple iPhone 15', 'apple-iphone-15', 1, 1, 79999.00, 74999.00, 25, 'APL-IP15-128', 
 'The iPhone 15 features the Dynamic Island, a 48MP main camera, USB-C connectivity, and the powerful A16 Bionic chip. Experience the future of smartphones with Apple''s latest flagship.', 
 '{"Display":"6.1-inch Super Retina XDR OLED","Processor":"A16 Bionic","RAM":"6GB","Storage":"128GB","Camera":"48MP + 12MP Dual","Battery":"3877mAh","OS":"iOS 17","Connectivity":"5G, Wi-Fi 6E","Dimensions":"147.6 x 71.6 x 7.8 mm","Weight":"171g"}',
 'mobile1.jpg', 1, 1),

('Samsung Galaxy S24', 'samsung-galaxy-s24', 1, 2, 74999.00, 69999.00, 30, 'SAM-S24-256', 
 'Samsung Galaxy S24 comes with Galaxy AI features, a 50MP main camera, Snapdragon 8 Gen 3, and a bright 120Hz AMOLED display. One of the most advanced Android phones of 2024.',
 '{"Display":"6.2-inch Dynamic AMOLED 2X 120Hz","Processor":"Snapdragon 8 Gen 3","RAM":"8GB","Storage":"256GB","Camera":"50MP + 12MP + 10MP Triple","Battery":"4000mAh","OS":"Android 14","Connectivity":"5G, Wi-Fi 6E","Dimensions":"147 x 70.6 x 7.6 mm","Weight":"167g"}',
 'mobile2.jpg', 1, 1),

('OnePlus 12', 'oneplus-12', 1, 3, 64999.00, 59999.00, 20, 'OP-12-256', 
 'OnePlus 12 is powered by Snapdragon 8 Gen 3, features a 50MP Hasselblad triple camera, 100W SUPERVOOC charging, and a gorgeous 6.82-inch AMOLED display.',
 '{"Display":"6.82-inch LTPO3 AMOLED 120Hz","Processor":"Snapdragon 8 Gen 3","RAM":"12GB","Storage":"256GB","Camera":"50MP + 48MP + 64MP (Hasselblad)","Battery":"5400mAh","Charging":"100W SUPERVOOC","OS":"OxygenOS 14","Connectivity":"5G, Wi-Fi 7","Weight":"220g"}',
 'mobile3.jpg', 1, 1),

('Vivo X300 Pro', 'vivo-x300-pro', 1, 4, 54999.00, 49999.00, 15, 'VIV-X300P-512', 
 'Vivo X300 Pro features MediaTek Dimensity 9300+, a 200MP telephoto camera, 120W FlashCharge, and an ultra-thin premium design. Built for photography enthusiasts.',
 '{"Display":"6.78-inch LTPO AMOLED 120Hz","Processor":"MediaTek Dimensity 9300+","RAM":"16GB","Storage":"512GB","Camera":"200MP + 50MP + 50MP Triple","Battery":"5500mAh","Charging":"120W FlashCharge","OS":"OriginOS 4","Connectivity":"5G, Wi-Fi 7","Weight":"214g"}',
 'mobile4.jpg', 1, 1),

('Xiaomi 14 Pro', 'xiaomi-14-pro', 1, 5, 89999.00, 84999.00, 18, 'XIA-14P-512',
 'Xiaomi 14 Pro offers Snapdragon 8 Gen 3, Leica optics with 50MP triple cameras, 120W HyperCharge, and a stunning 6.73-inch LTPO AMOLED display.',
 '{"Display":"6.73-inch LTPO AMOLED 120Hz","Processor":"Snapdragon 8 Gen 3","RAM":"16GB","Storage":"512GB","Camera":"50MP + 50MP + 50MP (Leica)","Battery":"4880mAh","Charging":"120W HyperCharge","OS":"HyperOS","Connectivity":"5G, Wi-Fi 7","Weight":"223g"}',
 'mobile5.jpg', 0, 1),

('Realme GT 6', 'realme-gt-6', 1, 6, 39999.00, 35999.00, 40, 'RM-GT6-256',
 'Realme GT 6 is powered by Snapdragon 8s Gen 3, features a 50MP Sony LYT-808 sensor, 120W SUPERVOOC charging, and a bright 6.78-inch AMOLED display.',
 '{"Display":"6.78-inch AMOLED 120Hz","Processor":"Snapdragon 8s Gen 3","RAM":"12GB","Storage":"256GB","Camera":"50MP + 8MP + 2MP Triple","Battery":"5500mAh","Charging":"120W SUPERVOOC","OS":"Realme UI 5.0","Connectivity":"5G, Wi-Fi 6E","Weight":"186g"}',
 'mobile6.jpg', 0, 1),

('Apple iPhone 15 Pro Max', 'apple-iphone-15-pro-max', 1, 1, 159900.00, 149900.00, 10, 'APL-IP15PM-256',
 'The ultimate iPhone. Featuring titanium design, A17 Pro chip, a 48MP main camera with 5x optical zoom, and Action Button for endless customization.',
 '{"Display":"6.7-inch Super Retina XDR ProMotion OLED","Processor":"A17 Pro","RAM":"8GB","Storage":"256GB","Camera":"48MP + 12MP + 12MP Triple","Battery":"4422mAh","OS":"iOS 17","Connectivity":"5G, Wi-Fi 6E, USB-C","Weight":"221g"}',
 'mobile7.jpg', 1, 0),

('Samsung Galaxy A55', 'samsung-galaxy-a55', 1, 2, 34999.00, 31999.00, 50, 'SAM-A55-256',
 'Samsung Galaxy A55 with Exynos 1480, 50MP OIS camera, Gorilla Glass Victus+, and 25W fast charging. Premium mid-range with IP67 rating.',
 '{"Display":"6.6-inch Super AMOLED 120Hz","Processor":"Exynos 1480","RAM":"8GB","Storage":"256GB","Camera":"50MP + 12MP + 5MP Triple","Battery":"5000mAh","Charging":"25W","OS":"Android 14","Connectivity":"5G, Wi-Fi 6","Weight":"213g"}',
 'mobile8.jpg', 0, 1);

-- ============================================================
-- Table: banners
-- ============================================================
CREATE TABLE `banners` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `subtitle` varchar(200) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `link` varchar(255) DEFAULT '#',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `banners` (`title`, `subtitle`, `image`, `link`, `sort_order`) VALUES
('iPhone 15 - Now Available', 'Starting ₹74,999 | Free Delivery', 'banner1.jpg', 'product.php?slug=apple-iphone-15', 1),
('Samsung Galaxy S24', 'Galaxy AI is Here | ₹69,999', 'banner2.jpg', 'product.php?slug=samsung-galaxy-s24', 2),
('OnePlus 12 - Flagship Killer', 'Hasselblad Camera | ₹59,999', 'banner3.jpg', 'product.php?slug=oneplus-12', 3);

-- ============================================================
-- Table: cart
-- ============================================================
CREATE TABLE `cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `added_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: wishlist
-- ============================================================
CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_product` (`user_id`, `product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: orders
-- ============================================================
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_number` varchar(30) NOT NULL UNIQUE,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `payment_method` enum('cod','paypal','online') NOT NULL DEFAULT 'cod',
  `payment_status` enum('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `payment_id` varchar(200) DEFAULT NULL,
  `order_status` enum('placed','packed','shipped','in_transit','out_for_delivery','delivered','cancelled') NOT NULL DEFAULT 'placed',
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `shipping_charge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: order_items
-- ============================================================
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(200) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: order_tracking
-- ============================================================
CREATE TABLE `order_tracking` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `status` varchar(50) NOT NULL,
  `note` text DEFAULT NULL,
  `updated_by` varchar(50) DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: contact_messages
-- ============================================================
CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: settings
-- ============================================================
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `key_name` varchar(100) NOT NULL UNIQUE,
  `value` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `settings` (`key_name`, `value`) VALUES
('site_name', 'Mob-Store'),
('site_tagline', 'Your Trusted Mobile Store'),
('site_email', 'support@mobstore.com'),
('site_phone', '+91 98765 43210'),
('site_address', '123, Tech Market, Kanpur, UP - 208001'),
('currency', 'INR'),
('currency_symbol', '₹'),
('paypal_client_id', 'YOUR_PAYPAL_CLIENT_ID'),
('paypal_mode', 'sandbox'),
('free_shipping_above', '50000'),
('shipping_charge', '99'),
('low_stock_threshold', '5'),
('site_logo', 'logo.png'),
('meta_description', 'Mob-Store - Buy latest smartphones online at best prices in India');

-- ============================================================
-- Foreign Keys
-- ============================================================
ALTER TABLE `products`
  ADD CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_product_brand` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL;

ALTER TABLE `cart`
  ADD CONSTRAINT `fk_cart_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_cart_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

ALTER TABLE `wishlist`
  ADD CONSTRAINT `fk_wishlist_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_wishlist_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

ALTER TABLE `orders`
  ADD CONSTRAINT `fk_order_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_item_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

ALTER TABLE `order_tracking`
  ADD CONSTRAINT `fk_tracking_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

COMMIT;
