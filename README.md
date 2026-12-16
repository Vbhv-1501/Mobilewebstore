# Mob-Store - Complete PHP E-Commerce Platform
## © 2026 Mob-Store

---

## QUICK SETUP GUIDE

### Step 1: Install XAMPP
Download and install XAMPP from https://www.apachefriends.org/
Start **Apache** and **MySQL** services from XAMPP Control Panel.

### Step 2: Place Project Files
Copy the entire `mob-store` folder to:
```
C:\xampp\htdocs\mob-store\
```

### Step 3: Import Database
1. Open http://localhost/phpmyadmin
2. Click **"New"** → Create database named `mob_store`
3. Select the `mob_store` database
4. Click **"Import"** tab
5. Choose file: `mob-store/mob_store.sql`
6. Click **"Go"**

### Step 4: Configure Database (if needed)
Edit `config/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'mob_store');
define('DB_USER', 'root');
define('DB_PASS', '');       // Leave empty for default XAMPP
```

### Step 5: Generate Placeholder Images (Optional)
Visit: http://localhost/mob-store/generate-placeholders.php
This creates sample product and banner images for testing.

### Step 6: Run the Store
- **Frontend:** http://localhost/mob-store/
- **Admin Panel:** http://localhost/mob-store/admin/

---

## DEFAULT LOGIN CREDENTIALS

### Admin Panel
- **URL:** http://localhost/mob-store/admin/login.php
- **Username:** admin
- **Password:** admin123

### Test User Account
- **Email:** rahul@example.com
- **Password:** admin123 (same hash used for testing)

> **Note:** The password hash in the SQL (`$2y$10$92IXUNpkjO0rOQ5byMi.Ye4...`) corresponds to the string `password` (Laravel's default test hash). For `admin123`, run this in PHP to get the correct hash:
> ```php
> echo password_hash('admin123', PASSWORD_DEFAULT);
> ```
> Then update the hash in the database via phpMyAdmin.

---

## PROJECT STRUCTURE

```
mob-store/
├── index.php              ← Homepage
├── products.php           ← Product listing with filters
├── product.php            ← Product detail page
├── cart.php               ← Shopping cart
├── checkout.php           ← Checkout page
├── order-success.php      ← Order confirmation
├── order-tracking.php     ← Track orders
├── login.php              ← User login
├── register.php           ← User registration
├── logout.php             ← Logout handler
├── dashboard.php          ← User dashboard
├── wishlist.php           ← Wishlist page
├── contact.php            ← Contact page
├── paypal.php             ← PayPal payment page
├── generate-placeholders.php ← Image generator (dev only)
│
├── config/
│   └── db.php             ← Database connection & constants
│
├── includes/
│   ├── functions.php      ← Core helper functions
│   ├── header.php         ← Site header/nav
│   ├── footer.php         ← Site footer
│   └── product-card.php   ← Product card partial
│
├── ajax/
│   ├── cart.php           ← AJAX cart operations
│   ├── wishlist.php       ← AJAX wishlist toggle
│   └── paypal-success.php ← PayPal callback handler
│
├── assets/
│   ├── css/style.css      ← Main stylesheet
│   └── js/main.js         ← Main JavaScript
│
├── uploads/
│   ├── products/          ← Product images (mobile1.jpg, etc.)
│   ├── banners/           ← Banner images (banner1.jpg, etc.)
│   └── logos/             ← Brand logos
│
├── admin/
│   ├── index.php          ← Admin dashboard
│   ├── login.php          ← Admin login
│   ├── logout.php         ← Admin logout
│   ├── orders.php         ← Order management
│   ├── products.php       ← Product management
│   ├── categories.php     ← Category management
│   ├── brands.php         ← Brand management
│   ├── banners.php        ← Banner management
│   ├── users.php          ← User management
│   ├── messages.php       ← Contact messages
│   ├── reports.php        ← Sales reports
│   ├── settings.php       ← Store settings
│   ├── assets/admin.css   ← Admin stylesheet
│   └── includes/
│       ├── header.php     ← Admin header/sidebar
│       ├── footer.php     ← Admin footer
│       └── functions.php  ← Admin helpers
│
└── mob_store.sql          ← Complete database schema
```

---

## KEY FEATURES

### Frontend
- ✅ Responsive homepage with admin-controlled banner slider
- ✅ Product listing with sidebar filters (brand, category, price)
- ✅ Sorting (price, name, popular)
- ✅ Pagination
- ✅ Product detail page with image gallery and specs tabs
- ✅ Add to Cart (AJAX) | Buy Now | Pay with PayPal buttons
- ✅ Cart with dynamic quantity updates
- ✅ Checkout with address form and 3 payment options
- ✅ Cash on Delivery | PayPal | UPI/Net Banking
- ✅ Order tracking with 6-stage visual timeline
- ✅ User registration, login, session management
- ✅ User dashboard with orders, wishlist, profile edit
- ✅ Wishlist (AJAX toggle, requires login)
- ✅ Contact form
- ✅ Out of stock badges, low stock alerts
- ✅ Related products
- ✅ Toast notifications
- ✅ INR pricing throughout

### Admin Panel
- ✅ Admin login with bcrypt password
- ✅ Dashboard with stats, recent orders, low stock alerts
- ✅ Full order management with manual status update
- ✅ 6-step tracking timeline (Placed → Packed → Shipped → In Transit → Out for Delivery → Delivered)
- ✅ Tracking notes per status update
- ✅ Product CRUD with image upload (main + multiple)
- ✅ Category & Brand CRUD
- ✅ Banner management with image upload
- ✅ User management (view, block/unblock)
- ✅ Contact message inbox
- ✅ Sales reports with date filter and print
- ✅ Store settings (site info, PayPal config, shipping)

---

## ADDING REAL PRODUCT IMAGES

1. Prepare images in JPG/PNG format (400×400px recommended for products)
2. Name them: `mobile1.jpg`, `mobile2.jpg`, etc.
3. Upload to: `uploads/products/`
4. Banner images: 1200×400px, named `banner1.jpg`, `banner2.jpg`
5. Upload banners to: `uploads/banners/`

---

## PAYPAL SETUP

1. Create a PayPal developer account at https://developer.paypal.com
2. Create a Sandbox App to get your Client ID
3. Go to Admin → Settings → PayPal Settings
4. Enter your Client ID
5. Switch to "Live" mode when ready for production

---

## TECHNOLOGY STACK

- **Backend:** Core PHP 8.x (no frameworks)
- **Database:** MySQL with PDO
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Font:** Poppins (Google Fonts)
- **Icons:** Font Awesome 6
- **Payments:** PayPal SDK
- **Security:** bcrypt hashing, PDO prepared statements, input sanitization

---

© 2026 Mob-Store. All Rights Reserved.


## Project links and security note

- **Live demo:** https://mobilewebstore.42web.io/
- **Author:** [Vaibhav Pratap Singh](https://github.com/Vbhv-1501) — Kanpur, India
- **Portfolio:** https://vbhv1501portfolio.netlify.app/

> Before using this project in production, change every default or demo credential, review the payment configuration, and keep database credentials outside version control.
