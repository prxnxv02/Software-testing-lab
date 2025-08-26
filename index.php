<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Amazon | E-Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f5f5f5;
        }
        .navbar-custom {
            background-color: #232f3e;
            padding: 1rem;
        }
        .navbar-custom h1 {
            color: #ffffff;
            font-size: 1.8rem;
            margin: 0;
        }
        .navbar-custom .btn, .navbar-custom .form-control {
            margin-left: 10px;
        }
        .product-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #ffffff;
            transition: box-shadow 0.3s;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .product-card:hover {
            box-shadow: 0 6px 12px rgba(0,0,0,0.1);
        }
        .product-img {
            height: 220px;
            object-fit: contain;
            padding: 20px;
        }
        .card-body {
            padding: 1rem;
        }
        .card-title {
            font-size: 1.1rem;
            font-weight: 500;
        }
        .btn-success {
            background-color: #ffa41c;
            border-color: #ffa41c;
            color: #000;
        }
        .btn-success:hover {
            background-color: #ff9900;
            border-color: #ff9900;
        }
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            display: none;
            z-index: 1000;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar-custom d-flex flex-wrap justify-content-between align-items-center">
    <h1>Amazon</h1>
    <form class="d-flex" method="GET" action="index.php">
        <input class="form-control" type="search" name="q" placeholder="Search products..." value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
        <button class="btn btn-outline-light" type="submit">🔍</button>
    </form>
    <div>
        <a href="cart.php" class="btn btn-light">🛒 Cart</a>
        <a href="orders.php" class="btn btn-warning">📦 My Orders</a>
        <a href="profile.php" class="btn btn-info">🏠 Profile</a>
        <?php if (!isset($_SESSION['user'])): ?>
            <a href="login.php" class="btn btn-light">Login</a>
            <a href="register.php" class="btn btn-success">Register</a>
        <?php else: ?>
            <span class="text-white mx-2">Welcome, <?= $_SESSION['user']['username'] ?></span>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        <?php endif; ?>
    </div>
</div>

<!-- Product List -->
<div class="container my-4">
    <div class="row">
        <?php
        $conn = new mysqli("localhost", "root", "", "ecom");
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $search = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';
        $sql = "SELECT * FROM products";
        if (!empty($search)) {
            $sql .= " WHERE name LIKE '%$search%' OR description LIKE '%$search%'";
        }

        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0):
            while ($product = $result->fetch_assoc()):
                $img = !empty($product['image']) ? $product['image'] : 'https://via.placeholder.com/300x250.png?text=No+Image';
        ?>
        <div class="col-md-4 col-sm-6 mb-4">
            <div class="card product-card">
                <a href="product.php?id=<?= $product['id'] ?>" class="text-decoration-none text-dark">
    <img src="<?= htmlspecialchars($img) ?>" class="card-img-top product-img" alt="<?= htmlspecialchars($product['name']) ?>">
    <h5 class="card-title mt-2"></h5>
</a>

                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                    <p class="text-muted small"><?= htmlspecialchars($product['description']) ?></p>
                    <h6 class="text-success mb-3">₹<?= number_format($product['price'], 2) ?></h6>
                    <form class="add-to-cart-form">
                        <input type="hidden" name="id" value="<?= $product['id'] ?>">
                        <input type="hidden" name="name" value="<?= htmlspecialchars($product['name']) ?>">
                        <input type="hidden" name="price" value="<?= $product['price'] ?>">
                        <input type="hidden" name="image" value="<?= $img ?>">
                        <button type="submit" class="btn btn-success w-100">Add to Cart</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endwhile; else: ?>
            <p class="text-center">No products found.</p>
        <?php endif; $conn->close(); ?>
    </div>
</div>

<!-- Toast Message -->
<div class="toast" id="cart-toast">Added to cart ✅</div>

<!-- AJAX Script -->
<script>
document.querySelectorAll('.add-to-cart-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('add_to_cart.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.text())
        .then(() => {
            const toast = document.getElementById('cart-toast');
            toast.style.display = 'block';
            setTimeout(() => toast.style.display = 'none', 2000);
        })
        .catch(() => {
            alert('Failed to add to cart');
        });
    });
});
</script>

</body>
</html>