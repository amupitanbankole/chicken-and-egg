<?php
require __DIR__ . '/config/bootstrap.php';
$category = $_GET['category'] ?? '';
$allowed = ['eggs','live-chicken','dressed-chicken'];
$sql = "SELECT * FROM products WHERE is_active=1"; $params=[];
if (in_array($category,$allowed,true)) { $sql .= " AND category=?"; $params[]=$category; }
$sql .= " ORDER BY name";
$stmt=db()->prepare($sql);$stmt->execute($params);$products=$stmt->fetchAll();
$pageTitle='Shop';require __DIR__ . '/partials/header.php';
?>
<div class="container py-5"><h1 class="section-title mb-4"><?= e($category ? ucwords(str_replace('-',' ',$category)) : 'Shop all products') ?></h1><div class="row g-4">
<?php foreach($products as $p): ?><div class="col-sm-6 col-lg-4"><div class="card product-card"><img src="<?= e($p['image_url'] ?: 'https://images.unsplash.com/photo-1506976785307-8732e854ad03?auto=format&fit=crop&w=900&q=80') ?>" alt="<?= e($p['name']) ?>"><div class="card-body p-4"><h5><?= e($p['name']) ?></h5><p class="text-secondary"><?= e($p['description']) ?></p><div class="price mb-3"><?= money($p['price']) ?> <small class="text-secondary">/ <?= e($p['unit']) ?></small></div><form method="post" action="<?= e(url('cart.php')) ?>"><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>"><input class="form-control mb-2" type="number" name="quantity" value="1" min="1" max="100" aria-label="Quantity"><button class="btn btn-farm w-100" name="add" value="1">Add to cart</button></form></div></div></div><?php endforeach; ?>
<?php if(!$products): ?><div class="col-12"><div class="alert alert-info">Products are being updated. Please contact us on WhatsApp for current availability and prices.</div></div><?php endif; ?></div></div>
<?php require __DIR__ . '/partials/footer.php'; ?>
