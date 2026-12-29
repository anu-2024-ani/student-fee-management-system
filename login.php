<?php
require_once __DIR__ . '/config/auth.php';
if (is_logged_in()) { header('Location: dashboard.php'); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, name, email, password FROM admins WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        header('Location: dashboard.php'); exit;
    }
    $error = 'Invalid email or password.';
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login | FeeTrack</title><link rel="stylesheet" href="assets/style.css"></head>
<body style="min-height:100vh;display:grid;place-items:center;background:#f3f5fb">
<div class="form-card" style="width:min(420px,92%);padding:34px">
    <div class="brand" style="color:#172554;margin:0 0 24px"><span class="brand-mark">₹</span><span>FeeTrack</span></div>
    <h2 style="font:800 23px Manrope">Welcome back</h2><p>Sign in to manage student fees and payments.</p>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div style="margin-bottom:15px"><label>Email address</label><input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>" placeholder="admin@feetrack.com"></div>
        <div style="margin-bottom:20px"><label>Password</label><input type="password" name="password" required placeholder="Enter password"></div>
        <button class="btn" style="width:100%;padding:13px">Sign in</button>
    </form>
    <p style="margin:20px 0 0;font-size:11px">First time? Run <strong>setup_admin.php</strong> once to create the demo administrator.</p>
</div></body></html>
