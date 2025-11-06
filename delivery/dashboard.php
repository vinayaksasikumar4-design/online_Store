<?php
session_start();
include '../includes/config.php';
include '../includes/functions.php';

// Ensure delivery staff is logged in
if(!is_logged_in() || !is_delivery()){
    header("Location: ../auth/login.php");
    exit;
}

// Fetch all orders
$stmt = $conn->prepare("
    SELECT o.id, o.order_date, o.total, o.status, u.name AS customer_name
    FROM orders o
    JOIN users u ON o.user_id = u.id
    ORDER BY o.order_date DESC
");
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delivery Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background:#f4f4f4;
            margin:0; 
            padding:0;
        }
        .sidebar {
            width:220px;
            height:100vh;
            background:#28a745;
            color:white;
            position:fixed;
            top:0;
            left:0;
            padding-top:50px;
        }
        .sidebar a {
            display:block;
            color:white;
            padding:15px 20px;
            text-decoration:none;
            font-size:16px;
        }
        .sidebar a:hover {
            background:#218838;
        }
        .content {
            margin-left:220px;
            padding:40px;
        }
        h1 {color:#333;}
        table {
            width:100%;
            border-collapse: collapse;
            margin-top:20px;
            background:white;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding:12px;
            border-bottom:1px solid #ddd;
            text-align:center;
        }
        th {
            background:#28a745;
            color:white;
        }
        tr:hover {background:#f1f1f1;}
        select, button {
            padding:5px 10px;
            font-size:14px;
        }
        button {
            background:#28a745;
            color:white;
            border:none;
            border-radius:4px;
            cursor:pointer;
        }
        button:hover {
            background:#218838;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2 style="text-align:center;">Delivery Staff</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="../auth/logout.php" style="color:#ffcccc;">Logout</a>
</div>

<div class="content">
    <h1>All Customer Orders</h1>

    <?php if(count($orders) > 0): ?>
    <table>
        <tr>
            <th>Order ID</th>
            <th>Customer Name</th>
            <th>Order Date</th>
            <th>Total (₹)</th>
            <th>Status</th>
        </tr>
        <?php foreach($orders as $order): ?>
        <tr>
            <td><?= $order['id'] ?></td>
            <td><?= htmlspecialchars($order['customer_name']) ?></td>
            <td><?= $order['order_date'] ?></td>
            <td><?= number_format($order['total'], 2) ?></td>
            <td><?= ucfirst($order['status']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php else: ?>
        <p>No orders found.</p>
    <?php endif; ?>
</div>

</body>
</html>
