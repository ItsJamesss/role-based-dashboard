<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (current_user()) redirect(dashboard_path(current_user()['role']));
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim(strtolower($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    if ($name === '' || !filter_var($email,FILTER_VALIDATE_EMAIL)) $error='Enter a valid name and email address.';
    elseif (strlen($password) < 8) $error='Password must be at least 8 characters.';
    elseif ($password !== $confirm) $error='Passwords do not match.';
    else {
        try {
            $stmt=$pdo->prepare("INSERT INTO users (name,email,password,role,status) VALUES (?,?,?,'resident','active')");
            $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
            login_user(['id'=>$pdo->lastInsertId(),'name'=>$name,'email'=>$email,'role'=>'resident']);
            redirect('/resident/dashboard.php');
        } catch(PDOException $e) {
            $error = $e->getCode()==='23000' ? 'That email address is already registered.' : 'Unable to create account. Please try again.';
        }
    }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Resident Registration | DocuNest</title><link rel="stylesheet" href="<?= app_url('/assets/css/app.css') ?>"></head><body class="auth-page"><div class="auth-card"><div class="auth-brand"><span class="brand-mark">D</span> DocuNest</div><h1>Create resident account</h1><p>Register to access your barangay services.</p><?php if($error): ?><div class="alert error"><?=e($error)?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="field"><label>Full name</label><input name="name" required maxlength="150" value="<?=e($_POST['name']??'')?>"></div><div class="field"><label>Email address</label><input type="email" name="email" required value="<?=e($_POST['email']??'')?>"></div><div class="field"><label>Password (minimum 8 characters)</label><input type="password" name="password" required minlength="8"></div><div class="field"><label>Confirm password</label><input type="password" name="confirm_password" required minlength="8"></div><button class="btn" style="width:100%">Create account</button></form><div class="auth-foot">Already registered? <a href="<?= app_url('/login.php') ?>">Sign in</a></div></div></body></html>
