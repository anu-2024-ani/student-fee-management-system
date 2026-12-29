<?php
require_once __DIR__.'/config/auth.php';require_login();$page_title='Record Fee Payment';$error='';
$students=$pdo->query('SELECT id,roll_no,name,balance FROM students WHERE status="Active" ORDER BY name')->fetchAll();
$selected=(int)($_GET['student_id']??$_POST['student_id']??0);
$installments=[];
if($selected){$x=$pdo->prepare("SELECT id,installment_name,amount,paid_amount,due_date FROM installments WHERE student_id=? AND paid_amount<amount ORDER BY due_date");$x->execute([$selected]);$installments=$x->fetchAll();}
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$sid=(int)($_POST['student_id']??0);$iid=(int)($_POST['installment_id']??0);$amount=(float)($_POST['amount']??0);$date=$_POST['payment_date']??date('Y-m-d');$mode=$_POST['payment_mode']??'Cash';$ref=trim($_POST['reference_no']??'');$notes=trim($_POST['notes']??'');
 try{$pdo->beginTransaction();$st=$pdo->prepare('SELECT * FROM students WHERE id=? FOR UPDATE');$st->execute([$sid]);$student=$st->fetch();
 if(!$student)throw new Exception('Please select a valid student.');
 if($amount<=0)throw new Exception('Payment amount must be greater than zero.');
 if($amount>(float)$student['balance'])throw new Exception("Payment cannot exceed the student outstanding balance.");
 if($iid){$is=$pdo->prepare('SELECT * FROM installments WHERE id=? AND student_id=? FOR UPDATE');$is->execute([$iid,$sid]);$inst=$is->fetch();if(!$inst)throw new Exception('Selected installment is invalid.');$remaining=(float)$inst['amount']-(float)$inst['paid_amount'];if($amount>$remaining+0.001)throw new Exception('Payment cannot exceed the selected installment remaining amount.');}
 $receipt='FEE-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(3)));
 $ins=$pdo->prepare('INSERT INTO payments(student_id,installment_id,receipt_no,amount,payment_date,payment_mode,reference_no,notes,received_by) VALUES(?,?,?,?,?,?,?,?,?)');
 $ins->execute([$sid,$iid?:null,$receipt,$amount,$date,$mode,$ref,$notes,$_SESSION['admin_id']]);
 $up=$pdo->prepare('UPDATE students SET balance=balance-? WHERE id=?');$up->execute([$amount,$sid]);
 if($iid){$upd=$pdo->prepare("UPDATE installments SET paid_amount=paid_amount+?,status=CASE WHEN paid_amount+? >= amount THEN 'Paid' ELSE 'Partially Paid' END WHERE id=?");$upd->execute([$amount,$amount,$iid]);}
 $payment_id=(int)$pdo->lastInsertId();$pdo->commit();header('Location: receipt.php?id='.$payment_id);exit;
 }catch(Throwable $ex){if($pdo->inTransaction())$pdo->rollBack();$error=$ex->getMessage();}
}
require __DIR__.'/includes/header.php';
?>
<div class="form-card"><h2>Enter payment information</h2><p>Record a cash, UPI, bank, card or cheque payment. You can optionally link it to a scheduled installment.</p><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?>
<form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<div class="form-grid"><div class="field full"><label>Select Student *</label><select name="student_id" id="studentSelect" required><option value="">Choose student</option><?php foreach($students as $s):?><option value="<?=$s['id']?>" <?=$selected===$s['id']?'selected':''?>><?=e($s['roll_no'].' — '.$s['name'].' (Due: ₹'.number_format($s['balance'],2).')')?></option><?php endforeach;?></select></div>
<div class="field full"><label>Apply to installment (optional)</label><select name="installment_id" id="installmentSelect"><option value="0">General payment (not linked to an installment)</option><?php foreach($installments as $it):?><option value="<?=$it['id']?>" <?=((int)($_POST['installment_id']??0)===$it['id'])?'selected':''?>><?=e($it['installment_name'].' — Remaining ₹'.number_format($it['amount']-$it['paid_amount'],2))?></option><?php endforeach;?></select><span class="muted">Choose a student first, then reload this page with that student selected to see their installments.</span></div>
<div class="field"><label>Amount (₹) *</label><input type="number" name="amount" min=".01" step=".01" required value="<?=e($_POST['amount']??'')?>"></div>
<div class="field"><label>Payment Date *</label><input type="date" name="payment_date" required value="<?=e($_POST['payment_date']??date('Y-m-d'))?>"></div>
<div class="field"><label>Payment Mode *</label><select name="payment_mode"><?php foreach(['Cash','UPI','Bank Transfer','Card','Cheque'] as $m):?><option <?=$m===($_POST['payment_mode']??'Cash')?'selected':''?>><?=$m?></option><?php endforeach;?></select></div>
<div class="field"><label>Transaction / Reference No.</label><input name="reference_no" value="<?=e($_POST['reference_no']??'')?>" placeholder="Optional"></div>
<div class="field full"><label>Notes</label><textarea name="notes" rows="3"><?=e($_POST['notes']??'')?></textarea></div></div>
<div class="form-actions"><button class="btn">Save Payment & Generate Receipt</button><a class="btn secondary" href="payments.php">Cancel</a></div></form></div>
<script>
document.getElementById('studentSelect').addEventListener('change',function(){if(this.value){window.location='payment_form.php?student_id='+this.value;}});
</script>
<?php require __DIR__.'/includes/footer.php';?>
