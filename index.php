<?php
require 'config/db.php';
$pageTitle='Dashboard';
$totalProducts=(int)$pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalUnits=(int)$pdo->query("SELECT COALESCE(SUM(quantity),0) FROM products")->fetchColumn();
$lowStock=(int)$pdo->query("SELECT COUNT(*) FROM products WHERE quantity <= min_stock")->fetchColumn();
$stockValue=(float)$pdo->query("SELECT COALESCE(SUM(quantity*purchase_price),0) FROM products")->fetchColumn();
$recent=$pdo->query("SELECT m.*,p.name product_name FROM stock_movements m JOIN products p ON p.id=m.product_id ORDER BY m.id DESC LIMIT 8")->fetchAll();
require 'includes/header.php';
?>
<h2 class="mb-1">Dashboard</h2><p class="text-muted">Inventory overview at a glance.</p>
<div class="row g-3 mb-4">
<?php foreach ([['Products',$totalProducts],['Units in Stock',$totalUnits],['Low Stock Items',$lowStock],['Stock Value',number_format($stockValue,2)]] as $s): ?>
<div class="col-6 col-lg-3"><div class="card p-3 h-100"><div class="text-muted"><?= $s[0] ?></div><div class="stat"><?= $s[1] ?></div></div></div>
<?php endforeach; ?>
</div>
<div class="card p-3"><h5>Recent Stock Movements</h5>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Product</th><th>Type</th><th>Quantity</th><th>Date</th></tr></thead><tbody>
<?php foreach($recent as $r): ?><tr><td><?= htmlspecialchars($r['product_name']) ?></td><td><span class="badge text-bg-<?= $r['movement_type']==='IN'?'success':'warning' ?>"><?= $r['movement_type'] ?></span></td><td><?= (int)$r['quantity'] ?></td><td><?= htmlspecialchars($r['created_at']) ?></td></tr><?php endforeach; ?>
<?php if(!$recent): ?><tr><td colspan="4" class="text-muted">No movements recorded yet.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require 'includes/footer.php'; ?>
