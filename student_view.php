<?php
require_once __DIR__.'/config/auth.php';require_login();
$id=(int)($_GET['id']??0);$st=$pdo->prepare('SELECT * FROM students WHERE id=?');$st->execute([$id]);$s=$st->fetch();
if(!$s){flash('Student not found.','error');header('Location: students.php');exit;}
$ps=$pdo->prepare('SELECT * FROM payments WHERE student_id=? ORDER BY payment_date DESC,id DESC');$ps->execute([$id]);$payments=$ps->fetchAll();
$page_title='Student Profile';require __DIR__.'/includes/header.php';
?>
<div class="toolbar"><div><a class="btn secondary" href="students.php">← Back to Students</a></div><div class="quick-actions"><a class="btn secondary" href="student_form.php?id=<?=$id?>">Edit Student</a><a class="btn secondary" href="installments.php?student_id=<?=$id?>">View Installments</a><a class="btn" href="payment_form.php?student_id=<?=$id?>">＋ Record Payment</a></div></div>
<div class="grid two-col"><div class="panel"><div class="panel-head"><h2><?=e($s['name'])?></h2><span class="status <?=$s['status']==='Active'?'paid':'pending'?>"><?=e($s['status'])?></span></div>
<table><tr><th>ROLL NUMBER</th><td><?=e($s['roll_no'])?></td></tr><tr><th>COURSE</th><td><?=e($s['course'])?></td></tr><tr><th>EMAIL</th><td><?=e($s['email'])?></td></tr><tr><th>PHONE</th><td><?=e($s['phone'])?></td></tr><tr><th>ADDRESS</th><td><?=e($s['address'])?></td></tr></table></div>
<div class="panel"><h2>Fee Summary</h2><div style="margin-top:22px"><div class="muted">Total Course Fee</div><div class="stat-value">₹<?=number_format($s['total_fee'],2)?></div><div class="muted" style="margin-top:18px">Amount Paid</div><div class="stat-value" style="color:#16865b">₹<?=number_format($s['total_fee']-$s['balance'],2)?></div><div class="muted" style="margin-top:18px">Outstanding Balance</div><div class="stat-value" style="color:#c17a16">₹<?=number_format($s['balance'],2)?></div></div></div></div>
<div class="panel" style="margin-top:20px"><div class="panel-head"><h2>Payment History</h2></div><div class="table-wrap"><table><thead><tr><th>RECEIPT NO.</th><th>DATE</th><th>MODE</th><th>REFERENCE</th><th>AMOUNT</th><th></th></tr></thead><tbody>
<?php if(!$payments):?><tr><td colspan="6" class="empty">No payments recorded.</td></tr><?php endif;?>
<?php foreach($payments as $p):?><tr><td><?=e($p['receipt_no'])?></td><td><?=e(date('d M Y',strtotime($p['payment_date'])))?></td><td><?=e($p['payment_mode'])?></td><td><?=e($p['reference_no'])?></td><td><strong>₹<?=number_format($p['amount'],2)?></strong></td><td><a class="btn secondary small" href="receipt.php?id=<?=$p['id']?>">Receipt</a></td></tr><?php endforeach;?>
</tbody></table></div></div>
<?php require __DIR__.'/includes/footer.php';?>
