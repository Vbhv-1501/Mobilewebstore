<?php
require_once 'includes/functions.php';
$pageTitle = 'Contact Us';
$settings  = getAllSettings();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize($_POST['name'] ?? '');
    $email   = sanitize($_POST['email'] ?? '');
    $phone   = sanitize($_POST['phone'] ?? '');
    $subject = sanitize($_POST['subject'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    if ($name && $email && $message) {
        $pdo->prepare("INSERT INTO contact_messages (name,email,phone,subject,message) VALUES (?,?,?,?,?)")
            ->execute([$name, $email, $phone, $subject, $message]);
        $msg = 'success';
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="page-hero">
    <div class="container"><h1>Contact Us</h1><p>We're here to help you</p></div>
</div>

<div class="container">
<div class="contact-grid">
    
    <div>
        <div class="contact-info-card">
            <h2 style="font-size:1.1rem;font-weight:700;margin-bottom:24px;">Get In Touch</h2>
            <div class="contact-info-item">
                <div class="contact-info-icon"><i class="fa fa-map-marker-alt"></i></div>
                <div class="contact-info-text"><h4>Store Address</h4><p><?= htmlspecialchars($settings['site_address'] ?? '') ?></p></div>
            </div>
            <div class="contact-info-item">
                <div class="contact-info-icon"><i class="fa fa-phone"></i></div>
                <div class="contact-info-text"><h4>Phone</h4><p><?= htmlspecialchars($settings['site_phone'] ?? '') ?></p></div>
            </div>
            <div class="contact-info-item">
                <div class="contact-info-icon"><i class="fa fa-envelope"></i></div>
                <div class="contact-info-text"><h4>Email</h4><p><?= htmlspecialchars($settings['site_email'] ?? '') ?></p></div>
            </div>
            <div class="contact-info-item">
                <div class="contact-info-icon"><i class="fa fa-clock"></i></div>
                <div class="contact-info-text"><h4>Business Hours</h4><p>Mon – Sat: 9:00 AM – 7:00 PM</p></div>
            </div>
        </div>
    </div>

    <div>
        <div class="dash-card">
            <div class="dash-card-title">Send Us a Message</div>
            <?php if ($msg === 'success'): ?>
            <div style="background:#dcfce7;color:#166534;padding:14px 16px;border-radius:6px;margin-bottom:16px;">
                <i class="fa fa-check-circle"></i> Your message has been sent. We'll get back to you within 24 hours!
            </div>
            <?php endif; ?>
            <form method="POST" action="contact.php" class="validate">
                <div class="form-grid">
                    <div class="form-group"><label class="form-label">Name <span class="req">*</span></label><input type="text" name="name" class="form-control" required placeholder="Your name"><span class="error-msg"></span></div>
                    <div class="form-group"><label class="form-label">Email <span class="req">*</span></label><input type="email" name="email" class="form-control" required placeholder="you@example.com"><span class="error-msg"></span></div>
                    <div class="form-group"><label class="form-label">Phone</label><input type="tel" name="phone" class="form-control" placeholder="10-digit number"></div>
                    <div class="form-group"><label class="form-label">Subject</label><input type="text" name="subject" class="form-control" placeholder="How can we help?"></div>
                    <div class="form-group full"><label class="form-label">Message <span class="req">*</span></label><textarea name="message" class="form-control" rows="5" required placeholder="Write your message here..."></textarea><span class="error-msg"></span></div>
                </div>
                <button type="submit" class="btn btn-primary" style="margin-top:8px;"><i class="fa fa-paper-plane"></i> Send Message</button>
            </form>
        </div>
    </div>
</div>
</div>

<?php include 'includes/footer.php'; ?>
