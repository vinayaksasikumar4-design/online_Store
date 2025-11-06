<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
include '../includes/config.php';
include '../includes/functions.php';

if(!is_admin()) redirect('/online_store/auth/login.php');


// Fetch some stats
$total_categories = $conn->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$total_products = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
$total_orders = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_customers = $conn->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Online Store</title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        body {font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:0;}
        .container {max-width: 1000px; margin:30px auto; background:white; padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
        h1 {text-align:center; color:#333;}
        .stats {display:flex; justify-content:space-around; margin-top:30px;}
        .card {background:#fafafa; padding:20px; border-radius:8px; width:22%; text-align:center; box-shadow:0 0 5px rgba(0,0,0,0.1);}
        .card h2 {color:#28a745; margin:10px 0;}
        .card p {color:#555;}
        .nav {margin-top:30px; display:flex; justify-content:space-around;}
        .nav a {text-decoration:none; padding:10px 20px; background:#007bff; color:white; border-radius:5px;}
        .nav a:hover {background:#0056b3;}
        .logout {text-align:right; margin-top:-50px;}
        .logout a {text-decoration:none; color:red; font-weight:bold;}
    </style>
</head>
<body>
    <div class="container">
        <div class="logout">
            <a href="../auth/logout.php">Logout</a>
        </div>
        <h1>Admin Dashboard</h1>

        <div class="stats">
            <div class="card">
                <h2><?= $total_categories ?></h2>
                <p>Total Categories</p>
            </div>
            <div class="card">
                <h2><?= $total_products ?></h2>
                <p>Total Products</p>
            </div>
            <div class="card">
                <h2><?= $total_orders ?></h2>
                <p>Total Orders</p>
            </div>
            <div class="card">
                <h2><?= $total_customers ?></h2>
                <p>Total Customers</p>
            </div>
        </div>

        <div class="nav">
            <a href="manage_categories.php">Manage Categories</a>
            <a href="manage_products.php">Manage Products</a>
            <a href="manage_orders.php">Manage Orders</a>
            <a href="reports.php">View Reports</a>
        </div>
    </div>
</body>
</html>
