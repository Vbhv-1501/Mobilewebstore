<?php
require_once 'includes/functions.php';
if (isLoggedIn()) { header('Location: ' . BASE_URL . 'dashboard.php'); exit; }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = sanitize($_POST['name'] ?? '');
    $email    = sanitize($_POST['email'] ?? '');
    $phone    = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (!$name)  $errors['name']  = 'Full name is required.';
    if (!$email) $errors['email'] = 'Email is required.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Enter a valid email.';
    if (!$password) $errors['password'] = 'Password is required.';
    elseif (strlen($password) < 6) $errors['password'] = 'Password must be at least 6 characters.';
    if ($password !== $confirm) $errors['confirm_password'] = 'Passwords do not match.';

    if (empty($errors)) {

        $chk = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $chk->execute([$email]);
        if ($chk->fetch()) {
            $errors['email'] = 'This email is already registered. <a href="login.php">Login instead</a>.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?,?,?,?)")
                ->execute([$name, $email, $phone, $hash]);
            $uid = $pdo->lastInsertId();
            $_SESSION['user_id']    = $uid;
            $_SESSION['user_name']  = $name;
            $_SESSION['user_email'] = $email;
            mergeGuestCart($uid);
            setFlash('success', 'Account created successfully! Welcome, ' . $name . '!');
            header('Location: ' . BASE_URL . 'dashboard.php');
            exit;
        }
    }
}
$pageTitle = 'Register';
?>
<?php include 'includes/header.php'; ?>

<div class="container">
<div class="auth-wrap" style="max-width:520px;">
    <div class="auth-card">
        <div class="auth-header">
            <div class="site-logo" style="justify-content:center;margin-bottom:8px;">
                <span class="logo-icon"><i class="fa fa-mobile-alt"></i></span>
                <span class="logo-text">Mob<span class="logo-accent">-</span>Store</span>
            </div>
            <h2>Create Your Account</h2>
        </div>
        <div class="auth-body">
            <form method="POST" action="register.php" class="validate">
                <div class="form-grid">
                    <div class="form-group full">
                        <label class="form-label">Full Name <span class="req">*</span></label>
                        <input type="text" name="name" class="form-control <?= isset($errors['name']) ? 'error' : '' ?>" 
                               required placeholder="Your full name"
                               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                        <span class="error-msg"><?= $errors['name'] ?? '' ?></span>
                    </div>
                    <div class="form-group full">
                        <label class="form-label">Email Address <span class="req">*</span></label>
                        <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'error' : '' ?>" 
                               required placeholder="you@example.com"
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                        <span class="error-msg"><?= isset($errors['email']) ? $errors['email'] : '' ?></span>
                    </div>
                    <div class="form-group full">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" name="phone" class="form-control" placeholder="10-digit mobile number"
                               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password <span class="req">*</span></label>
                        <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'error' : '' ?>" 
                               required placeholder="Min. 6 characters">
                        <span class="error-msg"><?= $errors['password'] ?? '' ?></span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirm Password <span class="req">*</span></label>
                        <input type="password" name="confirm_password" class="form-control <?= isset($errors['confirm_password']) ? 'error' : '' ?>" 
                               required placeholder="Repeat your password">
                        <span class="error-msg"><?= $errors['confirm_password'] ?? '' ?></span>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-lg btn-block" style="margin-top:8px;">
                    <i class="fa fa-user-plus"></i> Create Account
                </button>
            </form>
            <div class="auth-footer">
                Already have an account? <a href="<?= BASE_URL ?>login.php">Sign in here</a>
            </div>
        </div>
    </div>
</div>
</div>
<?php include 'includes/footer.php'; ?>
