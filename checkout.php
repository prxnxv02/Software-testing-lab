<?php
session_start();

// Ensure user is logged in
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout | E-Shop</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        .qr {
            max-width: 300px;
            margin: auto;
            display: block;
        }
    </style>
</head>
<body>
<div class="container my-5">
    <h2 class="text-center mb-4">Payment</h2>

    <?php if (!empty($_SESSION['cart'])): ?>
        <?php 
            $total = 0;
            foreach ($_SESSION['cart'] as $item) {
                $total += $item['price'] * $item['qty'];
            }
        ?>

        <div class="text-center mb-4">
            <p class="lead">Scan the QR Code below to complete your payment of:</p>
            <h3 class="text-success">₹<?= number_format($total, 2) ?></h3>
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=upi://pay?pa=merchant@upi&pn=E-Shop&am=<?= number_format($total, 2) ?>" alt="QR Code" class="qr mb-4">
            <p class="text-muted">*This is a sample QR code for demonstration purposes.</p>
        </div>

        <form method="POST" action="order_success.php" class="text-center">
            <button type="submit" name="confirm_payment" class="btn btn-primary">I Have Paid</button>
            <a href="index.php" class="btn btn-secondary ms-2">Back to Home</a>
        </form>

    <?php else: ?>
        <p class="text-center text-danger">Cart is empty. Please add products first.</p>
        <div class="text-center"><a href="index.php" class="btn btn-primary">Shop Now</a></div>
    <?php endif; ?>
</div>
</body>
</html>
