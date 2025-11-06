<?php
session_start();
include '../includes/config.php';
include '../includes/functions.php';

// Ensure customer is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$order_id = intval($_GET['id']);

// Handle delete request
if(isset($_POST['delete_order'])){
    // Delete the order and its items (order_items should be linked with ON DELETE CASCADE)
    $stmt = $conn->prepare("DELETE FROM orders WHERE id=? AND user_id=?");
    $stmt->execute([$order_id, $user_id]);
    
    // Redirect to orders list after deletion
    header("Location: orders.php?msg=deleted");
    exit;
}

// Fetch order details
$stmt = $conn->prepare("SELECT * FROM orders WHERE id=? AND user_id=?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$order){
    die("Order not found or access denied.");
}

// Fetch products in the order
$stmt_items = $conn->prepare("
    SELECT oi.quantity, oi.price, p.name
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id=?
");
$stmt_items->execute([$order_id]);
$items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Details - Online Store</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {font-family: Arial, sans-serif; background:#f8f9fa; margin:0; padding:0;}
        .container {max-width:700px; margin:50px auto; background:white; padding:30px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
        h2 {text-align:center; color:#333;}
        table {width:100%; border-collapse: collapse; margin-top:20px;}
        th, td {padding:12px; border-bottom:1px solid #ddd; text-align:center;}
        th {background:#007bff; color:white;}
        tr:hover {background:#f1f1f1;}
        .nav {margin-bottom:20px; text-align:center;}
        .nav a {margin:0 10px; color:#007bff; text-decoration:none; font-weight:bold;}
        .nav a:hover {text-decoration:underline;}
        .delete-btn {background:red; color:white; padding:10px 15px; border:none; border-radius:5px; cursor:pointer; margin-top:15px;}
        .delete-btn:hover {background:#cc0000;}
    </style>
</head>
<body>

<div class="container">
    <h2>Order #<?= $order['id'] ?> Details</h2>

    <div class="nav">
        <a href="dashboard.php">Home</a> |
        <a href="browse_products.php">Products</a> |
        <a href="cart.php">Cart</a> |
        <a href="orders.php">Orders</a> |
        <a href="profile.php">Profile</a> |
        <a href="../auth/logout.php" style="color:red;">Logout</a>
    </div>

    <p><strong>Order Date:</strong> <?= $order['order_date'] ?></p>
    <p><strong>Status:</strong> <?= ucfirst($order['status']) ?></p>
    <p><strong>Total:</strong> ₹<?= number_format($order['total'], 2) ?></p>

    <!-- Delete Order Form -->
    <form method="POST" onsubmit="return confirm('Are you sure you want to delete this order?');">
        <button type="submit" name="delete_order" class="delete-btn">Delete Order</button>
    </form>

    <?php if(count($items) > 0): ?>
        <table>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price (each)</th>
                <th>Subtotal</th>
            </tr>
            <?php foreach($items as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td>₹<?= number_format($item['price'],2) ?></td>
                    <td>₹<?= number_format($item['quantity'] * $item['price'],2) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No products found in this order.</p>
    <?php endif; ?>
</div>

</body>
</html>
