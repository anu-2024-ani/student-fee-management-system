<?php
require_once __DIR__ . '/config/auth.php'; require_login();
$page_title='Students';
$q=trim($_GET['q']??'');
$sql='SELECT * FROM students';
$params=[];
if($q!==''){ $sql.=' WHERE name LIKE ? OR roll_no LIKE ? OR course LIKE ? OR phone LIKE ?'; $like="%$q%"; $params=[$like,$like,$like,$like]; }
$sql.=' ORDER BY id DESC';
$stmt=$pdo->prepare($sql);$stmt->execute($params);$students=$stmt->fetchAll();
require __DIR__.'/includes/header.php';
?>
<div class="toolbar"><form class="search-form"><input name="q" value="<?= e($q) ?>" placeholder="Search name, roll no., course or phone"><button class="btn">Search</button><?php if($q!==''):?><a class="btn secondary" href="students.php">Clear</a><?php endif;?></form><a class="btn" href="student_form.php">＋ Add Student</a></div>
<div class="panel"><div class="panel-head"><h2>Student Directory</h2><span class="muted"><?= count($students) ?> record(s)</span></div><div class="table-wrap"><table><thead><tr><th>ROLL NO.</th><th>STUDENT</th><th>COURSE</th><th>PHONE</th><th>TOTAL FEE</th><th>BALANCE</th><th>STATUS</th><th>ACTIONS</th></tr></thead><tbody>
<?php if(!$students):?><tr><td colspan="8" class="empty">No students found. Add your first student.</td></tr><?php endif;?>
<?php foreach($students as $s):?><tr><td><strong><?=e($s['roll_no'])?></strong></td><td><?=e($s['name'])?><br><span class="muted"><?=e($s['email'])?></span></td><td><?=e($s['course'])?></td><td><?=e($s['phone'])?></td><td>₹<?=number_format($s['total_fee'],2)?></td><td><strong>₹<?=number_format($s['balance'],2)?></strong></td><td><span class="status <?=$s['status']==='Active'?'paid':'pending'?>"><?=e($s['status'])?></span></td><td><a class="btn secondary small" href="student_form.php?id=<?=$s['id']?>">Edit</a> <a class="btn secondary small" href="student_view.php?id=<?=$s['id']?>">View</a></td></tr><?php endforeach;?>
</tbody></table></div></div>
<?php require __DIR__.'/includes/footer.php';?>
