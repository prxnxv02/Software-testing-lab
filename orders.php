<?php
session_start();
require 'config.php';

// Redirect to login if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$orders = $conn->query("SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Orders | E-Shop</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        .navbar-custom {
            background-color: #232f3e;
            padding: 1rem;
        }
        .navbar-custom h1 {
            color: #fff;
            font-size: 1.8rem;
            margin: 0;
        }
        .navbar-custom .btn {
            margin-left: 10px;
        }
        .order-card {
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .list-group-item img {
            height: 50px;
            object-fit: contain;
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
        <a href="profile.php" class="btn btn-info">👤 Profile</a>
        <?php if (isset($_SESSION['user'])): ?>
            <span class="text-white mx-2">Welcome, <?= $_SESSION['user']['username'] ?></span>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        <?php endif; ?>
    </div>
</div>

<div class="container my-5">
    <h2 class="text-center mb-4">My Orders</h2>

    <?php if ($orders && $orders->num_rows > 0): ?>
        <?php while ($order = $orders->fetch_assoc()):
            if ($order['status'] === 'cancelled') continue;
            $arrival_date = date('Y-m-d', strtotime($order['created_at'] . ' +2 days'));
        ?>
        <div class="card mb-4 order-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <strong>Order #<?= $order['id'] ?></strong><br>
                    <small class="text-muted">Placed on <?= $order['created_at'] ?> — Arriving by <?= $arrival_date ?></small>
                </div>
                <form action="cancel_order.php" method="POST" onsubmit="return confirm('Cancel the entire order?');">
                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-danger">Cancel Order</button>
                </form>
            </div>

            <ul class="list-group list-group-flush">
                <?php
                $items = $conn->query("SELECT * FROM order_items WHERE order_id = {$order['id']}");
                $order_total = 0;
                while ($item = $items->fetch_assoc()):
                    if ($item['status'] === 'cancelled') continue;
                    $subtotal = $item['price'] * $item['quantity'];
                    $order_total += $subtotal;
                ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="">
                        <span class="ms-3"><?= htmlspecialchars($item['product_name']) ?> (x<?= $item['quantity'] ?>)</span>
                    </div>
                    <div>
                        ₹<?= number_format($subtotal, 2) ?>
                        <form action="cancel_item.php" method="POST" class="d-inline ms-3" onsubmit="return confirm('Cancel this item?');">
                            <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
                            <button class="btn btn-sm btn-outline-danger">Cancel Item</button>
                        </form>
                    </div>
                </li>
                <?php endwhile; ?>
                <li class="list-group-item text-end fw-bold">Total: ₹<?= number_format($order_total, 2) ?></li>
            </ul>
        </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p class="text-center text-muted">You have no orders yet.</p>
        <div class="text-center">
            <a href="index.php" class="btn btn-primary">Start Shopping</a>
        </div>
    <?php endif; ?>
</div>
</body>
</html>
