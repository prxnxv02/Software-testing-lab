<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'])) {
    $item_id = (int)$_POST['item_id'];

    // Mark the specific item as cancelled
    $conn->query("UPDATE order_items SET status = 'cancelled' WHERE id = $item_id");

    header("Location: orders.php");
    exit;
}
?>
