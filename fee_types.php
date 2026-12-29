<?php
require_once __DIR__.'/config/auth.php';require_login();$page_title='Fee Structure';
$types=$pdo->query('SELECT * FROM fee_types ORDER BY id DESC')->fetchAll();
require __DIR__.'/includes/header.php';
?>
<div class="toolbar"><div class="muted">Manage fee categories used by the institution.</div><a class="btn" href="fee_type_form.php">＋ Add Fee Type</a></div>
<div class="panel"><div class="panel-head"><h2>Fee Categories</h2><span class="muted"><?=count($types)?> category(s)</span></div><div class="table-wrap"><table><thead><tr><th>FEE NAME</th><th>DESCRIPTION</th><th>DEFAULT AMOUNT</th><th>CREATED</th></tr></thead><tbody>
<?php if(!$types):?><tr><td colspan="4" class="empty">No fee categories added yet.</td></tr><?php endif;?>
<?php foreach($types as $t):?><tr><td><strong><?=e($t['fee_name'])?></strong></td><td><?=e($t['description'])?></td><td>₹<?=number_format($t['default_amount'],2)?></td><td><?=e(date('d M Y',strtotime($t['created_at'])))?></td></tr><?php endforeach;?>
</tbody></table></div></div>
<?php require __DIR__.'/includes/footer.php';?>
