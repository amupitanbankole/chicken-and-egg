<?php
$pageTitle = $pageTitle ?? 'Fresh from our farm';
$cartCount = cart_count();
?>
<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | <?= e(setting('app_name')) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= e(url('assets/css/style.css')) ?>" rel="stylesheet">
</head><body>
<nav class="navbar navbar-expand-lg navbar-dark farm-nav"><div class="container">
<a class="navbar-brand fw-bold" href="<?= e(url('index.php')) ?>"><span class="brand-mark">🐔</span> Chicken and Egg</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="mainNav"><ul class="navbar-nav ms-auto align-items-lg-center">
<li class="nav-item"><a class="nav-link" href="<?= e(url('shop.php?category=eggs')) ?>">Eggs</a></li>
<li class="nav-item"><a class="nav-link" href="<?= e(url('shop.php?category=live-chicken')) ?>">Live Chicken</a></li>
<li class="nav-item"><a class="nav-link" href="<?= e(url('shop.php?category=dressed-chicken')) ?>">Dressed Chicken</a></li>
<li class="nav-item"><a class="nav-link" href="<?= e(url('wholesale.php')) ?>">Wholesale</a></li>
<li class="nav-item"><a class="nav-link" href="<?= e(url('cart.php')) ?>">Cart (<?= $cartCount ?>)</a></li>
<?php if (current_user()): ?><li class="nav-item"><a class="nav-link" href="<?= e(url('account.php')) ?>">My account</a></li><?php else: ?><li class="nav-item"><a class="nav-link" href="<?= e(url('login.php')) ?>">Sign in</a></li><?php endif; ?>
</ul></div></div></nav><main>
