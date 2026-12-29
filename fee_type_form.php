<?php
require_once __DIR__.'/config/auth.php';require_login();$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$name=trim($_POST['fee_name']??'');$desc=trim($_POST['description']??'');$amount=(float)($_POST['default_amount']??0);
if($name===''||$amount<0){$error='Enter a fee name and a valid amount.';}else{$st=$pdo->prepare('INSERT INTO fee_types(fee_name,description,default_amount) VALUES(?,?,?)');$st->execute([$name,$desc,$amount]);flash('Fee category added.');header('Location: fee_types.php');exit;}}
$page_title='Add Fee Type';require __DIR__.'/includes/header.php';
?>
<div class="form-card"><h2>New fee category</h2><p>Examples: Tuition Fee, Examination Fee, Library Fee, Laboratory Fee.</p><?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?>
<form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="form-grid">
<div class="field"><label>Fee Name *</label><input name="fee_name" required value="<?=e($_POST['fee_name']??'')?>"></div>
<div class="field"><label>Default Amount (₹)</label><input type="number" name="default_amount" min="0" step=".01" value="<?=e($_POST['default_amount']??'0')?>"></div>
<div class="field full"><label>Description</label><textarea name="description" rows="3"><?=e($_POST['description']??'')?></textarea></div>
</div><div class="form-actions"><button class="btn">Save Fee Type</button><a class="btn secondary" href="fee_types.php">Cancel</a></div></form></div>
<?php require __DIR__.'/includes/footer.php';?>
