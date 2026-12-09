<?php
require_once __DIR__ . '/../includes/bootstrap.php'; require_role(['admin']);
$pageTitle='Household Records';
$rows=$pdo->query("SELECT h.id,h.household_number,h.address,CONCAT(COALESCE(r.first_name,''),' ',COALESCE(r.last_name,'')) AS head,(SELECT COUNT(*) FROM household_members hm WHERE hm.household_id=h.id) AS members FROM households h LEFT JOIN residents r ON r.id=h.household_head_id ORDER BY h.household_number")->fetchAll();
require __DIR__.'/../includes/header.php';?>
<div class="welcome"><div><h2>Household records</h2><p>View household numbers, household heads, and member counts.</p></div></div>
<section class="panel"><div class="table-wrap"><table><thead><tr><th>HOUSEHOLD NO.</th><th>HOUSEHOLD HEAD</th><th>ADDRESS</th><th>MEMBERS</th></tr></thead><tbody><?php if(!$rows):?><tr><td colspan="4" class="empty">No household records found. Household creation can be connected to your resident registration workflow.</td></tr><?php else:foreach($rows as $r):?><tr><td><?=e($r['household_number'])?></td><td><?=e(trim($r['head'])?:'Not assigned')?></td><td><?=e($r['address']??'—')?></td><td><?=number_format($r['members'])?></td></tr><?php endforeach;endif;?></tbody></table></div></section>
<?php require __DIR__.'/../includes/footer.php';?>