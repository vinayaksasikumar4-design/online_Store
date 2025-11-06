<?php
session_start();
include '../includes/config.php';
include '../includes/functions.php';

// Redirect if not logged in or not customer
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch orders for this customer
$stmt = $conn->prepare("
    SELECT o.id AS order_id, o.order_date, o.total, o.status
    FROM orders o
    WHERE o.user_id = ?
    ORDER BY o.order_date DESC
");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders - Online Store</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {font-family: Arial, sans-serif; background:#f8f9fa; margin:0; padding:0;}
        .container {max-width: 900px; margin:50px auto; background:white; padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
        h2 {text-align:center; color:#333;}
        table {width:100%; border-collapse: collapse; margin-top:20px;}
        th, td {padding:12px; border-bottom:1px solid #ddd; text-align:center;}
        th {background:#007bff; color:white;}
        tr:hover {background:#f1f1f1;}
        .btn {padding:8px 15px; border:none; border-radius:5px; background:#007bff; color:white; text-decoration:none;}
        .btn:hover {background:#0056b3;}
        .nav {margin-bottom:20px; text-align:center;}
        .nav a {margin:0 10px; color:#007bff; text-decoration:none; font-weight:bold;}
        .nav a:hover {text-decoration:underline;}
    </style>
</head>
<body>

<div class="container">
    <h2>My Orders</h2>

    <div class="nav">
        <a href="dashboard.php">Home</a> |
        <a href="browse_products.php">Products</a> |
        <a href="cart.php">Cart</a> |
        <a href="orders.php" style="color:green;">Orders</a> |
        <a href="profile.php">Profile</a> |
        <a href="../auth/logout.php" style="color:red;">Logout</a>
    </div>

    <?php if(count($orders) > 0): ?>
        <table>
            <tr>
                <th>Order ID</th>
                <th>Date</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php foreach($orders as $order): ?>
                <tr>
                    <td>#<?= htmlspecialchars($order['order_id']) ?></td>
                    <td><?= htmlspecialchars($order['order_date']) ?></td>
                    <td>₹<?= number_format($order['total'], 2) ?></td>
                    <td><?= ucfirst($order['status']) ?></td>
                    <td>
                        <a href="order_details.php?id=<?= $order['order_id'] ?>" class="btn">View Details</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p style="text-align:center; color:#555;">You have no orders yet.</p>
    <?php endif; ?>

</div>
</body>
</html>
