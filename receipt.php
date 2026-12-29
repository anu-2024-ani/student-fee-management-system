<?php
require_once __DIR__.'/config/auth.php';require_login();$id=(int)($_GET['id']??0);
$st=$pdo->prepare('SELECT p.*,s.name,s.roll_no,s.course,s.email,s.phone FROM payments p JOIN students s ON s.id=p.student_id WHERE p.id=?');$st->execute([$id]);$p=$st->fetch();
if(!$p){flash('Receipt not found.','error');header('Location: payments.php');exit;}
$page_title='Payment Receipt';require __DIR__.'/includes/header.php';
?>
<div class="toolbar no-print"><a class="btn secondary" href="payments.php">← Back to Payments</a><button class="btn" onclick="window.print()">Print Receipt</button></div>
<div class="receipt"><div class="receipt-head"><div><h2>FeeTrack</h2><div class="muted">Student Fee Payment Receipt</div></div><div style="text-align:right"><strong><?=e($p['receipt_no'])?></strong><div class="muted"><?=e(date('d M Y',strtotime($p['payment_date'])))?></div></div></div>
<div class="muted" style="font-size:11px;margin-bottom:7px">RECEIVED WITH THANKS FROM</div><h2 style="font-size:19px;margin-bottom:5px"><?=e($p['name'])?></h2><div class="muted"><?=e($p['roll_no'])?> · <?=e($p['course'])?></div>
<hr style="border:0;border-top:1px solid var(--line);margin:24px 0">
<div class="grid" style="grid-template-columns:1fr 1fr;gap:20px"><div><div class="muted">Payment Mode</div><strong><?=e($p['payment_mode'])?></strong></div><div><div class="muted">Transaction Reference</div><strong><?=e($p['reference_no']?:'—')?></strong></div></div>
<div style="background:#f5f8fc;padding:20px;border-radius:10px;margin-top:25px"><div class="muted">AMOUNT RECEIVED</div><div class="amount">₹<?=number_format($p['amount'],2)?></div></div>
<?php if($p['notes']):?><p><strong>Notes:</strong> <?=e($p['notes'])?></p><?php endif;?>
<div style="display:flex;justify-content:space-between;align-items:end;margin-top:55px"><div class="muted" style="font-size:11px">This is a computer-generated receipt.</div><div style="text-align:center;border-top:1px solid #aeb7c6;padding-top:7px;width:150px;font-size:11px">Authorized Signature</div></div>
</div>
<?php require __DIR__.'/includes/footer.php';?>
