<?php
session_start();
require 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = md5($_POST['password']);
    $role     = $_POST['role']; // user or admin

    if ($role === 'admin') {
        $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ? AND password = ?");
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
    }

    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows === 1) {
        $user = $res->fetch_assoc();

        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'address' => $user['address'],
            'city' => $user['city'],
            'street' => $user['street'],
            'role' => $role
        ];

        // Redirect based on role
        if ($role === 'admin') {
            header("Location: admin_dashboard.php"); // You can create this page separately
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Amazon E-Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f5f5f5;
            font-family: 'Roboto', sans-serif;
        }
        .navbar-custom {
            background-color: #232f3e;
            padding: 1rem;
        }
        .navbar-custom h1 {
            color: #fff;
            font-size: 1.8rem;
            margin: 0;
        }
        .login-box {
            max-width: 400px;
            margin: 60px auto;
            padding: 2rem;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
        .btn-amazon {
            background-color: #ffa41c;
            border: none;
            color: black;
        }
        .btn-amazon:hover {
            background-color: #ff9900;
        }
        .form-label {
            font-weight: 500;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar-custom d-flex justify-content-between align-items-center">
    <h1>Amazon</h1>
    <div>
        <a href="index.php" class="btn btn-light">🏠 Home</a>
    </div>
</div>

<!-- Login Form -->
<div class="login-box">
    <h3 class="text-center mb-4">Sign In</h3>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <div class="mb-3">
            <label class="form-label">Username</label>
            <input name="username" class="form-control" placeholder="Enter username" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input name="password" type="password" class="form-control" placeholder="Enter password" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Login As</label><br>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="role" id="roleUser" value="user" checked>
                <label class="form-check-label" for="roleUser">User</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="role" id="roleAdmin" value="admin">
                <label class="form-check-label" for="roleAdmin">Admin</label>
            </div>
        </div>

        <button class="btn btn-amazon w-100 mb-3" type="submit">Sign In</button>
    </form>
</div>

</body>
</html>


