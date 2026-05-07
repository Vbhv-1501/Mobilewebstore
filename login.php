<?php
require_once 'includes/functions.php';
if (isLoggedIn()) { header('Location: ' . BASE_URL . 'dashboard.php'); exit; }

$errors = [];
$msg    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $redirect = sanitize($_POST['redirect'] ?? '');

    if (!$email || !$password) {
        $errors[] = 'Please enter your email and password.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND status = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email']= $user['email'];
            mergeGuestCart($user['id']);
            setFlash('success', 'Welcome back, ' . $user['name'] . '!');
            header('Location: ' . ($redirect ?: BASE_URL . 'dashboard.php'));
            exit;
        } else {
            $errors[] = 'Invalid email or password.';
        }
    }
}
$pageTitle = 'Login';
$redirect  = sanitize($_GET['redirect'] ?? '');
?>
<?php include 'includes/header.php'; ?>

<div class="container">
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-header">
            <div class="site-logo" style="justify-content:center;margin-bottom:8px;">
                <span class="logo-icon"><i class="fa fa-mobile-alt"></i></span>
                <span class="logo-text">Mob<span class="logo-accent">-</span>Store</span>
            </div>
            <h2>Sign In to Your Account</h2>
        </div>
        <div class="auth-body">
            <?php foreach ($errors as $e): ?>
            <div class="alert alert-error" style="padding:10px 14px;border-radius:6px;margin-bottom:16px;font-size:0.85rem;background:#fee2e2;color:#991b1b;border:1px solid #fecaca;"><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>

            <form method="POST" action="login.php" class="validate">
                <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">
                <div class="form-group" style="margin-bottom:16px;">
                    <label class="form-label">Email Address <span class="req">*</span></label>
                    <input type="email" name="email" class="form-control" required 
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="you@example.com">
                    <span class="error-msg"></span>
                </div>
                <div class="form-group" style="margin-bottom:20px;">
                    <label class="form-label">Password <span class="req">*</span></label>
                    <div style="position:relative;">
                        <input type="password" name="password" class="form-control" required id="pwField" placeholder="Your password">
                        <button type="button" onclick="togglePw()" 
                                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--mid);cursor:pointer;font-size:0.9rem;">
                            <i class="fa fa-eye" id="pwEyeIcon"></i>
                        </button>
                    </div>
                    <span class="error-msg"></span>
                </div>
                <button type="submit" class="btn btn-primary btn-lg btn-block">
                    <i class="fa fa-sign-in-alt"></i> Login
                </button>
            </form>

            <div class="auth-footer">
                Don't have an account? <a href="<?= BASE_URL ?>register.php">Register here</a>
            </div>
        </div>
    </div>
</div>
</div>

<script>
function togglePw() {
    const f = document.getElementById('pwField');
    const i = document.getElementById('pwEyeIcon');
    if (f.type === 'password') { f.type = 'text'; i.className = 'fa fa-eye-slash'; }
    else { f.type = 'password'; i.className = 'fa fa-eye'; }
}
</script>
<?php include 'includes/footer.php'; ?>
