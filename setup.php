<?php
require_once __DIR__ . '/includes/bootstrap.php';
$count=(int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn();
$message='';
if($count===0 && $_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $name=trim($_POST['name']??'');$email=trim(strtolower($_POST['email']??''));$password=$_POST['password']??'';
 if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<10){$message='Enter a name, valid email, and password of at least 10 characters.';}
 else{
  try{$s=$pdo->prepare("INSERT INTO users(name,email,password,role,status) VALUES(?,?,?,'admin','active')");$s->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);$message='Administrator created. Delete setup.php now, then sign in.';$count=1;}
  catch(PDOException $e){$message='Could not create admin. The email may already exist.';}
 }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Initial setup | DocuNest</title><link rel="stylesheet" href="<?= app_url('/assets/css/app.css') ?>"></head><body class="auth-page"><div class="auth-card"><div class="auth-brand"><span class="brand-mark">D</span> DocuNest Setup</div><h1>Initial administrator</h1><?php if($message):?><div class="alert info"><?=e($message)?></div><?php endif;?><?php if($count===0):?><p>Create the first administrator account. This page should be deleted after setup.</p><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="field"><label>Administrator name</label><input name="name" required></div><div class="field"><label>Email</label><input name="email" type="email" required></div><div class="field"><label>Password (minimum 10 characters)</label><input name="password" type="password" minlength="10" required></div><button class="btn">Create administrator</button></form><?php else:?><p>Administrator setup is already complete.</p><a class="btn" href="<?= app_url('/login.php') ?>">Go to sign in</a><?php endif;?></div></body></html>
