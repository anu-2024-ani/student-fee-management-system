<?php
require_once __DIR__.'/config/auth.php'; require_login();
require_once __DIR__.'/config/razorpay.php';
header('Content-Type: application/json');
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);echo json_encode(['error'=>'Method not allowed']);exit;}
verify_csrf();
$order_id=trim($_POST['razorpay_order_id']??'');
$payment_id=trim($_POST['razorpay_payment_id']??'');
$signature=trim($_POST['razorpay_signature']??'');
if(!$order_id||!$payment_id||!$signature){http_response_code(400);echo json_encode(['error'=>'Missing payment verification fields.']);exit;}
$expected=hash_hmac('sha256',$order_id.'|'.$payment_id,RAZORPAY_KEY_SECRET);
if(!hash_equals($expected,$signature)){http_response_code(400);echo json_encode(['error'=>'Payment signature verification failed.']);exit;}
try{
 $pdo->beginTransaction();
 $q=$pdo->prepare('SELECT go.*,i.student_id,i.amount AS installment_amount,i.paid_amount FROM gateway_orders go JOIN installments i ON i.id=go.installment_id WHERE go.razorpay_order_id=? FOR UPDATE');
 $q->execute([$order_id]);$order=$q->fetch();
 if(!$order){throw new Exception('Order not found in this system.');}
 $dupe=$pdo->prepare('SELECT id FROM payments WHERE gateway_payment_id=?');$dupe->execute([$payment_id]);
 if($dupe->fetch()){$pdo->commit();echo json_encode(['success'=>true,'message'=>'Payment was already recorded.']);exit;}
 $amount=round(((int)$order['amount_paise'])/100,2);
 $remaining=round((float)$order['installment_amount']-(float)$order['paid_amount'],2);
 if($amount<=0 || $amount>$remaining+0.001){throw new Exception('Payment amount does not match the remaining installment amount.');}
 $receipt='FEE-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(3)));
 $ins=$pdo->prepare("INSERT INTO payments(student_id,installment_id,receipt_no,amount,payment_date,payment_mode,reference_no,gateway_payment_id,notes,received_by) VALUES(?,?,?,?,CURDATE(),'Razorpay',?,?,?,?)");
 $ins->execute([$order['student_id'],$order['installment_id'],$receipt,$amount,$payment_id,$payment_id,'Online payment via Razorpay',$_SESSION['admin_id']]);
 $upd=$pdo->prepare("UPDATE installments SET paid_amount=paid_amount+?, status=CASE WHEN paid_amount+? >= amount THEN 'Paid' ELSE 'Partially Paid' END WHERE id=?");
 $upd->execute([$amount,$amount,$order['installment_id']]);
 $bal=$pdo->prepare('UPDATE students SET balance=GREATEST(0,balance-?) WHERE id=?');$bal->execute([$amount,$order['student_id']]);
 $go=$pdo->prepare("UPDATE gateway_orders SET status='Paid' WHERE id=?");$go->execute([$order['id']]);
 $payment_db_id=(int)$pdo->lastInsertId();
 $pdo->commit();
 echo json_encode(['success'=>true,'receipt_id'=>$payment_db_id,'message'=>'Payment verified and recorded.']);
}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();http_response_code(400);echo json_encode(['error'=>$e->getMessage()]);}
