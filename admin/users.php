<?php
require_once __DIR__ . '/../includes/bootstrap.php'; require_role(['admin']);
$pageTitle='User Management';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$action=$_POST['action']??'';
 if($action==='create'){
  $name=trim($_POST['name']??'');$email=trim(strtolower($_POST['email']??''));$password=$_POST['password']??'';$role=$_POST['role']??'staff';
  if($name!==''&&filter_var($email,FILTER_VALIDATE_EMAIL)&&strlen($password)>=8&&in_array($role,['admin','staff','resident'],true)){
   try{$s=$pdo->prepare("INSERT INTO users(name,email,password,role,status) VALUES(?,?,?,?, 'active')");$s->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT),$role]);flash('success','User account created.');}
   catch(PDOException $e){flash('error','Could not create account. Check whether the email is already registered.');}
  }else flash('error','Complete all fields. Password must be at least 8 characters.');
 }elseif($action==='status'){
  $id=(int)($_POST['id']??0);$status=$_POST['status']??'';
  if($id!==current_user()['id']&&in_array($status,['active','disabled'],true)){$s=$pdo->prepare("UPDATE users SET status=? WHERE id=?");$s->execute([$status,$id]);flash('success','Account status updated.');}
  else flash('error','You cannot disable your own account.');
 }
 redirect('/admin/users.php');
}
$users=$pdo->query("SELECT id,name,email,role,status,created_at FROM users ORDER BY created_at DESC")->fetchAll();
require __DIR__.'/../includes/header.php';?>
<div class="welcome"><div><h2>User accounts</h2><p>Create staff accounts and manage access to DocuNest.</p></div></div>
<section class="panel"><div class="panel-head"><h3>Create user account</h3></div><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="create"><div class="form-grid"><div class="field"><label>Full name</label><input name="name" required></div><div class="field"><label>Email</label><input type="email" name="email" required></div><div class="field"><label>Temporary password</label><input type="password" name="password" minlength="8" required></div><div class="field"><label>Role</label><select name="role"><option value="staff">Staff</option><option value="admin">Admin</option><option value="resident">Resident</option></select></div></div><button class="btn">Create account</button></form></section>
<section class="panel"><div class="panel-head"><h3>Registered users (<?=count($users)?>)</h3></div><div class="table-wrap"><table><thead><tr><th>NAME</th><th>EMAIL</th><th>ROLE</th><th>STATUS</th><th>CREATED</th><th>ACTION</th></tr></thead><tbody><?php foreach($users as $u):?><tr><td><?=e($u['name'])?></td><td><?=e($u['email'])?></td><td><?=e(ucfirst($u['role']))?></td><td><span class="badge <?=$u['status']==='active'?'approved':'rejected'?>"><?=e($u['status'])?></span></td><td><?=e(date('M d, Y',strtotime($u['created_at'])))?></td><td><?php if($u['id']!==current_user()['id']):?><form method="post" class="inline-form"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?=$u['id']?>"><select name="status"><option value="active" <?=$u['status']==='active'?'selected':''?>>Active</option><option value="disabled" <?=$u['status']==='disabled'?'selected':''?>>Disabled</option></select><button class="btn secondary">Save</button></form><?php else:?><small class="muted">Current account</small><?php endif;?></td></tr><?php endforeach;?></tbody></table></div></section>
<?php require __DIR__.'/../includes/footer.php';?>
