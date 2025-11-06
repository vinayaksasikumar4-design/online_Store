<?php
session_start();
include '../includes/config.php';
include '../includes/functions.php';

// Ensure customer is logged in
if(!is_logged_in() || !is_customer()){
    header("Location: ../auth/login.php");
    exit;
}

// Get product ID
$product_id = intval($_GET['id'] ?? 0);
if($product_id <= 0){
    die("Invalid product ID.");
}

// Fetch product details
$stmt = $conn->prepare("SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON p.category_id=c.id WHERE p.id=?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$product){
    die("Product not found.");
}

// Handle Add to Cart
if(isset($_POST['add_to_cart'])){
    $quantity = max(1, intval($_POST['quantity']));
    $user_id = $_SESSION['user_id'];

    // Add to cart (simplified, you can extend to check if already in cart)
    $stmt = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)
                            ON DUPLICATE KEY UPDATE quantity = quantity + ?");
    $stmt->execute([$user_id, $product_id, $quantity, $quantity]);
    $success = "Product added to cart!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($product['name']); ?> - Details</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:0;}
        .sidebar {
            width:220px; height:100vh; background:#007bff; color:white; position:fixed; top:0; left:0; padding-top:50px;
        }
        .sidebar a {display:block; color:white; padding:15px 20px; text-decoration:none; font-size:16px;}
        .sidebar a:hover {background:#0056b3;}
        .content {margin-left:220px; padding:30px; background:#f4f4f4;}
        .product-details {background:white; padding:20px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1);}
        .product-details img {width:100%; max-width:400px; height:auto; object-fit:cover; border-radius:10px;}
        .product-details h2 {margin-top:0; color:#333;}
        .product-details p {margin:10px 0;}
        .product-details .price {color:#007bff; font-weight:bold; font-size:18px;}
        .product-details form {margin-top:15px;}
        .product-details input[type="number"] {width:60px; padding:5px; margin-right:10px;}
        .product-details button {padding:8px 15px; background:#28a745; color:white; border:none; border-radius:5px; cursor:pointer;}
        .product-details button:hover {background:#218838;}
        .message {color:green; margin-top:10px;}
    </style>
</head>
<body>

<div class="sidebar">
    <h2 style="text-align:center;">Customer</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="browse_products.php">Categories</a>
    <a href="cart.php">Cart</a>
    <a href="orders.php">Orders</a>
    <a href="profile.php">Profile</a>
    <a href="../auth/logout.php" style="color:#ffcccc;">Logout</a>
</div>

<div class="content">
    <div class="product-details">
        <img src="../assets/images/<?= htmlspecialchars($product['image'] ?? 'default.jpg'); ?>" alt="<?= htmlspecialchars($product['name']); ?>">
        <h2><?= htmlspecialchars($product['name']); ?></h2>
        <p class="price">Price: ₹<?= number_format($product['price'], 2); ?></p>
        <p><strong>Category:</strong> <?= htmlspecialchars($product['category_name']); ?></p>
        <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($product['description'])); ?></p>
        
        <form method="POST" action="">
            <label>Quantity:</label>
            <input type="number" name="quantity" value="1" min="1">
            <button type="submit" name="add_to_cart">Add to Cart</button>
        </form>

        <?php if(isset($success)) echo "<p class='message'>$success</p>"; ?>
    </div>
</div>

</body>
</html>
