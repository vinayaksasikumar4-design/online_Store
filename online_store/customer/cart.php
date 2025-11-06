<?php
include '../includes/config.php';
include '../includes/functions.php';
if(!is_customer()) redirect('../auth/login.php');

$user_id = $_SESSION['user_id'];

// Remove item
if(isset($_GET['remove'])){
    $conn->prepare("DELETE FROM cart WHERE id=? AND user_id=?")->execute([$_GET['remove'],$user_id]);
    header("Location: cart.php");
    exit;
}

// Place single item order with payment
if(isset($_POST['buy_single'])) {
    $cart_id = $_POST['cart_id'];
    $payment_method = $_POST['payment_method'];

    $stmt = $conn->prepare("SELECT c.id as cart_id, p.* , c.quantity 
                            FROM cart c 
                            JOIN products p ON c.product_id=p.id 
                            WHERE c.id=? AND c.user_id=?");
    $stmt->execute([$cart_id,$user_id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if($item){
        if($item['stock'] < $item['quantity']){
            echo "<p style='color:red; font-weight:bold;'>Sorry, '{$item['name']}' is out of stock or insufficient quantity.</p>";
        } else {
            $total = $item['price'] * $item['quantity'];
            $conn->prepare("INSERT INTO orders (user_id,total,status,payment_method) VALUES (?,?,?,?)")
                 ->execute([$user_id,$total,'Pending',$payment_method]);
            $order_id = $conn->lastInsertId();

            $conn->prepare("INSERT INTO order_items (order_id,product_id,quantity,price) VALUES (?,?,?,?)")
                 ->execute([$order_id,$item['id'],$item['quantity'],$item['price']]);

            $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?")
                 ->execute([$item['quantity'],$item['id'],$item['quantity']]);

            $conn->prepare("DELETE FROM cart WHERE id=? AND user_id=?")->execute([$cart_id,$user_id]);

            header("Location: cart.php");
            exit;
        }
    }
}

// Fetch cart items
$cart = $conn->query("
    SELECT c.id as cart_id, p.*, c.quantity 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = $user_id
")->fetchAll(PDO::FETCH_ASSOC);

// Calculate total
$total = 0;
$total_items = 0;
foreach($cart as $item){
    $total += $item['price'] * $item['quantity'];
    $total_items += $item['quantity'];
}

// Checkout all
if(isset($_POST['checkout'])){
    $payment_method = $_POST['payment_method_all'];
    if($total_items == 0){
        echo "<p style='color:red; font-weight:bold;'>Your cart is empty!</p>";
    } else {
        $out_of_stock = [];
        foreach($cart as $item){
            $stmt = $conn->prepare("SELECT stock FROM products WHERE id=?");
            $stmt->execute([$item['id']]);
            $prod = $stmt->fetch(PDO::FETCH_ASSOC);
            if($prod['stock'] < $item['quantity']){
                $out_of_stock[] = $item['name'];
            }
        }

        if(count($out_of_stock) > 0){
            echo "<p style='color:red; font-weight:bold;'>Sorry, out of stock:<br>" . implode(', ', $out_of_stock) . "</p>";
        } else {
            $conn->prepare("INSERT INTO orders (user_id,total,status,payment_method) VALUES (?,?,?,?)")
                 ->execute([$user_id,$total,'Pending',$payment_method]);
            $order_id = $conn->lastInsertId();

            foreach($cart as $item){
                $conn->prepare("INSERT INTO order_items (order_id,product_id,quantity,price) VALUES (?,?,?,?)")
                     ->execute([$order_id,$item['id'],$item['quantity'],$item['price']]);
                $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?")
                     ->execute([$item['quantity'],$item['id'],$item['quantity']]);
            }

            $conn->prepare("DELETE FROM cart WHERE user_id=?")->execute([$user_id]);
            header("Location: cart.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Shopping Cart</title>
<style>
body { font-family: "Poppins", sans-serif; background: #f7f9fc; color: #333; display: flex; flex-direction: column; align-items: center; padding: 40px; }
h2 { background: #4a90e2; color: white; padding: 12px 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
.cart-info { margin-top: 15px; font-weight: bold; font-size: 16px; }
table { margin-top: 20px; border-collapse: collapse; width: 80%; max-width: 800px; background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-radius: 10px; overflow: hidden; }
th, td { padding: 12px 15px; border-bottom: 1px solid #ddd; text-align: center; }
th { background: #4a90e2; color: white; }
tr:hover { background: #f1f5ff; }
a.remove-btn, a.buy-btn { text-decoration: none; color: white; padding: 5px 10px; border-radius: 5px; transition: background 0.3s; }
a.remove-btn { background: #e74c3c; }
a.remove-btn:hover { background: #c0392b; }
a.buy-btn { background: #28a745; }
a.buy-btn:hover { background: #218838; }
button { background: #4a90e2; color: white; border: none; padding: 12px 25px; border-radius: 6px; cursor: pointer; font-weight: 600; transition: background 0.3s; }
button:hover { background: #357ABD; }
.total-row td { font-weight: bold; font-size: 16px; }
.payment-modal {
    display:none; position:fixed; top:0; left:0; width:100%; height:100%;
    background:rgba(0,0,0,0.5); justify-content:center; align-items:center;
}
.payment-box {
    background:white; padding:30px; border-radius:10px; text-align:center; width:300px;
}
.payment-box h3 { margin-bottom:20px; }
.payment-box select { width:100%; padding:10px; margin-bottom:15px; }
@media screen and (max-width: 600px){ 
    table, th, td { font-size: 14px; padding: 8px; } 
    button, a.remove-btn, a.buy-btn { width: 100%; margin-top:5px; display:block; text-align:center; }
}
</style>
<script>
function openPaymentModal(cartId){
    document.getElementById('cart_id').value = cartId;
    document.getElementById('paymentModal').style.display = 'flex';
}
function closePaymentModal(){
    document.getElementById('paymentModal').style.display = 'none';
}
</script>
</head>
<body>

<h2>Shopping Cart</h2>
<div style="margin-bottom: 15px;">
    <a href="dashboard.php" style="text-decoration:none; background:#6c757d; color:white; padding:10px 20px; border-radius:6px; font-weight:bold;">Home</a>
</div>

<div class="cart-info">
    Total Items: <?= $total_items ?> | Total Price: ₹<?= number_format($total,2) ?>
</div>

<?php if(count($cart) == 0): ?>
    <p>Your cart is empty.</p>
<?php else: ?>
<table>
<tr><th>Name</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Action</th></tr>
<?php foreach($cart as $c): $subtotal = $c['price'] * $c['quantity']; ?>
<tr>
<td><?= htmlspecialchars($c['name']) ?></td>
<td>₹<?= number_format($c['price'],2) ?></td>
<td><?= $c['quantity'] ?></td>
<td>₹<?= number_format($subtotal,2) ?></td>
<td>
    <div style="display:flex; justify-content:center; gap:10px; flex-wrap:wrap;">
        <a href="?remove=<?= $c['cart_id'] ?>" class="remove-btn" onclick="return confirm('Are you sure?')">Remove</a>
        <a href="javascript:void(0)" onclick="openPaymentModal(<?= $c['cart_id'] ?>)" class="buy-btn">Buy Now</a>
    </div>
</td>
</tr>
<?php endforeach; ?>
<tr class="total-row">
<td colspan="3">Total</td>
<td colspan="2">₹<?= number_format($total,2) ?></td>
</tr>
</table>

<!-- Checkout All -->
<form method="POST" style="margin-top:20px;">
    <label style="font-weight:bold;">Select Payment Method:</label>
    <select name="payment_method_all" required>
        <option value="">-- Select --</option>
        <option value="COD">Cash on Delivery</option>
        <option value="UPI">UPI</option>
        <option value="Card">Card Payment</option>
    </select>
    <button name="checkout">Place Order for All</button>
</form>
<?php endif; ?>

<!-- Payment Modal -->
<div id="paymentModal" class="payment-modal">
    <div class="payment-box">
        <h3>Select Payment Method</h3>
        <form method="POST">
            <input type="hidden" name="cart_id" id="cart_id">
            <select name="payment_method" required>
                <option value="">-- Select --</option>
                <option value="COD">Cash on Delivery</option>
                <option value="UPI">UPI</option>
                <option value="Card">Card Payment</option>
            </select>
            <br>
            <button type="submit" name="buy_single">Confirm Purchase</button>
            <br><br>
            <button type="button" onclick="closePaymentModal()" style="background:#6c757d;">Cancel</button>
        </form>
    </div>
</div>

</body>
</html>
