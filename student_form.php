<?php
require_once __DIR__.'/config/auth.php'; require_login();
$id=(int)($_GET['id']??0);$student=['roll_no'=>'','name'=>'','email'=>'','phone'=>'','course'=>'','total_fee'=>'','status'=>'Active','address'=>''];
if($id){$st=$pdo->prepare('SELECT * FROM students WHERE id=?');$st->execute([$id]);$student=$st->fetch();if(!$student){flash('Student not found.','error');header('Location: students.php');exit;}}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();$student=array_merge($student,$_POST);
 $roll=trim($_POST['roll_no']??'');$name=trim($_POST['name']??'');$email=trim($_POST['email']??'');$phone=trim($_POST['phone']??'');$course=trim($_POST['course']??'');$fee=(float)($_POST['total_fee']??0);$status=$_POST['status']??'Active';$address=trim($_POST['address']??'');
 if($roll===''||$name===''||$course===''||$fee<0){$error='Please enter roll number, student name, course and a valid fee.';}
 else{
  $check=$pdo->prepare('SELECT id FROM students WHERE roll_no=? AND id<>?');$check->execute([$roll,$id]);
  if($check->fetch()){$error='This roll number already exists.';}
  else{
   if($id){$paid=(float)$pdo->query('SELECT COALESCE(SUM(amount),0) FROM payments WHERE student_id='.(int)$id)->fetchColumn();$balance=max(0,$fee-$paid);
    $st=$pdo->prepare('UPDATE students SET roll_no=?,name=?,email=?,phone=?,course=?,total_fee=?,balance=?,status=?,address=? WHERE id=?');$st->execute([$roll,$name,$email,$phone,$course,$fee,$balance,$status,$address,$id]);}
   else{$st=$pdo->prepare('INSERT INTO students(roll_no,name,email,phone,course,total_fee,balance,status,address) VALUES(?,?,?,?,?,?,?,?,?)');$st->execute([$roll,$name,$email,$phone,$course,$fee,$fee,$status,$address]);}
   flash($id?'Student details updated.':'Student added successfully.');header('Location: students.php');exit;
  }
 }
}
$page_title=$id?'Edit Student':'Add Student';require __DIR__.'/includes/header.php';
?>
<div class="form-card"><h2><?=$id?'Update student details':'Enter student details'?></h2><p>Fields marked with * are required. The initial balance is set to the total course fee.</p>
<?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?>
<form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>">
<div class="form-grid">
<div class="field"><label>Roll Number *</label><input name="roll_no" required value="<?=e($student['roll_no'])?>"></div>
<div class="field"><label>Student Name *</label><input name="name" required value="<?=e($student['name'])?>"></div>
<div class="field"><label>Email</label><input type="email" name="email" value="<?=e($student['email'])?>"></div>
<div class="field"><label>Phone</label><input name="phone" value="<?=e($student['phone'])?>"></div>
<div class="field"><label>Course / Programme *</label><input name="course" required placeholder="e.g. BCA" value="<?=e($student['course'])?>"></div>
<div class="field"><label>Total Course Fee (₹) *</label><input type="number" min="0" step="0.01" name="total_fee" required value="<?=e($student['total_fee'])?>"></div>
<div class="field"><label>Status</label><select name="status"><option <?=$student['status']==='Active'?'selected':''?>>Active</option><option <?=$student['status']==='Inactive'?'selected':''?>>Inactive</option></select></div>
<div class="field full"><label>Address</label><textarea name="address" rows="3"><?=e($student['address'])?></textarea></div>
</div><div class="form-actions"><button class="btn">Save Student</button><a class="btn secondary" href="students.php">Cancel</a></div></form></div>
<?php require __DIR__.'/includes/footer.php';?>
