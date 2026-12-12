<?php
require 'config/db.php';$pageTitle='Categories';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){try{$st=$pdo->prepare("INSERT INTO categories(name) VALUES(?)");$st->execute([trim($_POST['name'])]);header('Location: categories.php');exit;}catch(Throwable $e){$error='Category already exists or could not be saved.';}}
if(isset($_GET['delete'])){$st=$pdo->prepare("DELETE FROM categories WHERE id=?");$st->execute([(int)$_GET['delete']]);header('Location: categories.php');exit;}
$rows=$pdo->query("SELECT c.*,COUNT(p.id) product_count FROM categories c LEFT JOIN products p ON p.category_id=c.id GROUP BY c.id ORDER BY c.name")->fetchAll();require 'includes/header.php';?>
<h2>Categories</h2><?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<div class="card p-3 mb-3"><form method="post" class="d-flex gap-2"><input required name="name" class="form-control" placeholder="New category name"><button class="btn btn-primary">Add</button></form></div>
<div class="card p-3"><table class="table"><thead><tr><th>Category</th><th>Products</th><th></th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?= htmlspecialchars($r['name']) ?></td><td><?= $r['product_count'] ?></td><td><a data-confirm="Delete this category? Products will remain but become uncategorized." class="btn btn-sm btn-outline-danger" href="?delete=<?= $r['id'] ?>">Delete</a></td></tr><?php endforeach; ?></tbody></table></div>
<?php require 'includes/footer.php'; ?>
