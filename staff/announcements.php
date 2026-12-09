<?php
require_once __DIR__ . '/../includes/bootstrap.php'; require_role(['staff']);
$pageTitle='Announcements';
if($_SERVER['REQUEST_METHOD']==='POST' && true){verify_csrf();$title=trim($_POST['title']??'');$body=trim($_POST['body']??'');if($title!==''&&$body!==''){$s=$pdo->prepare("INSERT INTO announcements(title,body,created_by) VALUES(?,?,?)");$s->execute([$title,$body,current_user()['id']]);flash('success','Announcement published.');redirect('/staff/announcements.php');}flash('error','Title and announcement details are required.');}
$rows=$pdo->query("SELECT a.*,u.name AS author FROM announcements a LEFT JOIN users u ON u.id=a.created_by ORDER BY a.created_at DESC")->fetchAll();
require __DIR__.'/../includes/header.php';?>
<div class="welcome"><div><h2>Barangay announcements</h2><p>Updates and public information for residents.</p></div></div>
<section class="panel"><div class="panel-head"><h3>Publish announcement</h3></div><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="field"><label>Title</label><input name="title" required maxlength="180"></div><div class="field"><label>Details</label><textarea name="body" rows="4" required></textarea></div><button class="btn">Publish</button></form></section>
<?php foreach($rows as $a):?><article class="panel"><div class="panel-head"><h3><?=e($a['title'])?></h3><small class="muted"><?=e(date('M d, Y',strtotime($a['created_at'])))?></small></div><p style="line-height:1.7;white-space:pre-wrap"><?=e($a['body'])?></p><small class="muted">Posted by <?=e($a['author']??'Barangay staff')?></small></article><?php endforeach;?>
<?php if(!$rows):?><section class="panel empty">No announcements published yet.</section><?php endif;?>
<?php require __DIR__.'/../includes/footer.php';?>