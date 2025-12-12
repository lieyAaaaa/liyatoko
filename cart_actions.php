<?php
require_once 'config/config.php';

$action = $_GET['action'] ?? '';
$id = $_GET['id'] ?? 0;

// Initialize cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

switch ($action) {
    case 'add':
        // Check if product exists
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            // If item is already in cart, increment quantity
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['quantity']++;
            } else {
                // Add new item to cart
                $product = $result->fetch_assoc();
                $_SESSION['cart'][$id] = [
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'image' => $product['image'],
                    'quantity' => 1
                ];
            }
        }
        header('Location: cart.php');
        exit();

    case 'update':
        $quantities = $_POST['quantities'] ?? [];
        foreach ($quantities as $id => $quantity) {
            if (isset($_SESSION['cart'][$id]) && $quantity > 0) {
                $_SESSION['cart'][$id]['quantity'] = $quantity;
            } else {
                unset($_SESSION['cart'][$id]); // Remove if quantity is 0 or less
            }
        }
        header('Location: cart.php');
        exit();

    case 'remove':
        if (isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header('Location: cart.php');
        exit();

    case 'clear':
        $_SESSION['cart'] = [];
        header('Location: cart.php');
        exit();

    default:
        header('Location: index.php');
        exit();
}
