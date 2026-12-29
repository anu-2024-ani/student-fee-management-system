<?php
require_once __DIR__.'/config/auth.php'; require_login();
$page_title='Installment Schedule';
$student_id=(int)($_GET['student_id']??0);
$sql='SELECT i.*,s.name,s.roll_no FROM installments i JOIN students s ON s.id=i.student_id';
$params=[];
if($student_id){$sql.=' WHERE i.student_id=?';$params[]=$student_id;}
$sql.=' ORDER BY i.due_date ASC,i.id DESC';
$st=$pdo->prepare($sql);$st->execute($params);$rows=$st->fetchAll();
$today=date('Y-m-d');
require __DIR__.'/includes/header.php';
?>
<div class="toolbar">
 <div class="muted">Plan fee payments by due date and track each student's installment balance.</div>
 <a class="btn" href="installment_form.php<?= $student_id?'?student_id='.$student_id:'' ?>">＋ Schedule Installment</a>
</div>
<div class="panel"><div class="panel-head"><h2>Installment Register</h2><span class="muted"><?=count($rows)?> installment(s)</span></div>
<div class="table-wrap"><table><thead><tr><th>STUDENT</th><th>INSTALLMENT</th><th>DUE DATE</th><th>AMOUNT</th><th>PAID</th><th>REMAINING</th><th>STATUS</th><th>ACTIONS</th></tr></thead><tbody>
<?php if(!$rows):?><tr><td colspan="8" class="empty">No installments scheduled yet.</td></tr><?php endif;?>
<?php foreach($rows as $r):
 $remaining=max(0,(float)$r['amount']-(float)$r['paid_amount']);
 $status=$r['status'];
 if($remaining>0 && $r['due_date']<$today)$status='Overdue';
 $cls=$status==='Paid'?'paid':($status==='Overdue'?'overdue':'pending');
?>
<tr><td><strong><?=e($r['name'])?></strong><br><span class="muted"><?=e($r['roll_no'])?></span></td>
<td><?=e($r['installment_name'])?></td><td><?=e(date('d M Y',strtotime($r['due_date'])))?></td>
<td>₹<?=number_format($r['amount'],2)?></td><td>₹<?=number_format($r['paid_amount'],2)?></td>
<td><strong>₹<?=number_format($remaining,2)?></strong></td><td><span class="status <?=$cls?>"><?=e($status)?></span></td>
<td><?php if($remaining>0):?><a class="btn small" href="pay_online.php?id=<?=$r['id']?>">Pay Online</a><?php else:?>—<?php endif;?></td></tr>
<?php endforeach;?>
</tbody></table></div></div>
<?php require __DIR__.'/includes/footer.php';?>
