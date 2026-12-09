<?php
require_once __DIR__ . '/../includes/bootstrap.php'; require_role(['admin']);
$pageTitle='Admin Dashboard';
$stats=[
 ['Total Residents',scalar($pdo,"SELECT COUNT(*) FROM residents"),'♙'],
 ['Households',scalar($pdo,"SELECT COUNT(*) FROM households"),'⌂'],
 ['Pending Requests',scalar($pdo,"SELECT COUNT(*) FROM certificate_requests WHERE status='Pending'"),'▤'],
 ['Registered Users',scalar($pdo,"SELECT COUNT(*) FROM users"),'◎']
];
$recent=$pdo->query("SELECT cr.id,cr.certificate_type,cr.status,cr.requested_at,u.name FROM certificate_requests cr JOIN users u ON u.id=cr.user_id ORDER BY cr.requested_at DESC LIMIT 6")->fetchAll();
require __DIR__.'/../includes/header.php';
?>
<div class="welcome"><div><h2>Good day, <?=e(current_user()['name'])?>!</h2><p>Here is what's happening in your barangay records system.</p></div><a class="btn" href="<?= app_url('/admin/users.php') ?>">＋ Manage users</a></div>
<div class="stats"><?php foreach($stats as $s):?><div class="stat"><div class="stat-top"><?=e($s[0])?><span class="stat-icon"><?=e($s[2])?></span></div><strong><?=number_format($s[1])?></strong><small>Current records in DocuNest</small></div><?php endforeach;?></div>
<div class="columns"><section class="panel"><div class="panel-head"><h3>Recent certificate requests</h3><a href="<?= app_url('/admin/requests.php') ?>">View all →</a></div><?php if(!$recent):?><div class="empty">No certificate requests yet.</div><?php else:?><div class="table-wrap"><table><thead><tr><th>RESIDENT</th><th>CERTIFICATE</th><th>DATE</th><th>STATUS</th></tr></thead><tbody><?php foreach($recent as $r):?><tr><td><?=e($r['name'])?></td><td><?=e($r['certificate_type'])?></td><td><?=e(date('M d, Y',strtotime($r['requested_at'])))?></td><td><span class="badge <?=strtolower($r['status'])?>"><?=e($r['status'])?></span></td></tr><?php endforeach;?></tbody></table></div><?php endif;?></section>
<section class="panel"><div class="panel-head"><h3>Quick actions</h3></div><div class="quick-actions"><a href="<?= app_url('/admin/residents.php') ?>">＋ Residents</a><a href="<?= app_url('/admin/households.php') ?>">⌂ Households</a><a href="<?= app_url('/admin/requests.php') ?>">▤ Process requests</a><a href="<?= app_url('/admin/puroks.php') ?>">⌖ Manage puroks</a><a href="<?= app_url('/admin/users.php') ?>">⚙ User accounts</a><a href="<?= app_url('/admin/announcements.php') ?>">◉ Announcements</a></div></section></div>
<?php require __DIR__.'/../includes/footer.php';?>
