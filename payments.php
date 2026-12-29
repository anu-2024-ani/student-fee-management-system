<?php
require_once __DIR__.'/config/auth.php';require_login();$page_title='Fee Payments';$q=trim($_GET['q']??'');
$sql='SELECT p.*,s.name,s.roll_no FROM payments p JOIN students s ON s.id=p.student_id';$params=[];
if($q!==''){$sql.=' WHERE p.receipt_no LIKE ? OR s.name LIKE ? OR s.roll_no LIKE ?';$like="%$q%";$params=[$like,$like,$like];}
$sql.=' ORDER BY p.payment_date DESC,p.id DESC';$st=$pdo->prepare($sql);$st->execute($params);$payments=$st->fetchAll();
require __DIR__.'/includes/header.php';
?>
<div class="toolbar"><form class="search-form"><input name="q" value="<?=e($q)?>" placeholder="Search receipt, student or roll no."><button class="btn">Search</button><?php if($q!==''):?><a class="btn secondary" href="payments.php">Clear</a><?php endif;?></form><a class="btn" href="payment_form.php">＋ Record Payment</a></div>
<div class="panel"><div class="panel-head"><h2>Payment Register</h2><span class="muted"><?=count($payments)?> payment(s)</span></div><div class="table-wrap"><table><thead><tr><th>RECEIPT NO.</th><th>STUDENT</th><th>DATE</th><th>PAYMENT MODE</th><th>AMOUNT</th><th>REFERENCE</th><th>RECEIPT</th></tr></thead><tbody>
<?php if(!$payments):?><tr><td colspan="7" class="empty">No payments found.</td></tr><?php endif;?>
<?php foreach($payments as $p):?><tr><td><strong><?=e($p['receipt_no'])?></strong></td><td><?=e($p['name'])?><br><span class="muted"><?=e($p['roll_no'])?></span></td><td><?=e(date('d M Y',strtotime($p['payment_date'])))?></td><td><?=e($p['payment_mode'])?></td><td><strong>₹<?=number_format($p['amount'],2)?></strong></td><td><?=e($p['reference_no'])?></td><td><a class="btn secondary small" href="receipt.php?id=<?=$p['id']?>">View / Print</a></td></tr><?php endforeach;?>
</tbody></table></div></div>
<?php require __DIR__.'/includes/footer.php';?>
