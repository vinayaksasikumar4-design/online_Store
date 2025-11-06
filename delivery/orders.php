<?php
include '../includes/config.php';
include '../includes/functions.php';
if(!is_delivery()) redirect('../auth/login.php');

// Fetch pending or shipped orders
$orders = $conn->query("SELECT o.*, u.name as customer_name FROM orders o JOIN users u ON o.user_id=u.id WHERE o.status IN ('Confirmed','Shipped')")->fetchAll(PDO::FETCH_ASSOC);

// Update Status
if(isset($_GET['update'])){
    $order_id = $_GET['update'];
    $status = $_GET['status'];
    $conn->prepare("UPDATE orders SET status=? WHERE id=?")->execute([$status,$order_id]);
    redirect('orders.php');
}
?>

<h2>Assigned Orders</h2>
<table>
<tr><th>Order ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Action</th></tr>
<?php foreach($orders as $o): ?>
<tr>
<td><?= $o['id'] ?></td>
<td><?= $o['customer_name'] ?></td>
<td><?= $o['total'] ?></td>
<td><?= $o['status'] ?></td>
<td>
    <?php if($o['status']=='Confirmed'): ?>
        <a href="?update=<?= $o['id'] ?>&status=Shipped">Mark Shipped</a>
    <?php elseif($o['status']=='Shipped'): ?>
        <a href="?update=<?= $o['id'] ?>&status=Delivered">Mark Delivered</a>
    <?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</table>
