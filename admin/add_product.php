<?php
require_once 'includes/guard.php';

$pageTitle = 'Add Product';
$activeNav = 'products';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);
    $stock = (int) ($_POST['stock'] ?? 0);
    $image = trim($_POST['image'] ?? '') ?: 'https://picsum.photos/seed/' . uniqid() . '/600/600';

    if (!$name || !$categoryId || $price <= 0) {
        $error = 'Please fill in name, category and a valid price.';
    } else {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $name), '-')) . '-' . substr(uniqid(), -5);

        $ins = $conn->prepare("INSERT INTO products (category_id, name, slug, description, price, stock, image)
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
        $ins->bind_param('isssdis', $categoryId, $name, $slug, $description, $price, $stock, $image);
        $ins->execute();

        redirect('products.php');
    }
}

$categories = $conn->query("SELECT * FROM categories ORDER BY name");

include 'includes/header.php';
?>

<div class="section-head"><h2>Add Product</h2></div>

<?php if ($error): ?><div class="alert alert-error"><?php echo e($error); ?></div><?php endif; ?>

<div class="form-card wide" style="margin:0;">
    <form method="POST">
        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name" required value="<?php echo e($_POST['name'] ?? ''); ?>">
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Category</label>
                <select name="category_id" required>
                    <option value="">Select category</option>
                    <?php while ($c = $categories->fetch_assoc()): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo e($c['name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Price (Rs.)</label>
                <input type="number" step="0.01" name="price" required>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Stock Quantity</label>
                <input type="number" name="stock" required value="0">
            </div>
            <div class="form-group">
                <label>Image URL (optional)</label>
                <input type="text" name="image" placeholder="https://...">
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Save Product</button>
        <a href="products.php" class="btn btn-outline">Cancel</a>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
