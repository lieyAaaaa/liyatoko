<?php
require_once 'config/config.php';

// Check if cart is empty or customer data is not set
if (empty($_SESSION['cart']) || empty($_POST['customer_name'])) {
    header('Location: cart.php');
    exit();
}

// Sanitize customer data
$customer_name = htmlspecialchars($_POST['customer_name']);
$customer_address = htmlspecialchars($_POST['customer_address']);
$customer_phone = htmlspecialchars($_POST['customer_phone']);

// Calculate total amount
$total_amount = 0;
foreach ($_SESSION['cart'] as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}

// Generate a unique order number
$order_number = 'ES-' . date('Ymd') . strtoupper(substr(uniqid(), 7, 5));

// Insert into orders table
$stmt = $conn->prepare("INSERT INTO orders (order_number, customer_name, customer_address, customer_phone, total_amount, status) VALUES (?, ?, ?, ?, ?, 'baru')");
$stmt->bind_param("ssssd", $order_number, $customer_name, $customer_address, $customer_phone, $total_amount);

if ($stmt->execute()) {
    $order_id = $stmt->insert_id;

    // Insert into order_items table
    $stmt_items = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, subtotal) VALUES (?, ?, ?, ?, ?)");

    foreach ($_SESSION['cart'] as $product_id => $item) {
        $subtotal = $item['price'] * $item['quantity'];
        $stmt_items->bind_param("iiidd", $order_id, $product_id, $item['quantity'], $item['price'], $subtotal);
        $stmt_items->execute();
    }

    // Clear the cart
    unset($_SESSION['cart']);

    // Redirect to confirmation page
    header('Location: order_confirmation.php?order_id=' . $order_id);
    exit();

} else {
    // Handle error, maybe redirect to an error page or back to cart with a message
    echo "Error: " . $stmt->error;
    // For a real application, you'd want a more user-friendly error handling
    exit();
}
