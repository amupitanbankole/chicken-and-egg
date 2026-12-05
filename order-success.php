<?php
require __DIR__ . '/config/bootstrap.php';require_login();$id=(int)($_SESSION['last_order']??0);$s=db()->prepare('SELECT * FROM orders WHERE id=? AND user_id=?');$s->execute([$id,current_user()['id']]);$order=$s->fetch();if(!$order)redirect('account.php');
$pageTitle='Order received';require __DIR__.'/partials/header.php';$msg='Hello, I placed order #'.$id.' for '.money($order['total_amount']).'. Please confirm payment and delivery arrangements.';
?>
<div class="container py-5"><div class="bg-white rounded-4 p-5 text-center"><h1 class="section-title">Thank you! Your order has been received.</h1><p>Order #<?= $id ?> • <?= money($order['total_amount']) ?></p><p>We will contact you to confirm availability, payment and delivery.</p><a class="btn btn-success btn-lg" href="https://wa.me/<?= e(setting('whatsapp_number')) ?>?text=<?= rawurlencode($msg) ?>">Confirm on WhatsApp</a><p class="mt-3"><a href="<?= e(url('account.php')) ?>">View order history</a></p></div></div>
<?php require __DIR__.'/partials/footer.php'; ?>
