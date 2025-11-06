<?php
session_start();
include '../includes/config.php';
include '../includes/functions.php';
if(!is_logged_in() || !is_admin()){
    header("Location: ../auth/login.php");
    exit;
}

// --- Fetch Categories for Dropdown ---
$cats = $conn->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
$categoryFilter = 0; 
$search = '';
// --- Delete Product ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
    $stmt->execute([$id]);
    header("Location: manage_products.php");
    exit;
}

//  Fetch Product for Editing 
$editProduct = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([$id]);
    $editProduct = $stmt->fetch(PDO::FETCH_ASSOC);
}

//  Add Product 
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    $category_id = $_POST['category'];
    $stock = $_POST['stock'];

    $image = '';
    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/$image");
    }

    $stmt = $conn->prepare("INSERT INTO products (name,price,description,category_id,stock,image) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$name,$price,$desc,$category_id,$stock,$image]);
}

// --- Update Product
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    $category_id = $_POST['category'];
    $stock = $_POST['stock'];

    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../assets/images/$image");
        $stmt = $conn->prepare("UPDATE products SET name=?, price=?, description=?, category_id=?, stock=?, image=? WHERE id=?");
        $stmt->execute([$name,$price,$desc,$category_id,$stock,$image,$id]);
    } else {
        $stmt = $conn->prepare("UPDATE products SET name=?, price=?, description=?, category_id=?, stock=? WHERE id=?");
        $stmt->execute([$name,$price,$desc,$category_id,$stock,$id]);
    }
    $editProduct = null;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Products - Admin</title>
