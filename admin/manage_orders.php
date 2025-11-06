<?php
session_start();
include '../includes/config.php';
include '../includes/functions.php';

// Ensure admin is logged in
if(!is_logged_in() || !is_admin()){
    header("Location: ../auth/login.php");
    exit;
}

// Handle status update
if(isset($_POST['update_status'])){
    $order_id = intval($_POST['order_id']);
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->execute([$status, $order_id]);
    $success = "Order #$order_id status updated to $status.";
}

// Fetch all orders with customer name and payment method
$stmt = $conn->prepare("
    SELECT o.id, o.order_date, o.total, o.status, o.payment_method, u.name AS customer_name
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
    <title>Manage Orders - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background:#f4f4f4;
            margin:0; padding:0;
        }
        .sidebar {
            width:220px;
            height:100vh;
            background:#007bff;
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
            background:#0056b3;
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
            background:#007bff;
            color:white;
        }
        tr:hover {background:#f1f1f1;}
        select, button {
            padding:5px 10px;
            font-size:14px;
        }
        button {
            background:#007bff;
            color:white;
            border:none;
            border-radius:4px;
            cursor:pointer;
        }
        button:hover {
            background:#0056b3;
        }
        .success-msg {color:green; font-weight:bold; margin-bottom:10px;}
    </style>
</head>
<body>

<div class="sidebar">
    <h2 style="text-align:center;">Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="manage_categories.php">Manage Categories</a>
    <a href="manage_products.php">Manage Products</a>
    <a href="manage_orders.php">Manage Orders</a>
    <a href="../index.php" style="color:#ffcccc;">Logout</a>
</div>

<div class="content">
    <h1>Manage Orders</h1>

    <?php if(isset($success)) echo "<p class='success-msg'>$success</p>"; ?>

    <?php if(count($orders) > 0): ?>
    <table>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Order Date</th>
            <th>Total (₹)</th>
            <th>Payment Method</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php foreach($orders as $order): ?>
        <tr>
            <td><?= $order['id'] ?></td>
            <td><?= htmlspecialchars($order['customer_name']) ?></td>
            <td><?= $order['order_date'] ?></td>
            <td><?= number_format($order['total'],2) ?></td>
            <td><?= htmlspecialchars(ucfirst($order['payment_method'])) ?></td>
            <td><?= ucfirst($order['status']) ?></td>
            <td>
                <form method="POST" style="display:inline-block;">
                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                    <select name="status" required>
                        <option value="Pending" <?= $order['status']=='Pending'?'selected':'' ?>>Pending</option>
                        <option value="Confirmed" <?= $order['status']=='Confirmed'?'selected':'' ?>>Confirmed</option>
                        <option value="Shipped" <?= $order['status']=='Shipped'?'selected':'' ?>>Shipped</option>
                        <option value="Delivered" <?= $order['status']=='Delivered'?'selected':'' ?>>Delivered</option>
                    </select>
                    <button type="submit" name="update_status">Update</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php else: ?>
        <p>No orders found.</p>
    <?php endif; ?>
</div>

</body>
</html>
