<?php
require __DIR__ . '/config/bootstrap.php';verify_csrf();
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add'])){ $id=(int)$_POST['product_id'];$qty=max(1,min(100,(int)$_POST['quantity']));$s=db()->prepare('SELECT id FROM products WHERE id=? AND is_active=1');$s->execute([$id]);if($s->fetch())$_SESSION['cart'][$id]=($_SESSION['cart'][$id]??0)+$qty;redirect('cart.php');}
if(isset($_GET['remove'])){unset($_SESSION['cart'][(int)$_GET['remove']]);redirect('cart.php');}
$items=[];$total=0;
if(!empty($_SESSION['cart'])){$ids=array_keys($_SESSION['cart']);$in=implode(',',array_fill(0,count($ids),'?'));$s=db()->prepare("SELECT * FROM products WHERE id IN ($in)");$s->execute($ids);foreach($s as $p){$p['quantity']=$_SESSION['cart'][$p['id']];$p['line_total']=$p['quantity']*$p['price'];$total+=$p['line_total'];$items[]=$p;}}
$pageTitle='Your cart';require __DIR__.'/partials/header.php';
?>
<div class="container py-5"><h1 class="section-title">Your shopping cart</h1><?php if(!$items): ?><div class="alert alert-info">Your cart is empty. <a href="<?= e(url('shop.php')) ?>">Browse products</a>.</div><?php else: ?><div class="table-responsive bg-white rounded-4 p-3"><table class="table align-middle"><thead><tr><th>Product</th><th>Unit price</th><th>Quantity</th><th>Total</th><th></th></tr></thead><tbody><?php foreach($items as $p): ?><tr><td><?= e($p['name']) ?></td><td><?= money($p['price']) ?></td><td><?= (int)$p['quantity'] ?></td><td><?= money($p['line_total']) ?></td><td><a href="<?= e(url('cart.php?remove='.$p['id'])) ?>">Remove</a></td></tr><?php endforeach; ?></tbody></table><div class="text-end"><h4>Total: <?= money($total) ?></h4><a class="btn btn-farm btn-lg" href="<?= e(url('checkout.php')) ?>">Proceed to checkout</a></div></div><?php endif; ?></div>
<?php require __DIR__.'/partials/footer.php'; ?>
