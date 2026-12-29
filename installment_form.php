<?php
require_once __DIR__.'/config/auth.php'; require_login();
$page_title='Schedule Installment';$error='';
$students=$pdo->query('SELECT id,roll_no,name,total_fee,balance FROM students WHERE status="Active" ORDER BY name')->fetchAll();
$selected=(int)($_GET['student_id']??$_POST['student_id']??0);
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $sid=(int)($_POST['student_id']??0);$name=trim($_POST['installment_name']??'');
 $amount=(float)($_POST['amount']??0);$due=$_POST['due_date']??'';$notes=trim($_POST['notes']??'');
 $st=$pdo->prepare('SELECT * FROM students WHERE id=?');$st->execute([$sid]);$student=$st->fetch();
 if(!$student || $name==='' || $amount<=0 || !$due){$error='Complete all required fields with a valid amount and due date.';}
 else{
   $sum=$pdo->prepare('SELECT COALESCE(SUM(amount),0) FROM installments WHERE student_id=?');$sum->execute([$sid]);$scheduled=(float)$sum->fetchColumn();
   if($scheduled+$amount>(float)$student['total_fee']+0.001){$error='Total scheduled installments cannot exceed the student total course fee (₹'.number_format($student['total_fee'],2).'). Already scheduled: ₹'.number_format($scheduled,2).'.';}
   else{$ins=$pdo->prepare('INSERT INTO installments(student_id,installment_name,amount,due_date,notes) VALUES(?,?,?,?,?)');$ins->execute([$sid,$name,$amount,$due,$notes]);flash('Installment scheduled successfully.');header('Location: installments.php?student_id='.$sid);exit;}
 }
}
require __DIR__.'/includes/header.php';
?>
<div class="form-card"><h2>Create a fee installment</h2><p>Set a label, amount and due date. The sum of scheduled installments cannot exceed the student's total course fee.</p>
<?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?>
<form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<div class="form-grid">
<div class="field full"><label>Student *</label><select name="student_id" required><option value="">Select student</option><?php foreach($students as $s):?><option value="<?=$s['id']?>" <?=$selected===$s['id']?'selected':''?>><?=e($s['roll_no'].' — '.$s['name'].' (Course fee: ₹'.number_format($s['total_fee'],2).')')?></option><?php endforeach;?></select></div>
<div class="field"><label>Installment Name *</label><input name="installment_name" required placeholder="e.g. Semester 1 Fee" value="<?=e($_POST['installment_name']??'')?>"></div>
<div class="field"><label>Installment Amount (₹) *</label><input type="number" name="amount" min=".01" step=".01" required value="<?=e($_POST['amount']??'')?>"></div>
<div class="field"><label>Due Date *</label><input type="date" name="due_date" required value="<?=e($_POST['due_date']??'')?>"></div>
<div class="field full"><label>Notes</label><textarea name="notes" rows="3"><?=e($_POST['notes']??'')?></textarea></div>
</div><div class="form-actions"><button class="btn">Save Installment</button><a class="btn secondary" href="installments.php">Cancel</a></div></form></div>
<?php require __DIR__.'/includes/footer.php';?>
