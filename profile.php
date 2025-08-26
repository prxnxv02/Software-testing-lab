<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

require 'config.php';
$user_id = $_SESSION['user']['id'];

// Update address
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = $_POST['address'];
    $city = $_POST['city'];
    $street = $_POST['street'];

    $stmt = $conn->prepare("UPDATE users SET address = ?, city = ?, street = ? WHERE id = ?");
    $stmt->bind_param("sssi", $address, $city, $street, $user_id);
    $stmt->execute();

    $_SESSION['user']['address'] = $address;
    $_SESSION['user']['city'] = $city;
    $_SESSION['user']['street'] = $street;

    $message = "Profile updated successfully.";
}

// Fetch current user info
$stmt = $conn->prepare("SELECT username, address, city, street FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile | Amazon E-Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Roboto', sans-serif; }
        .navbar-custom { background-color: #232f3e; padding: 1rem; }
        .navbar-custom h1 { color: #fff; font-size: 1.8rem; margin: 0; }
        .container { max-width: 600px; margin: 50px auto; background: #fff; padding: 2rem; border-radius: 8px; box-shadow: 0 6px 16px rgba(0,0,0,0.1); }
        .btn-amazon { background-color: #ffa41c; border: none; color: black; }
        .btn-amazon:hover { background-color: #ff9900; }
    </style>
</head>
<body>
<div class="navbar-custom d-flex justify-content-between align-items-center">
    <h1>Amazon</h1>
    <div>
        <a href="index.php" class="btn btn-light">🏠 Home</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</div>

<div class="container">
    <h2 class="mb-4">My Profile</h2>

    <?php if (!empty($message)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" disabled>
        </div>
        <div class="mb-3">
            <label class="form-label">Address</label>
            <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($user['address']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">City</label>
            <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($user['city']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Street</label>
            <input type="text" name="street" class="form-control" value="<?= htmlspecialchars($user['street']) ?>" required>
        </div>
        <button class="btn btn-amazon">Update Profile</button>
    </form>
</div>
</body>
</html>
