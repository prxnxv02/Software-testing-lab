<?php
session_start();
require 'config.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    echo "Product not found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($product['name']) ?> | Amazon E-Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar-custom { background-color: #232f3e; padding: 1rem; }
        .navbar-custom h1 { color: #fff; font-size: 1.8rem; margin: 0; }
        .btn-amazon {
            background-color: #ffa41c;
            border-color: #ffa41c;
            color: #000;
        }
        .btn-amazon:hover {
            background-color: #ff9900;
            border-color: #ff9900;
        }
        .product-detail-img {
            max-width: 100%;
            max-height: 350px;
            object-fit: contain;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar-custom d-flex justify-content-between align-items-center">
    <h1>Amazon</h1>
    <div>
        <a href="index.php" class="btn btn-light">🏠 Home</a>
        <a href="cart.php" class="btn btn-light">🛒 Cart</a>
        <a href="orders.php" class="btn btn-warning">📦 My Orders</a>
        <?php if (!isset($_SESSION['user'])): ?>
            <a href="login.php" class="btn btn-light">Login</a>
        <?php else: ?>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        <?php endif; ?>
    </div>
</div>

<!-- Product Detail -->
<div class="container my-5">
    <div class="row">
        <div class="col-md-6">
            <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-detail-img">
        </div>
        <div class="col-md-6">
            <h2><?= htmlspecialchars($product['name']) ?></h2>
            <p class="text-muted"><?= htmlspecialchars($product['description']) ?></p>
            <h4 class="text-success mb-4">₹<?= number_format($product['price'], 2) ?></h4>

            <form class="add-to-cart-form">
                <input type="hidden" name="id" value="<?= $product['id'] ?>">
                <input type="hidden" name="name" value="<?= htmlspecialchars($product['name']) ?>">
                <input type="hidden" name="price" value="<?= $product['price'] ?>">
                <input type="hidden" name="image" value="<?= $product['image'] ?>">
                <button type="submit" class="btn btn-amazon btn-lg">Add to Cart</button>
            </form>
        </div>
    </div>
</div>

<!-- Toast -->
<div class="toast" id="cart-toast" style="position:fixed;bottom:20px;right:20px;display:none;background:#28a745;color:#fff;padding:10px 20px;border-radius:8px;">Added to cart ✅</div>

<script>
document.querySelector('.add-to-cart-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch('add_to_cart.php', {
        method: 'POST',
        body: formData
    })
    .then(() => {
        const toast = document.getElementById('cart-toast');
        toast.style.display = 'block';
        setTimeout(() => toast.style.display = 'none', 2000);
    })
    .catch(() => alert('Error adding to cart.'));
});
</script>

</body>
</html>
