<?php
session_start();
include '../includes/config.php';
include '../includes/functions.php';

// Ensure customer is logged in
if(!is_logged_in() || !is_customer()){
    header("Location: online_store/auth/login.php");
    exit;
}

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Pagination setup
$limit = 6; // products per page
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

// Count total products
if ($search) {
    $countStmt = $conn->prepare("SELECT COUNT(*) FROM products WHERE name LIKE ?");
    $countStmt->execute(['%' . $search . '%']);
} else {
    $countStmt = $conn->prepare("SELECT COUNT(*) FROM products");
    $countStmt->execute();
}
$totalProducts = $countStmt->fetchColumn();
$totalPages = ceil($totalProducts / $limit);

// Fetch products from DB with pagination
if ($search) {
    $stmt = $conn->prepare("
        SELECT p.*, c.name AS category_name 
        FROM products p 
        JOIN categories c ON p.category_id=c.id
        WHERE p.name LIKE ?
        ORDER BY p.name ASC
        LIMIT $limit OFFSET $offset
    ");
    $stmt->execute(['%' . $search . '%']);
} else {
    $stmt = $conn->prepare("
        SELECT p.*, c.name AS category_name 
        FROM products p 
        JOIN categories c ON p.category_id=c.id
        ORDER BY p.name ASC
        LIMIT $limit OFFSET $offset
    ");
    $stmt->execute();
}
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch categories from DB
$stmt_cat = $conn->prepare("SELECT * FROM categories ORDER BY name ASC");
$stmt_cat->execute();
$categories = $stmt_cat->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin:0; 
            padding:0;
            background:#f4f4f4;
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
            padding:30px;
        }
        h1 {color:#333;}
        .search-bar {
            display:flex;
            justify-content:center;
            margin-bottom:30px;
        }
        .search-bar input[type="text"] {
            width:60%;
            padding:10px;
            font-size:16px;
            border:1px solid #ccc;
            border-radius:5px 0 0 5px;
        }
        .search-bar button {
            padding:10px 20px;
            background:#007bff;
            border:none;
            color:white;
            border-radius:0 5px 5px 0;
            cursor:pointer;
        }
        .search-bar button:hover {
            background:#0056b3;
        }

        /* Products Grid */
        .products {
            display:grid;
            grid-template-columns:repeat(auto-fill, minmax(200px, 1fr));
            gap:20px;
            margin-bottom:50px;
        }
        .product-card {
            background:white;
            border-radius:10px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
            overflow:hidden;
            text-align:center;
            transition:0.3s;
        }
        .product-card:hover {
            transform:translateY(-5px);
            box-shadow:0 4px 12px rgba(0,0,0,0.2);
        }
        .product-card img {
            width:100%;
            height:150px;
            object-fit:cover;
        }
        .product-card h3 {
            margin:10px 0;
            color:#333;
        }
        .product-card p.price {
            color:#007bff;
            font-weight:bold;
        }
        .product-card p.category {
            font-size:14px;
            color:#555;
            margin-bottom:10px;
        }

        /* Pagination */
        .pagination {
            text-align:center;
            margin:30px 0;
        }
        .pagination a {
            display:inline-block;
            margin:0 5px;
            padding:8px 14px;
            background:#007bff;
            color:white;
            border-radius:5px;
            text-decoration:none;
        }
        .pagination a:hover {
            background:#0056b3;
        }
        .pagination .active {
            background:#333;
            pointer-events:none;
        }

        /* Categories Grid */
        .categories {
            display:grid;
            grid-template-columns:repeat(auto-fill, minmax(200px, 1fr));
            gap:20px;
        }
        .category-card {
            background:white;
            border-radius:10px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
            overflow:hidden;
            text-align:center;
            transition:0.3s;
        }
        .category-card:hover {
            transform:translateY(-5px);
            box-shadow:0 4px 12px rgba(0,0,0,0.2);
        }
        .category-card img {
            width:100%;
            height:150px;
            object-fit:cover;
        }
        .category-card h3 {
            margin:10px 0;
            color:#333;
        }
        .category-card a {
            display:inline-block;
            margin-bottom:15px;
            background:#007bff;
            color:white;
            padding:8px 15px;
            border-radius:5px;
            text-decoration:none;
        }
        .category-card a:hover {
            background:#0056b3;
        }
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
        <h1>Welcome, <?= htmlspecialchars($_SESSION['name'] ?? 'Customer'); ?> 👋</h1>

        <!-- 🔍 Search Bar -->
        <form class="search-bar" method="GET" action="">
            <input type="text" name="search" placeholder="Search products..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Search</button>
        </form>

        <!-- 🛍️ Products Display -->
        <div class="products">
            <?php if(count($products) > 0): ?>
                <?php foreach($products as $p): ?>
                    <div class="product-card">
                        <a href="products_details.php?id=<?= $p['id']; ?>">
                            <img src="../assets/images/<?= htmlspecialchars($p['image'] ?? 'default.jpg'); ?>" alt="<?= htmlspecialchars($p['name']); ?>">
                        </a>
                        <h3><?= htmlspecialchars($p['name']); ?></h3>
                        <p class="price">₹<?= number_format($p['price'], 2); ?></p>
                        <p class="category"><?= htmlspecialchars($p['category_name']); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align:center;">No products found.</p>
            <?php endif; ?>
        </div>

        <!--  Pagination -->
        <?php if ($totalPages >= 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?search=<?= urlencode($search) ?>&page=<?= $page - 1 ?>">Prev</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?search=<?= urlencode($search) ?>&page=<?= $i ?>" class="<?= ($i == $page) ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="?search=<?= urlencode($search) ?>&page=<?= $page + 1 ?>">Next</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- Categories Display -->
        <h2>Categories</h2>
        <div class="categories">
            <?php if(count($categories) > 0): ?>
                <?php foreach($categories as $cat): ?>
                    <div class="category-card">
                        <img src="../assets/images/categories/<?= htmlspecialchars($cat['image'] ?? 'default.jpg'); ?>" alt="<?= htmlspecialchars($cat['name']); ?>">
                        <h3><?= htmlspecialchars($cat['name']); ?></h3>
                        <a href="browse_products.php?category=<?= $cat['id']; ?>">View</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align:center;">No categories found.</p>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>
