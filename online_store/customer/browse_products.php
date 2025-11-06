<?php
session_start();
include '../includes/config.php';
include '../includes/functions.php';

// Ensure customer is logged in
if(!is_logged_in() || !is_customer()){
    header("Location: ../auth/login.php");
    exit;
}

// Get category ID from URL if available
$category_id = isset($_GET['category']) ? intval($_GET['category']) : 0;

if ($category_id > 0) {
    // Fetch selected category info
    $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$category_id]);
    $selected_category = $stmt->fetch(PDO::FETCH_ASSOC);

    // Fetch products under this category
    $stmt = $conn->prepare("SELECT * FROM products WHERE category_id = ?");
    $stmt->execute([$category_id]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    // Fetch all categories if no category is selected
    $stmt = $conn->prepare("SELECT * FROM categories ORDER BY name ASC");
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Categories - Online Store</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {font-family: Arial, sans-serif; background:#f4f4f4; margin:0; padding:0;}
        .sidebar {
            width:220px; height:100vh; background:#007bff; color:white; position:fixed; top:0; left:0; padding-top:50px;
        }
        .sidebar a {display:block; color:white; padding:15px 20px; text-decoration:none; font-size:16px;}
        .sidebar a:hover {background:#0056b3;}
        .content {margin-left:220px; padding:30px;}
        h1 {color:#333; margin-bottom:20px;}

        .categories, .products {
            display:grid;
            grid-template-columns:repeat(auto-fill, minmax(200px, 1fr));
            gap:20px;
        }

        .category-card, .product-card {
            background:white;
            border-radius:10px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
            overflow:hidden;
            text-align:center;
            transition:0.3s;
        }

        .category-card:hover, .product-card:hover {
            transform:translateY(-5px);
            box-shadow:0 4px 12px rgba(0,0,0,0.2);
        }

        .category-card img, .product-card img {
            width:100%;
            height:150px;
            object-fit:cover;
        }

        .category-card h3, .product-card h3 {
            margin:10px 0;
            color:#333;
        }

        .category-card a, .product-card a {
            display:inline-block;
            margin-bottom:15px;
            background:#007bff;
            color:white;
            padding:8px 15px;
            border-radius:5px;
            text-decoration:none;
        }

        .category-card a:hover, .product-card a:hover {background:#0056b3;}

        .back-btn {
            background:#6c757d;
            color:white;
            padding:8px 15px;
            border-radius:5px;
            text-decoration:none;
            display:inline-block;
            margin-bottom:20px;
        }
        .back-btn:hover {background:#5a6268;}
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
    <?php if ($category_id > 0 && $selected_category): ?>
        <a href="browse_products.php" class="back-btn">← Back to Categories</a>
        <h1>Products in “<?= htmlspecialchars($selected_category['name']); ?>”</h1>

        <div class="products">
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $p): ?>
                    <div class="product-card">
                        <a href="products_details.php?id=<?= $p['id']; ?>">
                            <img src="../assets/images/<?= htmlspecialchars($p['image'] ?? 'default.jpg'); ?>" alt="<?= htmlspecialchars($p['name']); ?>">
                        </a>
                        <h3><?= htmlspecialchars($p['name']); ?></h3>
                        <p style="color:#007bff; font-weight:bold;">₹<?= number_format($p['price'], 2); ?></p>
                        <a href="products_details.php?id=<?= $p['id']; ?>">View Details</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No products found in this category.</p>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <h1>Available Categories</h1>
        <div class="categories">
            <?php if(count($categories) > 0): ?>
                <?php foreach($categories as $cat): ?>
                    <div class="category-card">
                        <img src="../assets/images/categories/<?= htmlspecialchars($cat['image'] ?? 'default.jpg'); ?>" alt="<?= htmlspecialchars($cat['name']); ?>">
                        <h3><?= htmlspecialchars($cat['name']); ?></h3>
                        <a href="browse_products.php?category=<?= $cat['id']; ?>">View Products</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No categories found.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