<link rel="stylesheet" href="../assets/css/style.css">
<style>
body { font-family: Arial, sans-serif; margin:0; padding:0; background:#f4f4f4; }
.sidebar { width:220px; height:100vh; background:#007bff; color:white; position:fixed; top:0; left:0; padding-top:50px; }
.sidebar a { display:block; color:white; padding:15px 20px; text-decoration:none; font-size:16px; }
.sidebar a:hover { background:#0056b3; }
.content { margin-left:220px; padding:40px; }
h1 { color:#333; margin-bottom:20px; }
form { margin-bottom:30px; background:white; padding:20px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1); max-width:700px; }
input, textarea, select, button { display:block; width:100%; margin:8px 0; padding:10px; border-radius:5px; border:1px solid #ccc; }
button { background:#007bff; color:white; border:none; cursor:pointer; }
button:hover { background:#0056b3; }
table { width:100%; border-collapse:collapse; background:white; box-shadow:0 0 10px rgba(0,0,0,0.1); }
th, td { padding:12px; text-align:center; border-bottom:1px solid #ddd; }
th { background:#007bff; color:white; }
tr:hover { background:#f9f9f9; }
img { width:60px; height:60px; object-fit:cover; border-radius:5px; }
.edit-btn { background:#28a745; color:white; padding:5px 10px; border-radius:5px; text-decoration:none; }
.delete-btn { background:#dc3545; color:white; padding:5px 10px; border-radius:5px; text-decoration:none; }
.edit-btn:hover { background:#218838; }
.delete-btn:hover { background:#c82333; }
.cancel-btn { background:#6c757d; color:white; padding:5px 10px; border-radius:5px; text-decoration:none; display:inline-block; margin-top:5px; }
.cancel-btn:hover { background:#5a6268; }

/* Search bar styling */
.search-bar { margin-bottom:20px; background:white; padding:10px; border-radius:8px; box-shadow:0 0 5px rgba(0,0,0,0.1); display:flex; gap:5px; align-items:center; max-width:700px; }
.search-bar input[type="text"] { flex:3; padding:10px; border:1px solid #ccc; border-radius:5px; }
.search-bar select { flex:2; padding:10px; border:1px solid #ccc; border-radius:5px; }
.search-bar button { flex:1; padding:10px; border:none; border-radius:5px; background:#007bff; color:white; cursor:pointer; }
.search-bar button:hover { background:#0056b3; }
.search-bar a { text-decoration:none; color:#007bff; margin-left:5px; }

/* Pagination */
.pagination { text-align:center; margin-top:20px; }
.pagination a { padding:8px 14px; margin:2px; background:#007bff; color:white; text-decoration:none; border-radius:5px; }
.pagination a.active { background:#0056b3; }
.pagination a:hover { background:#00408d; }
</style>
</head>
<body>

<div class="sidebar">
    <h2 style="text-align:center;">Admin</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="manage_categories.php">Manage Categories</a>
    <a href="manage_products.php">Manage Products</a>
    <a href="manage_orders.php">Manage Orders</a>
    <a href="../auth/logout.php" style="color:#ffcccc;">Logout</a>
</div>

<div class="content">
    <h1>Manage Products</h1>

    <!-- Add/Edit Product Form -->
    <form method="POST" enctype="multipart/form-data">
        <h3><?= $editProduct ? "Edit Product" : "Add New Product" ?></h3>
        <input type="hidden" name="id" value="<?= $editProduct['id'] ?? '' ?>">
        <input name="name" placeholder="Product Name" required value="<?= htmlspecialchars($editProduct['name'] ?? '') ?>">
        <input name="price" type="number" placeholder="Price" step="0.01" required value="<?= htmlspecialchars($editProduct['price'] ?? '') ?>">
        <textarea name="description" placeholder="Description"><?= htmlspecialchars($editProduct['description'] ?? '') ?></textarea>
        <select name="category" required>
            <option value="">-- Select Category --</option>
            <?php foreach($cats as $c): ?>
                <option value="<?= $c['id'] ?>" <?= isset($editProduct['category_id']) && $editProduct['category_id'] == $c['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="stock" placeholder="Stock Quantity" required value="<?= htmlspecialchars($editProduct['stock'] ?? '') ?>">
        <input type="file" name="image">
        <?php if($editProduct && $editProduct['image']): ?>
            <img src="../assets/images/<?= htmlspecialchars($editProduct['image']) ?>" style="margin-top:8px;">
        <?php endif; ?>
        <?php if($editProduct): ?>
            <button name="update">Update Product</button>
            <a href="manage_products.php" class="cancel-btn">Cancel</a>
        <?php else: ?>
            <button name="add">Add Product</button>
        <?php endif; ?>
    </form>

    <!-- Search Form -->
    <form method="GET" class="search-bar">
       <input type="text" name="search" placeholder="Search by product name...">
        <select name="category_filter">
            <option value="0">All Categories</option>
            <?php foreach($cats as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $categoryFilter == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Clear</button>
        <?php if(!empty($search) || $categoryFilter > 0): ?>
            <a href="manage_products.php">Clear</a>
        <?php endif; ?>
    </form>

    <!-- Product Table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Category</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="products-table-body">
            
        </tbody>    
    </table>

    <!-- Pagination -->
    <div class="pagination" id="pagination">
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Function to fetch products via AJAX
    function fetchProducts(search = '', category = 0, page = 1) {
        $.ajax({  // is this ithe ajax req
            url: 'ajax_products.php',
            type: 'GET',
            data: {
                search: search,
                category_filter: category,
                page: page
            },
            
            success: function(response) {
    let rows = '';
    if (response.products.length > 0) {

        response.products.forEach(function(p) {
            rows = rows + `<tr>
                        <td>${p.id}</td>
                        <td><img src="../assets/images/${p.image}" /></td>
                        <td>${p.name}</td>
                        <td>₹${parseFloat(p.price).toFixed(2)}</td>
                        <td>${p.cat_name}</td>
                        <td>${p.stock}</td>
                        <td> ... </td>
                    </tr>`;
        });

    } else {
        rows = '<tr><td colspan="7">No products found</td></tr>';
    }

    $('#products-table-body').html(rows);
    let pagination = '';
    const totalPages = response.pagination.total_pages;
    const currentPage = response.pagination.current_page;

    if (totalPages > 1) {
        if (currentPage > 1) pagination += `<a href="#" class="page-link" data-page="${currentPage-1}">Prev</a>`;

        for (let i = 1; i <= totalPages; i++) {
            pagination += `<a href="#" class="page-link ${i === currentPage ? 'active' : ''}" data-page="${i}">${i}</a>`;
        }

        if (currentPage < totalPages) pagination += `<a href="#" class="page-link" data-page="${currentPage+1}">Next</a>`;
    }

    $('.pagination').html(pagination);
}

        });
    }

    fetchProducts();
  
    // Trigger on search input
let debounceTimer;
    $('input[name="search"]').on('keyup', function() {
        clearTimeout(debounceTimer);

        const searchVal = $(this).val();
        const categoryVal = $('select[name="category_filter"]').val();

        debounceTimer = setTimeout(function() {
        fetchProducts(searchVal, categoryVal);
        }, 300);
    });
  
    // Trigger on category change
    $('select[name="category_filter"]').on('change', function() {
        var categoryVal = $(this).val();
        var searchVal = $('input[name="search"]').val();
        fetchProducts(searchVal, categoryVal);
    });

    $(document).on('click', '.page-link', function(e) {
        var page = $(this).data('page');  // Get page number from data attribute
        var searchVal = $('input[name="search"]').val();
        var categoryVal = $('select[name="category_filter"]').val();
        fetchProducts(searchVal, categoryVal, page); // Fetch products for that page
    });


    //trigger fetch when "Clear" link is clicked
    $('.search-bar a').on('click', function(e) {
        e.preventDefault();
        $('input[name="search"]').val('');
        $('select[name="category_filter"]').val(0);
        fetchProducts();
    });
});
</script>

</body>
</html>
