<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Your Cart</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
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
        <a href="index.php" class="btn btn-light">🏠 Home</a>
        <a href="cart.php" class="btn btn-light">🛒 Cart</a>
        <a href="orders.php" class="btn btn-warning">📦 My Orders</a>
        <a href="profile.php" class="btn btn-info">👤 Profile</a>
        <?php if (!isset($_SESSION['user'])): ?>
            <a href="login.php" class="btn btn-light">Login</a>
            <a href="register.php" class="btn btn-success">Register</a>
        <?php else: ?>
            <span class="text-white mx-2">Welcome, <?= $_SESSION['user']['username'] ?></span>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        <?php endif; ?>
    </div>
</div>

<!-- Cart -->
<div class="container my-5">
    <h2 class="text-center mb-4">Your Shopping Cart</h2>

    <?php if (!empty($_SESSION['cart'])): ?>
        <table class="table table-bordered text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $total = 0; ?>
                <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                    <?php $sub = $item['price'] * $item['qty']; $total += $sub; ?>
                    <tr>
                        <td>
                            <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" width="80"><br>
                            <?= htmlspecialchars($item['name']) ?>
                        </td>
                        <td>₹<?= number_format($item['price'], 2) ?></td>
                        <td>
                            <form action="update_cart.php" method="POST" class="d-flex justify-content-center align-items-center">
                                <input type="hidden" name="id" value="<?= $id ?>">
                                <input type="number" name="qty" value="<?= $item['qty'] ?>" min="1" class="form-control form-control-sm w-50 me-2" required>
                                <button type="submit" class="btn btn-sm btn-primary">Update</button>
                            </form>
                        </td>
                        <td>₹<?= number_format($sub, 2) ?></td>
                        <td>
                            <form action="remove_from_cart.php" method="POST">
                                <input type="hidden" name="remove_id" value="<?= $id ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                    <td colspan="2"><strong>₹<?= number_format($total, 2) ?></strong></td>
                </tr>
            </tfoot>
        </table>

        <div class="d-flex justify-content-between">
            <a href="index.php" class="btn btn-secondary">← Continue Shopping</a>
            <a href="checkout.php" class="btn btn-success">Checkout →</a>
        </div>
    <?php else: ?>
        <p class="text-center">Cart is empty.</p>
        <div class="text-center"><a href="index.php" class="btn btn-primary">Shop Now</a></div>
    <?php endif; ?>
</div>
</body>
</html>
