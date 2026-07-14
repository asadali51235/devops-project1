<?php
// Expects $conn to already be available (config/db.php included by the page)
$cartCount = cart_count($conn);
$cats = $conn->query("SELECT * FROM categories ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo isset($pageTitle) ? e($pageTitle) . ' — Bazario' : 'Bazario — Shop Everything'; ?></title>
<link rel="stylesheet" href="<?php echo isset($base) ? $base : ''; ?>css/style.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">
        <a class="logo" href="<?php echo isset($base) ? $base : ''; ?>index.php">Baz<span>ario</span></a>
        <form class="search-form" method="GET" action="<?php echo isset($base) ? $base : ''; ?>index.php">
            <input type="text" name="q" placeholder="Search for products..." value="<?php echo isset($_GET['q']) ? e($_GET['q']) : ''; ?>">
            <button type="submit">Search</button>
        </form>
        <nav class="nav-actions">
            <?php if (is_logged_in()): ?>
                <a href="<?php echo isset($base) ? $base : ''; ?>account.php">Hi, <?php echo e(explode(' ', $_SESSION['name'])[0]); ?></a>
                <a href="<?php echo isset($base) ? $base : ''; ?>logout.php">Logout</a>
            <?php else: ?>
                <a href="<?php echo isset($base) ? $base : ''; ?>login.php">Login</a>
                <a href="<?php echo isset($base) ? $base : ''; ?>register.php">Register</a>
            <?php endif; ?>
            <a class="cart-pill" href="<?php echo isset($base) ? $base : ''; ?>cart.php">Cart<span class="cart-count"><?php echo $cartCount; ?></span></a>
        </nav>
    </div>
    <div class="category-bar">
        <div class="container">
            <a href="<?php echo isset($base) ? $base : ''; ?>index.php" class="<?php echo !isset($_GET['category']) ? 'active' : ''; ?>">All Products</a>
            <?php while ($c = $cats->fetch_assoc()): ?>
                <a href="<?php echo isset($base) ? $base : ''; ?>index.php?category=<?php echo $c['id']; ?>"
                   class="<?php echo (isset($_GET['category']) && $_GET['category'] == $c['id']) ? 'active' : ''; ?>">
                    <?php echo e($c['name']); ?>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
</header>
