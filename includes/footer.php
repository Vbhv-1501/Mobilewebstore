<?php $settings = getAllSettings(); ?>

<footer class="site-footer">
    <div class="footer-top">
        <div class="container footer-grid">
            
            <div class="footer-col">
                <div class="footer-logo">
    <?php 
    $logoFile = ROOT_PATH . 'uploads/logos/logo.png';
    $logoFileW = ROOT_PATH . 'uploads/logos/logo.webp';
    if (file_exists($logoFile) || file_exists($logoFileW)):
        $logoSrc = file_exists($logoFile) ? BASE_URL . 'uploads/logos/logo.png' : BASE_URL . 'uploads/logos/logo.webp';
    ?>
        <img src="<?= $logoSrc ?>" alt="Mob-Store" style="height:40px;width:auto;max-width:180px;object-fit:contain;display:block;margin-bottom:12px;">
    <?php else: ?>
        <span class="logo-icon"><i class="fa fa-mobile-alt"></i></span>
        <span class="logo-text">Mob<span class="logo-accent">-</span>Store</span>
    <?php endif; ?>
</div>
                <p class="footer-desc">Your trusted destination for the latest smartphones and mobile accessories. Best prices, genuine products, fast delivery across India.</p>
                <div class="social-links">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

            <div class="footer-col">
                <h4 class="footer-heading">Quick Links</h4>
                <ul class="footer-links">
                    <li><a href="<?= BASE_URL ?>">Home</a></li>
                    <li><a href="<?= BASE_URL ?>products.php">All Mobiles</a></li>
                    <li><a href="<?= BASE_URL ?>products.php?is_featured=1">Featured</a></li>
                    <li><a href="<?= BASE_URL ?>products.php?is_latest=1">New Arrivals</a></li>
                    <li><a href="<?= BASE_URL ?>order-tracking.php">Track Order</a></li>
                    <li><a href="<?= BASE_URL ?>contact.php">Contact Us</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4 class="footer-heading">Shop by Brand</h4>
                <ul class="footer-links">
                    <li><a href="<?= BASE_URL ?>products.php?brand=1">Apple</a></li>
                    <li><a href="<?= BASE_URL ?>products.php?brand=2">Samsung</a></li>
                    <li><a href="<?= BASE_URL ?>products.php?brand=3">OnePlus</a></li>
                    <li><a href="<?= BASE_URL ?>products.php?brand=4">Vivo</a></li>
                    <li><a href="<?= BASE_URL ?>products.php?brand=5">Xiaomi</a></li>
                    <li><a href="<?= BASE_URL ?>products.php?brand=6">Realme</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h4 class="footer-heading">Contact Us</h4>
                <ul class="footer-contact">
                    <li><i class="fa fa-map-marker-alt"></i> <?= htmlspecialchars($settings['site_address'] ?? '123, Tech Market, Kanpur') ?></li>
                    <li><i class="fa fa-phone"></i> <?= htmlspecialchars($settings['site_phone'] ?? '+91 98765 43210') ?></li>
                    <li><i class="fa fa-envelope"></i> <?= htmlspecialchars($settings['site_email'] ?? 'support@mobstore.com') ?></li>
                    <li><i class="fa fa-clock"></i> Mon - Sat: 9:00 AM - 7:00 PM</li>
                </ul>
                <div class="footer-badges">
                    <span class="badge-item"><i class="fa fa-shield-alt"></i> 100% Secure</span>
                    <span class="badge-item"><i class="fa fa-truck"></i> Free Shipping*</span>
                    <span class="badge-item"><i class="fa fa-undo"></i> Easy Returns</span>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <p>&copy; 2026 Mob-Store. All Rights Reserved. Made by <a href="mailto:vaibhavthakur410@gmail.com">Vaibhav</a></p>
            <div class="payment-icons">
                <span>We Accept:</span>
                <i class="fab fa-cc-paypal" title="PayPal"></i>
                <i class="fab fa-cc-visa" title="Visa"></i>
                <i class="fab fa-cc-mastercard" title="Mastercard"></i>
                <i class="fab fa-cc-amex" title="American Express"></i>
            </div>
        </div>
    </div>
</footer>

<script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>
