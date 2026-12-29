<?php
require_once __DIR__.'/config/auth.php'; require_login();
require_once __DIR__.'/config/razorpay.php';
header('Content-Type: application/json');
if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);echo json_encode(['error'=>'Method not allowed']);exit;}
verify_csrf();
if(!razorpay_is_configured()){http_response_code(503);echo json_encode(['error'=>'Razorpay keys are not configured. Add your TEST Key ID and Key Secret in config/razorpay.php.']);exit;}
$iid=(int)($_POST['installment_id']??0);
$st=$pdo->prepare('SELECT i.*,s.name,s.roll_no FROM installments i JOIN students s ON s.id=i.student_id WHERE i.id=?');
$st->execute([$iid]);$item=$st->fetch();
if(!$item){http_response_code(404);echo json_encode(['error'=>'Installment not found.']);exit;}
$remaining=round((float)$item['amount']-(float)$item['paid_amount'],2);
if($remaining<=0){http_response_code(400);echo json_encode(['error'=>'This installment is already paid.']);exit;}
$paise=(int)round($remaining*100);
$payload=['amount'=>$paise,'currency'=>RAZORPAY_CURRENCY,'receipt'=>'inst_'.$iid.'_'.time(),'notes'=>['installment_id'=>(string)$iid,'student_roll_no'=>$item['roll_no']]];
$ch=curl_init('https://api.razorpay.com/v1/orders');
curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>json_encode($payload),CURLOPT_HTTPHEADER=>['Content-Type: application/json'],CURLOPT_USERPWD=>RAZORPAY_KEY_ID.':'.RAZORPAY_KEY_SECRET,CURLOPT_TIMEOUT=>20]);
$response=curl_exec($ch);$curl_error=curl_error($ch);$http=curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);
if($response===false || $http<200 || $http>=300){http_response_code(502);echo json_encode(['error'=>'Could not create Razorpay order. '.($curl_error?:'Check API keys and cURL extension.'),'gateway_response'=>json_decode((string)$response,true)]);exit;}
$order=json_decode($response,true);
$ins=$pdo->prepare('INSERT INTO gateway_orders(installment_id,razorpay_order_id,amount_paise,status) VALUES(?,?,?,?)');
$ins->execute([$iid,$order['id'],$paise,'Created']);
echo json_encode(['order_id'=>$order['id'],'amount'=>$paise,'currency'=>RAZORPAY_CURRENCY,'key'=>RAZORPAY_KEY_ID,'student_name'=>$item['name'],'installment_name'=>$item['installment_name']]);
