<?php
require 'config/db.php';$pageTitle='Stock In/Out';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $pid=(int)$_POST['product_id'];$qty=(int)$_POST['quantity'];$type=$_POST['movement_type'];$note=trim($_POST['note']);
 if($qty<1||!in_array($type,['IN','OUT'],true))$error='Enter a valid quantity and movement type.';
 else{
  try{$pdo->beginTransaction();$st=$pdo->prepare("SELECT quantity FROM products WHERE id=? FOR UPDATE");$st->execute([$pid]);$p=$st->fetch();
   if(!$p)throw new Exception('Product not found.');
   if($type==='OUT'&&$p['quantity']<$qty)throw new Exception('Not enough stock for this stock-out.');
   $new=$type==='IN'?$p['quantity']+$qty:$p['quantity']-$qty;
   $st=$pdo->prepare("UPDATE products SET quantity=? WHERE id=?");$st->execute([$new,$pid]);
   $st=$pdo->prepare("INSERT INTO stock_movements(product_id,movement_type,quantity,note) VALUES(?,?,?,?)");$st->execute([$pid,$type,$qty,$note]);
   $pdo->commit();header('Location: movements.php');exit;
  }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$error=$e->getMessage();}
 }
}
$products=$pdo->query("SELECT id,name,sku,quantity FROM products ORDER BY name")->fetchAll();
$rows=$pdo->query("SELECT m.*,p.name product_name,p.sku FROM stock_movements m JOIN products p ON p.id=m.product_id ORDER BY m.id DESC LIMIT 100")->fetchAll();
require 'includes/header.php';?>
<h2>Stock In / Stock Out</h2><p class="text-muted">Record stock changes. Stock is updated automatically.</p><?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="card p-3 mb-3"><form method="post" class="row g-3"><div class="col-md-4"><label class="form-label">Product</label><select required name="product_id" class="form-select"><?php foreach($products as $p): ?><option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name'].' ('.$p['sku'].') — available: '.$p['quantity']) ?></option><?php endforeach; ?></select></div><div class="col-md-2"><label class="form-label">Type</label><select name="movement_type" class="form-select"><option value="IN">Stock In</option><option value="OUT">Stock Out</option></select></div><div class="col-md-2"><label class="form-label">Quantity</label><input required min="1" type="number" name="quantity" class="form-control"></div><div class="col-md-3"><label class="form-label">Note</label><input name="note" class="form-control" placeholder="Optional note"></div><div class="col-md-1 d-flex align-items-end"><button class="btn btn-primary">Save</button></div></form></div>
<div class="card p-3"><div class="table-responsive"><table class="table"><thead><tr><th>Date</th><th>Product</th><th>Type</th><th>Quantity</th><th>Note</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= htmlspecialchars($r['created_at']) ?></td><td><?= htmlspecialchars($r['product_name'].' ('.$r['sku'].')') ?></td><td><?= $r['movement_type'] ?></td><td><?= $r['quantity'] ?></td><td><?= htmlspecialchars($r['note']??'') ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php require 'includes/footer.php'; ?>
