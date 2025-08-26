<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $image = $_POST['image'];

    $stmt = $conn->prepare("INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $name, $desc, $price, $image);
    $stmt->execute();
    $success = "Product added successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h2>Add Product</h2>
    <?php if (!empty($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
    <form method="POST">
        <input class="form-control mb-2" name="name" placeholder="Product Name" required>
        <textarea class="form-control mb-2" name="description" placeholder="Product Description"></textarea>
        <input class="form-control mb-2" type="number" step="0.01" name="price" placeholder="Price" required>
        <input class="form-control mb-3" name="image" placeholder="Image URL" required>
        <button class="btn btn-primary">Add Product</button>
        <a href="admin_dashboard.php" class="btn btn-secondary">Back</a>
    </form>
</body>
</html>
