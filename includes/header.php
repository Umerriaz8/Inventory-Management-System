<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle ?? 'Inventory Management') ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
 <div class="container">
  <a class="navbar-brand fw-bold" href="index.php">Inventory Manager</a>
  <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="nav">
   <div class="navbar-nav ms-auto">
    <a class="nav-link" href="index.php">Dashboard</a>
    <a class="nav-link" href="products.php">Products</a>
    <a class="nav-link" href="categories.php">Categories</a>
    <a class="nav-link" href="movements.php">Stock In/Out</a>
    <a class="nav-link" href="suppliers.php">Suppliers</a>
    <a class="nav-link" href="reports.php">Reports</a>
   </div>
  </div>
 </div>
</nav>
<main class="container py-4">
