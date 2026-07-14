<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($pageTitle) ? e($pageTitle) . ' — Bazario Admin' : 'Bazario Admin'; ?></title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a class="logo" href="index.php">Baz<span>ario</span></a>
        <a href="index.php" class="<?php echo $activeNav === 'dashboard' ? 'active' : ''; ?>">📊 Dashboard</a>
        <a href="products.php" class="<?php echo $activeNav === 'products' ? 'active' : ''; ?>">🛍️ Products</a>
        <a href="orders.php" class="<?php echo $activeNav === 'orders' ? 'active' : ''; ?>">📦 Orders</a>
        <a href="../index.php">🌐 View Store</a>
        <a href="../logout.php">🚪 Logout</a>
    </aside>
    <main class="admin-main">
