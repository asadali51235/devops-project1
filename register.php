<?php
require_once 'config/db.php';
require_once 'config/functions.php';

$base = '';
$pageTitle = 'Create Account';
$error = '';

if (is_logged_in()) {
    redirect('account.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!$name || !$email || !$password) {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param('s', $email);
        $check->execute();
        if ($check->get_result()->fetch_assoc()) {
            $error = 'An account with this email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'customer')");
            $ins->bind_param('sss', $name, $email, $hash);
            $ins->execute();

            $_SESSION['user_id'] = $conn->insert_id;
            $_SESSION['name'] = $name;
            $_SESSION['role'] = 'customer';

            // Merge any guest cart into the new account
            $merge = $conn->prepare("UPDATE cart SET user_id = ? WHERE session_id = ? AND user_id IS NULL");
            $merge->bind_param('is', $_SESSION['user_id'], $_SESSION['cart_sid']);
            $merge->execute();

            redirect('index.php');
        }
    }
}

include 'includes/header.php';
?>

<div class="form-card">
    <h2>Create your account</h2>
    <?php if ($error): ?><div class="alert alert-error"><?php echo e($error); ?></div><?php endif; ?>

    <form method="POST" class="needs-validation">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" required value="<?php echo e($_POST['name'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" required value="<?php echo e($_POST['email'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required minlength="6">
        </div>
        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" required minlength="6">
        </div>
        <button type="submit" class="btn btn-primary btn-block">Create Account</button>
    </form>
    <p style="margin-top:16px; font-size:14px; text-align:center;">Already have an account? <a href="login.php" style="color:var(--teal); font-weight:600;">Log in</a></p>
</div>

<?php include 'includes/footer.php'; ?>
