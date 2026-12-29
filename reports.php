<?php
require_once __DIR__.'/config/auth.php';require_login();$page_title='Fee Reports';
$from=$_GET['from']??date('Y-m-01');$to=$_GET['to']??date('Y-m-d');
$st=$pdo->prepare('SELECT p.*,s.name,s.roll_no,s.course FROM payments p JOIN students s ON s.id=p.student_id WHERE p.payment_date BETWEEN ? AND ? ORDER BY p.payment_date DESC,p.id DESC');$st->execute([$from,$to]);$rows=$st->fetchAll();
$total=array_sum(array_column($rows,'amount'));
$due=$pdo->query('SELECT COALESCE(SUM(balance),0) FROM students')->fetchColumn();
require __DIR__.'/includes/header.php';
?>
<div class="toolbar"><form class="search-form"><input type="date" name="from" value="<?=e($from)?>"><input type="date" name="to" value="<?=e($to)?>"><button class="btn">Apply Filter</button></form><button class="btn secondary" onclick="window.print()">Print Report</button></div>
<div class="grid stats"><div class="stat"><div class="stat-top">Payments in Period</div><div class="stat-value"><?=count($rows)?></div></div><div class="stat"><div class="stat-top">Collected in Period</div><div class="stat-value">₹<?=number_format($total,2)?></div></div><div class="stat"><div class="stat-top">Current Outstanding</div><div class="stat-value">₹<?=number_format((float)$due,2)?></div></div><div class="stat"><div class="stat-top">Report Period</div><div class="stat-value" style="font-size:16px"><?=e(date('d M',strtotime($from)))?> – <?=e(date('d M Y',strtotime($to)))?></div></div></div>
<div class="panel"><div class="panel-head"><h2>Payment Collection Report</h2><span class="muted">From <?=e($from)?> to <?=e($to)?></span></div><div class="table-wrap"><table><thead><tr><th>DATE</th><th>RECEIPT</th><th>STUDENT</th><th>COURSE</th><th>MODE</th><th>AMOUNT</th></tr></thead><tbody>
<?php if(!$rows):?><tr><td colspan="6" class="empty">No payments in this date range.</td></tr><?php endif;?>
<?php foreach($rows as $r):?><tr><td><?=e(date('d M Y',strtotime($r['payment_date'])))?></td><td><?=e($r['receipt_no'])?></td><td><?=e($r['name'])?> <span class="muted">(<?=e($r['roll_no'])?>)</span></td><td><?=e($r['course'])?></td><td><?=e($r['payment_mode'])?></td><td><strong>₹<?=number_format($r['amount'],2)?></strong></td></tr><?php endforeach;?>
</tbody><tfoot><tr><td colspan="5" style="text-align:right"><strong>TOTAL COLLECTED</strong></td><td><strong>₹<?=number_format($total,2)?></strong></td></tr></tfoot></table></div></div>
<?php require __DIR__.'/includes/footer.php';?>
