<?php
require_once __DIR__ . '/../includes/bootstrap.php'; require_role(['admin']);
$pageTitle='Certificate Requests';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 if(current_user()['role']==='resident'){
  $type=$_POST['certificate_type']??'';$purpose=trim($_POST['purpose']??'');
  $allowedTypes=['Barangay Clearance','Certificate of Indigency','Business Permit'];
  if(in_array($type,$allowedTypes,true)&&$purpose!==''){$s=$pdo->prepare("INSERT INTO certificate_requests(user_id,certificate_type,purpose) VALUES(?,?,?)");$s->execute([current_user()['id'],$type,$purpose]);flash('success','Your certificate request was submitted.');redirect('/resident/requests.php');}
  flash('error','Please select a certificate and enter its purpose.');
 } else {
  $id=(int)($_POST['request_id']??0);$status=$_POST['status']??'';
  if(in_array($status,['Approved','Rejected','Completed'],true)){$s=$pdo->prepare("UPDATE certificate_requests SET status=?,processed_at=NOW(),processed_by=? WHERE id=? AND status <> 'Completed'");$s->execute([$status,current_user()['id'],$id]);flash('success','Request status updated.');}
  redirect('/admin/requests.php');
 }
}
$sql="SELECT cr.*,u.name,u.email FROM certificate_requests cr JOIN users u ON u.id=cr.user_id  ORDER BY cr.requested_at DESC";
$s=$pdo->prepare($sql);$s->execute([]);$rows=$s->fetchAll();
require __DIR__.'/../includes/header.php';?>
<div class="welcome"><div><h2><?=e($pageTitle)?></h2><p>Review resident applications and update their processing status.</p></div></div>

<section class="panel"><div class="panel-head"><h3>All applications</h3></div><div class="table-wrap"><table><thead><tr><th>RESIDENT</th><th>TYPE</th><th>PURPOSE</th><th>DATE</th><th>STATUS / ACTION</th></tr></thead><tbody><?php if(!$rows):?><tr><td colspan="5" class="empty">No certificate requests found.</td></tr><?php else:foreach($rows as $r):?><tr><td><?=e($r["name"])?><br><small class="muted"><?=e($r["email"])?></small></td><td><?=e($r["certificate_type"])?></td><td><?=e($r["purpose"])?></td><td><?=e(date("M d, Y",strtotime($r["requested_at"])))?></td><td><form class="inline-form" method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="request_id" value="<?=$r["id"]?>"><select name="status"><option <?= $r["status"]==="Pending"?"selected":""?>>Pending</option><option <?= $r["status"]==="Approved"?"selected":""?>>Approved</option><option <?= $r["status"]==="Rejected"?"selected":""?>>Rejected</option><option <?= $r["status"]==="Completed"?"selected":""?>>Completed</option></select><button class="btn">Update</button></form></td></tr><?php endforeach;endif;?></tbody></table></div></section>
<?php require __DIR__.'/../includes/footer.php';?>