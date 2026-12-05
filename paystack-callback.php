<?php
require __DIR__.'/config/bootstrap.php';require_login();$key=(string)setting('paystack_secret_key','');$reference=trim($_GET['reference']??'');if($key===''||$reference===''){http_response_code(400);exit('Invalid payment reference.');}
$ch=curl_init('https://api.paystack.co/transaction/verify/'.rawurlencode($reference));curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_HTTPHEADER=>['Authorization: Bearer '.$key],CURLOPT_TIMEOUT=>20]);$raw=curl_exec($ch);$status=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);$data=json_decode((string)$raw,true);
$s=db()->prepare('SELECT * FROM orders WHERE payment_reference=? AND user_id=?');$s->execute([$reference,current_user()['id']]);$order=$s->fetch();if(!$order){http_response_code(404);exit('Order not found.');}
if($status>=200&&$status<300&&($data['data']['status']??'')==='success'&&($data['data']['currency']??'')==='NGN'&&(int)($data['data']['amount']??0)===(int)round((float)$order['total_amount']*100)){db()->prepare("UPDATE orders SET payment_status='paid' WHERE id=?")->execute([$order['id']]);}
redirect('account.php');
