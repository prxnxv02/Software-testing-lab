<?php
session_start();

// Restrict access to admin only
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$adminName = $_SESSION['user']['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | Amazon E-Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f0f0;
        }
        .navbar {
            background-color: #232f3e;
        }
        .navbar h1 {
            color: white;
            margin: 0;
            font-size: 1.5rem;
        }
        .dashboard {
            max-width: 800px;
            margin: 60px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
        }
        .btn-primary {
            background-color: #ffa41c;
            border: none;
            color: black;
        }
        .btn-primary:hover {
            background-color: #ff9900;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg p-3">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <h1>Admin Dashboard</h1>
        <div>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</nav>

<!-- Dashboard Content -->
<div class="dashboard text-center">
    <h2 class="mb-4">Welcome, <?= htmlspecialchars($adminName) ?> 👋</h2>
    
    <div class="d-grid gap-3">
        <a href="admin_add_product.php" class="btn btn-primary btn-lg"> Add Product</a>
        <a href="index.php" class="btn btn-primary btn-lg"> View products</a>
        <a href="admin_view_orders.php" class="btn btn-primary btn-lg"> View All Orders</a>
        <a href="index.php" class="btn btn-secondary btn-lg">Go to Storefront</a>
    </div>
</div>

</body>
</html>
