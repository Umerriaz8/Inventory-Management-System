<?php
require 'config/db.php'; $pageTitle='Products';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 try{
  $id=(int)($_POST['id']??0); $name=trim($_POST['name']); $sku=trim($_POST['sku']);
  $qty=max(0,(int)$_POST['quantity']); $min=max(0,(int)$_POST['min_stock']);
  $cat=$_POST['category_id']!==''?(int)$_POST['category_id']:null;
  $sup=$_POST['supplier_id']!==''?(int)$_POST['supplier_id']:null;
  $data=[$name,$sku,$cat,$sup,$qty,$min,(float)$_POST['purchase_price'],(float)$_POST['sale_price']];
  if($id){$data[]=$id;$st=$pdo->prepare("UPDATE products SET name=?,sku=?,category_id=?,supplier_id=?,quantity=?,min_stock=?,purchase_price=?,sale_price=? WHERE id=?");$st->execute($data);}
  else{$st=$pdo->prepare("INSERT INTO products(name,sku,category_id,supplier_id,quantity,min_stock,purchase_price,sale_price) VALUES(?,?,?,?,?,?,?,?)");$st->execute($data);}
  header('Location: products.php');exit;
 }catch(Throwable $e){$error='Could not save product. SKU must be unique.';}
}
if(isset($_GET['delete'])){$st=$pdo->prepare("DELETE FROM products WHERE id=?");$st->execute([(int)$_GET['delete']]);header('Location: products.php');exit;}
$edit=null;if(isset($_GET['edit'])){$st=$pdo->prepare("SELECT * FROM products WHERE id=?");$st->execute([(int)$_GET['edit']]);$edit=$st->fetch();}
$cats=$pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();$sups=$pdo->query("SELECT * FROM suppliers ORDER BY name")->fetchAll();
$rows=$pdo->query("SELECT p.*,c.name category,s.name supplier FROM products p LEFT JOIN categories c ON c.id=p.category_id LEFT JOIN suppliers s ON s.id=p.supplier_id ORDER BY p.id DESC")->fetchAll();
require 'includes/header.php';
?>
<h2>Products</h2><p class="text-muted">Create, update and remove inventory products.</p>
<?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="card p-3 mb-4"><h5><?= $edit?'Edit Product':'Add Product' ?></h5>
<form method="post" class="row g-3">
<input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>">
<div class="col-md-4"><label class="form-label">Product Name</label><input required name="name" class="form-control" value="<?= htmlspecialchars($edit['name']??'') ?>"></div>
<div class="col-md-3"><label class="form-label">SKU</label><input required name="sku" class="form-control" value="<?= htmlspecialchars($edit['sku']??'') ?>"></div>
<div class="col-md-2"><label class="form-label">Quantity</label><input type="number" min="0" required name="quantity" class="form-control" value="<?= (int)($edit['quantity']??0) ?>"></div>
<div class="col-md-3"><label class="form-label">Minimum Stock</label><input type="number" min="0" name="min_stock" class="form-control" value="<?= (int)($edit['min_stock']??5) ?>"></div>
<div class="col-md-3"><label class="form-label">Category</label><select name="category_id" class="form-select"><option value="">None</option><?php foreach($cats as $c): ?><option value="<?= $c['id'] ?>" <?= (($edit['category_id']??'')==$c['id'])?'selected':'' ?>><?= htmlspecialchars($c['name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-3"><label class="form-label">Supplier</label><select name="supplier_id" class="form-select"><option value="">None</option><?php foreach($sups as $s): ?><option value="<?= $s['id'] ?>" <?= (($edit['supplier_id']??'')==$s['id'])?'selected':'' ?>><?= htmlspecialchars($s['name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-3"><label class="form-label">Purchase Price</label><input type="number" min="0" step=".01" name="purchase_price" class="form-control" value="<?= htmlspecialchars($edit['purchase_price']??'0') ?>"></div>
<div class="col-md-3"><label class="form-label">Sale Price</label><input type="number" min="0" step=".01" name="sale_price" class="form-control" value="<?= htmlspecialchars($edit['sale_price']??'0') ?>"></div>
<div class="col-12"><button class="btn btn-primary">Save Product</button> <a class="btn btn-outline-secondary" href="products.php">Clear</a></div>
</form></div>
<div class="card p-3"><div class="table-responsive"><table class="table table-hover align-middle"><thead><tr><th>Name</th><th>SKU</th><th>Category</th><th>Qty</th><th>Prices</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= htmlspecialchars($r['name']) ?></td><td><?= htmlspecialchars($r['sku']) ?></td><td><?= htmlspecialchars($r['category']??'-') ?></td><td><?= (int)$r['quantity'] ?></td><td><?= number_format($r['purchase_price'],2) ?> / <?= number_format($r['sale_price'],2) ?></td><td><?= $r['quantity']<=$r['min_stock']?'<span class="badge text-bg-danger">Low</span>':'<span class="badge text-bg-success">In stock</span>' ?></td><td><a class="btn btn-sm btn-outline-primary" href="?edit=<?= $r['id'] ?>">Edit</a> <a data-confirm="Delete this product?" class="btn btn-sm btn-outline-danger" href="?delete=<?= $r['id'] ?>">Delete</a></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="7">No products found.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require 'includes/footer.php'; ?>
