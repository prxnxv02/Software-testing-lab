<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = $_POST['name'];
    $pass    = md5($_POST['password']); // Hashing password using MD5
    $address = $_POST['address'];
    $city    = $_POST['city'];
    $street  = $_POST['street'];
    $role    = $_POST['role']; // 'user' or 'admin'

    if ($role === 'admin') {
        $email = $name . "@admin.com"; // Placeholder email

        // Check if email already exists in 'admins'
        $checkStmt = $conn->prepare("SELECT * FROM admins WHERE email = ?");
        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();
        $result = $checkStmt->get_result();

        if ($result->num_rows > 0) {
            echo "This admin email already exists. Choose a different name.";
            exit; // Stop further execution
        } else {
            // Proceed to insert
            $stmt = $conn->prepare("INSERT INTO admins (username, email, password, address, city, street) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $name, $email, $pass, $address, $city, $street);

            if ($stmt->execute()) {
                header("Location: login.php");
                exit;
            } else {
                echo "Admin registration failed.";
            }
        }
    } else {
        // Proceed to insert for user
        $stmt = $conn->prepare("INSERT INTO users (username, password, address, city, street) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $pass, $address, $city, $street);

        if ($stmt->execute()) {
            header("Location: login.php");
            exit;
        } else {
            echo "User registration failed.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register | Amazon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f3f3f3;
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

        .register-box {
            max-width: 500px;
            margin: 60px auto;
            padding: 30px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
        }

        .btn-amazon {
            background-color: #ffa41c;
            border: none;
            color: black;
            font-weight: 500;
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
            <a href="login.php" class="btn btn-warning">Sign In</a>
        </div>
    </div>

    <!-- Register Form -->
    <div class="register-box">
        <h2 class="mb-4 text-center">Create account</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Your Name</label>
                <input type="text" name="name" class="form-control" placeholder="First and last name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="At least 6 characters" minlength="6" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" placeholder="House number, street, etc." required>
            </div>
            <div class="mb-3">
                <label class="form-label">City</label>
                <input type="text" name="city" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Street</label>
                <input type="text" name="street" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Register As</label><br>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="role" id="roleUser" value="user" checked>
                    <label class="form-check-label" for="roleUser">User</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="role" id="roleAdmin" value="admin">
                    <label class="form-check-label" for="roleAdmin">Admin</label>
                </div>
            </div>
            <button class="btn btn-amazon w-100" type="submit">Create your Amazon account</button>
        </form>

        <div class="mt-3 text-center">
            Already have an account? <a href="login.php">Sign in</a>
        </div>
    </div>

</body>

</html>