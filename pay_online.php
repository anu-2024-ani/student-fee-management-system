<?php
require_once __DIR__.'/config/auth.php'; require_login();
require_once __DIR__.'/config/razorpay.php';
$id=(int)($_GET['id']??0);
$st=$pdo->prepare('SELECT i.*,s.name,s.roll_no,s.email,s.phone FROM installments i JOIN students s ON s.id=i.student_id WHERE i.id=?');
$st->execute([$id]);$i=$st->fetch();
if(!$i){flash('Installment not found.','error');header('Location: installments.php');exit;}
$remaining=max(0,(float)$i['amount']-(float)$i['paid_amount']);
$page_title='Online Fee Payment';require __DIR__.'/includes/header.php';
?>
<div class="form-card"><h2>Pay installment online</h2><p>Razorpay Checkout opens a secure payment window. Use TEST mode credentials until you are ready for live payments.</p>
<?php if(!razorpay_is_configured()):?><div class="alert error">Razorpay is not configured yet. Add your test Key ID and Key Secret in <code>config/razorpay.php</code>.</div><?php endif;?>
<div class="panel" style="padding:17px;margin-bottom:18px;box-shadow:none">
<div class="muted">Student</div><strong><?=e($i['name'])?> (<?=e($i['roll_no'])?>)</strong>
<div class="muted" style="margin-top:13px">Installment</div><strong><?=e($i['installment_name'])?></strong>
<div class="grid" style="grid-template-columns:1fr 1fr;gap:12px;margin-top:16px">
<div><div class="muted">Scheduled amount</div><strong>₹<?=number_format($i['amount'],2)?></strong></div>
<div><div class="muted">Already paid</div><strong>₹<?=number_format($i['paid_amount'],2)?></strong></div>
<div><div class="muted">Remaining amount</div><div class="amount" style="font-size:22px">₹<?=number_format($remaining,2)?></div></div>
<div><div class="muted">Due date</div><strong><?=e(date('d M Y',strtotime($i['due_date'])))?></strong></div>
</div></div>
<?php if($remaining>0):?><button class="btn" id="payButton" <?=razorpay_is_configured()?'':'disabled'?>>Pay ₹<?=number_format($remaining,2)?> with Razorpay</button><?php else:?><div class="alert success">This installment is fully paid.</div><?php endif;?>
<a class="btn secondary" style="margin-left:7px" href="installments.php?student_id=<?=$i['student_id']?>">Back to Installments</a>
<div id="paymentMessage" style="margin-top:15px"></div>
</div>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
const payButton=document.getElementById('payButton');
if(payButton){
 payButton.addEventListener('click',async()=>{
  payButton.disabled=true;payButton.textContent='Creating secure order...';
  const body=new URLSearchParams({installment_id:'<?= (int)$i['id'] ?>',csrf_token:'<?= e(csrf_token()) ?>'});
  try{
   const orderResponse=await fetch('create_razorpay_order.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body});
   const order=await orderResponse.json();
   if(!orderResponse.ok)throw new Error(order.error||'Unable to create payment order.');
   const options={
    key:order.key,amount:order.amount,currency:order.currency,name:'FeeTrack',
    description:order.installment_name,order_id:order.order_id,
    prefill:{name:order.student_name,email:'<?= e($i['email']) ?>',contact:'<?= e($i['phone']) ?>'},
    theme:{color:'#3457d5'},
    handler:async function(response){
     const verifyBody=new URLSearchParams({...response,csrf_token:'<?= e(csrf_token()) ?>'});
     const verifyResponse=await fetch('verify_razorpay_payment.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:verifyBody});
     const result=await verifyResponse.json();
     if(verifyResponse.ok&&result.success){document.getElementById('paymentMessage').innerHTML='<div class="alert success">Payment verified successfully. Opening receipt...</div>';if(result.receipt_id){window.location='receipt.php?id='+result.receipt_id;}else{window.location='installments.php?student_id=<?=$i['student_id']?>';}}
     else{document.getElementById('paymentMessage').innerHTML='<div class="alert error">'+(result.error||'Payment verification failed.')+'</div>';payButton.disabled=false;payButton.textContent='Try Payment Again';}
    },
    modal:{ondismiss:function(){payButton.disabled=false;payButton.textContent='Pay ₹<?=number_format($remaining,2)?> with Razorpay';}}
   };
   const rzp=new Razorpay(options);
   rzp.on('payment.failed',function(response){document.getElementById('paymentMessage').innerHTML='<div class="alert error">Payment failed: '+(response.error.description||'Please try again.')+'</div>';payButton.disabled=false;payButton.textContent='Try Payment Again';});
   rzp.open();
  }catch(err){document.getElementById('paymentMessage').innerHTML='<div class="alert error">'+err.message+'</div>';payButton.disabled=false;payButton.textContent='Try Payment Again';}
 });
}
</script>
<?php require __DIR__.'/includes/footer.php';?>
