<?php
require __DIR__.'/config/bootstrap.php';require_login();verify_csrf();
$key=(string)setting('paystack_secret_key','');if($key===''){http_response_code(503);exit('Online payment is not configured.');}
$id=(int)($_SESSION['last_order']??0);$s=db()->prepare('SELECT * FROM orders WHERE id=? AND user_id=?');$s->execute([$id,current_user()['id']]);$order=$s->fetch();if(!$order||$order['payment_status']==='paid')redirect('account.php');
$reference='CAE-'.$id.'-'.bin2hex(random_bytes(8));$payload=['email'=>current_user()['email'],'amount'=>(int)round((float)$order['total_amount']*100),'currency'=>'NGN','reference'=>$reference,'callback_url'=>url('paystack-callback.php')];
$ch=curl_init('https://api.paystack.co/transaction/initialize');curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_RETURNTRANSFER=>true,CURLOPT_HTTPHEADER=>['Authorization: Bearer '.$key,'Content-Type: application/json'],CURLOPT_POSTFIELDS=>json_encode($payload),CURLOPT_TIMEOUT=>20]);$raw=curl_exec($ch);$status=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);$data=json_decode((string)$raw,true);
if($status<200||$status>=300||empty($data['status'])||empty($data['data']['authorization_url'])){http_response_code(502);exit('Could not initialize payment. Please contact us.');}
db()->prepare("UPDATE orders SET payment_reference=?,payment_status='pending' WHERE id=?")->execute([$reference,$id]);header('Location: '.$data['data']['authorization_url']);exit;
