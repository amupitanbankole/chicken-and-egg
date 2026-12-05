<?php
require __DIR__ . '/config/bootstrap.php';
$pageTitle = 'Farm-fresh chicken and eggs';
$products = db()->query("SELECT * FROM products WHERE is_active=1 ORDER BY created_at DESC LIMIT 3")->fetchAll();
require __DIR__ . '/partials/header.php';
?>
<div class="container py-4"><section class="hero"><div class="hero-inner"><span class="badge bg-warning text-dark mb-3">Farm fresh • Carefully handled</span><h1 class="display-4 fw-bold">Good food starts with a good farm.</h1><p class="lead">Order fresh eggs, healthy live chicken and neatly dressed chicken for your home or business.</p><a class="btn btn-light btn-lg me-2" href="<?= e(url('shop.php')) ?>">Shop products</a><a class="btn btn-outline-light btn-lg" href="https://wa.me/<?= e(setting('whatsapp_number')) ?>">Chat on WhatsApp</a></div></section>
<section class="py-5"><div class="d-flex justify-content-between align-items-end mb-3"><div><p class="text-success mb-1">OUR PRODUCTS</p><h2 class="section-title">Shop by category</h2></div><a href="<?= e(url('shop.php')) ?>">View all →</a></div>
<div class="row g-4">
<?php foreach ([['Eggs','eggs','Fresh farm eggs for homes and businesses.','photo-1506976785307-8732e854ad03'],['Live Chicken','live-chicken','Healthy birds available by order.','photo-1548550023-2bdb3c5beed7'],['Dressed Chicken','dressed-chicken','Cleaned and carefully packaged chicken.','photo-1604503468506-a8da13d82791']] as [$name,$slug,$desc,$photo]): ?>
<div class="col-md-4"><div class="card product-card"><img src="https://images.unsplash.com/<?= $photo ?>?auto=format&fit=crop&w=900&q=80" alt="<?= e($name) ?>"><div class="card-body p-4"><h3><?= e($name) ?></h3><p><?= e($desc) ?></p><a class="btn btn-farm" href="<?= e(url('shop.php?category='.$slug)) ?>">Shop <?= e($name) ?></a></div></div></div>
<?php endforeach; ?></div></section>
<section class="bg-white rounded-4 p-4 p-md-5 mb-4"><div class="row align-items-center"><div class="col-md-8"><h2 class="section-title">Buying for a restaurant or shop?</h2><p class="mb-0">Register for wholesale enquiries and regular supply arrangements.</p></div><div class="col-md-4 text-md-end mt-3 mt-md-0"><a class="btn btn-farm btn-lg" href="<?= e(url('wholesale.php')) ?>">Wholesale registration</a></div></div></section></div>
<?php require __DIR__ . '/partials/footer.php'; ?>
