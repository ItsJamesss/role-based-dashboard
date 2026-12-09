<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (current_user()) redirect(dashboard_path(current_user()['role']));
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim(strtolower($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && $user['status'] === 'active' && password_verify($password, $user['password'])) {
        login_user($user);
        redirect(dashboard_path($user['role']));
    }
    $error = 'Invalid credentials, or your account is not active yet.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Sign in | DocuNest</title><link rel="stylesheet" href="<?= app_url('/assets/css/app.css') ?>"></head><body class="auth-page">
<div class="auth-card"><div class="auth-brand"><span class="brand-mark">D</span> DocuNest</div><h1>Welcome back</h1><p>Sign in to your barangay records portal.</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<?php $f=take_flash(); if($f): ?><div class="alert <?= e($f['type']) ?>"><?= e($f['message']) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="field"><label>Email address</label><input type="email" name="email" required autocomplete="username"></div><div class="field"><label>Password</label><input type="password" name="password" required autocomplete="current-password"></div><button class="btn" style="width:100%">Sign in</button></form>
<div class="auth-foot">New resident? <a href="<?= app_url('/register.php') ?>">Create an account</a></div>
</div></body></html>
