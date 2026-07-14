<?php
require_once 'config/db.php';
require_once 'config/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('checkout.php');
}

$fullName = trim($_POST['full_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$city = trim($_POST['city'] ?? '');
$address = trim($_POST['address'] ?? '');
$paymentMethod = ($_POST['payment_method'] ?? 'cod') === 'bank_transfer' ? 'bank_transfer' : 'cod';

if (!$fullName || !$phone || !$city || !$address) {
    redirect('checkout.php');
}

// Fetch current cart
if (is_logged_in()) {
    $stmt = $conn->prepare("SELECT c.id AS cart_id, c.quantity, p.id AS product_id, p.name, p.price, p.stock FROM cart c
                             JOIN products p ON p.id = c.product_id WHERE c.user_id = ?");
    $stmt->bind_param('i', $_SESSION['user_id']);
} else {
    $stmt = $conn->prepare("SELECT c.id AS cart_id, c.quantity, p.id AS product_id, p.name, p.price, p.stock FROM cart c
                             JOIN products p ON p.id = c.product_id WHERE c.session_id = ? AND c.user_id IS NULL");
    $stmt->bind_param('s', $_SESSION['cart_sid']);
}
$stmt->execute();
$cartItems = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

if (empty($cartItems)) {
    redirect('cart.php');
}

$subtotal = array_sum(array_map(fn($i) => $i['quantity'] * $i['price'], $cartItems));
$delivery = $subtotal >= 5000 ? 0 : 200;
$total = $subtotal + $delivery;

$conn->begin_transaction();
try {
    $userId = is_logged_in() ? $_SESSION['user_id'] : null;

    $orderStmt = $conn->prepare("INSERT INTO orders (user_id, full_name, phone, address, city, total, payment_method, status)
                                  VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
    $orderStmt->bind_param('issssds', $userId, $fullName, $phone, $address, $city, $total, $paymentMethod);
    $orderStmt->execute();
    $orderId = $conn->insert_id;

    $itemStmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity)
                                 VALUES (?, ?, ?, ?, ?)");
    $stockStmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");

    foreach ($cartItems as $item) {
        if ($item['quantity'] > $item['stock']) {
            throw new Exception("Not enough stock for {$item['name']}.");
        }
        $itemStmt->bind_param('iisdi', $orderId, $item['product_id'], $item['name'], $item['price'], $item['quantity']);
        $itemStmt->execute();

        $stockStmt->bind_param('iii', $item['quantity'], $item['product_id'], $item['quantity']);
        $stockStmt->execute();
    }

    // Clear the cart
    if (is_logged_in()) {
        $clear = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
        $clear->bind_param('i', $_SESSION['user_id']);
    } else {
        $clear = $conn->prepare("DELETE FROM cart WHERE session_id = ? AND user_id IS NULL");
        $clear->bind_param('s', $_SESSION['cart_sid']);
    }
    $clear->execute();

    // Save address details on the account for next time
    if (is_logged_in()) {
        $updUser = $conn->prepare("UPDATE users SET phone = ?, address = ? WHERE id = ?");
        $updUser->bind_param('ssi', $phone, $address, $_SESSION['user_id']);
        $updUser->execute();
    }

    $conn->commit();
    redirect('order_success.php?order_id=' . $orderId);
} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['checkout_error'] = $e->getMessage();
    redirect('cart.php');
}
