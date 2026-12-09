<?php
require_once __DIR__ . '/../includes/bootstrap.php'; require_role(['resident']);
$pageTitle='My Profile';
$s=$pdo->prepare("SELECT * FROM residents WHERE user_id=? LIMIT 1");$s->execute([current_user()['id']]);$r=$s->fetch();
require __DIR__.'/../includes/header.php';?>
<div class="welcome"><div><h2>My resident profile</h2><p>Personal information currently recorded in the barangay system.</p></div></div>
<section class="panel"><?php if(!$r):?><div class="empty">Your resident information has not yet been linked to a barangay resident record. Please contact the barangay staff to have your profile verified and linked.</div><?php else:?><div class="form-grid"><div><small class="muted">Full name</small><p><strong><?=e(trim($r['first_name'].' '.$r['middle_name'].' '.$r['last_name']))?></strong></p></div><div><small class="muted">Birth date</small><p><strong><?=e($r['birth_date']??'Not provided')?></strong></p></div><div><small class="muted">Sex</small><p><strong><?=e($r['sex']??'Not provided')?></strong></p></div><div><small class="muted">Contact</small><p><strong><?=e($r['contact_number']??'Not provided')?></strong></p></div><div><small class="muted">Address</small><p><strong><?=e($r['address']??'Not provided')?></strong></p></div></div><?php endif;?></section>
<?php require __DIR__.'/../includes/footer.php';?>
