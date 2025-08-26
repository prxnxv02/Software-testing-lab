<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $order_id = (int)$_POST['order_id'];
    
    // Mark order as cancelled
    $conn->query("UPDATE orders SET status = 'cancelled' WHERE id = $order_id");

    // Optional: you can also delete order_items if needed
    // $conn->query("DELETE FROM order_items WHERE order_id = $order_id");

    header("Location: orders.php");
    exit;
}
?>
