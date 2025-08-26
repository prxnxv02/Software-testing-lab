<?php
session_start();
require 'config.php';
$uid = $_SESSION['user_id'];
$city = $_POST['city'];
$street = $_POST['street'];
$conn->query("UPDATE users SET city='$city', street='$street' WHERE id=$uid");
header("Location: index.php");
