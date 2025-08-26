<?php
session_start();
require 'config.php';

// Ensure user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if (!empty($_SESSION['cart'])) {
    $user_id = $_SESSION['user']['id'];

    // Insert into orders table
    $conn->query("INSERT INTO orders (user_id, created_at, status) VALUES ($user_id, NOW(), 'placed')");
    $order_id = $conn->insert_id;

    // Insert into order_items table
    foreach ($_SESSION['cart'] as $item) {
        $name = $conn->real_escape_string($item['name']);
        $price = $item['price'];
        $qty = $item['qty'];
        $image = $conn->real_escape_string($item['image']);

        $conn->query("INSERT INTO order_items (order_id, product_name, price, quantity, image, status)
                      VALUES ($order_id, '$name', $price, $qty, '$image', 'placed')");
    }

    // Clear cart
    $_SESSION['cart'] = [];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Success</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container my-5 text-center">
    <h2 class="text-success mb-3">✅ Order Placed Successfully!</h2>
    <p>Thank you for your purchase.</p>
    <a href="index.php" class="btn btn-primary mt-3">Back to Home</a>
</div>
</body>
</html>
