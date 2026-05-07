<?php
require_once __DIR__ . '/includes/functions.php';
if (isAdmin()) { header('Location: ' . ADMIN_URL . 'index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($username && $password) {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_name'] = $admin['name'];
            header('Location: ' . ADMIN_URL . 'index.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    } else {
        $error = 'Please enter all fields.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin Login - Mob-Store</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Poppins',sans-serif;background:#111;min-height:100vh;display:grid;place-items:center;}
.login-card{background:#fff;border-radius:12px;overflow:hidden;width:100%;max-width:400px;margin:20px;}
.card-top{background:#1e2432;padding:32px 28px;text-align:center;}
.logo{display:flex;align-items:center;justify-content:center;gap:10px;margin-bottom:8px;}
.logo-icon{background:#e85d04;width:36px;height:36px;border-radius:6px;display:grid;place-items:center;color:white;font-size:1rem;}
.logo-text{font-size:1.3rem;font-weight:800;color:white;}
.logo-text span{color:#e85d04;}
.card-top p{font-size:0.82rem;color:#666;}
.card-body{padding:28px;}
.form-group{margin-bottom:16px;}
label{display:block;font-size:0.82rem;font-weight:600;color:#333;margin-bottom:5px;}
input{width:100%;border:1px solid #e0e0e0;border-radius:6px;padding:10px 14px;font-size:0.88rem;font-family:'Poppins',sans-serif;outline:none;transition:border-color .2s;}
input:focus{border-color:#e85d04;}
.error{background:#fee2e2;color:#991b1b;padding:10px 14px;border-radius:6px;font-size:0.83rem;margin-bottom:16px;}
.btn{width:100%;background:#e85d04;color:white;border:none;border-radius:6px;padding:12px;font-size:0.9rem;font-weight:700;cursor:pointer;font-family:'Poppins',sans-serif;transition:background .2s;}
.btn:hover{background:#c44b00;}
</style>
</head>
<body>
<div class="login-card">
    <div class="card-top">
        <div class="logo">
            <div class="logo-icon"><i class="fa fa-mobile-alt"></i></div>
            <div class="logo-text">Mob<span>-</span>Store</div>
        </div>
        <p>Admin Panel — Restricted Access</p>
    </div>
    <div class="card-body">
        <?php if ($error): ?><div class="error"><i class="fa fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST" action="login.php">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required placeholder="admin" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Your password">
            </div>
            <button type="submit" class="btn"><i class="fa fa-sign-in-alt"></i> Sign In to Admin</button>
        </form>
    </div>
</div>
</body>
</html>
