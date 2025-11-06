<?php
session_start();
include '../includes/config.php';
include '../includes/functions.php';

// Ensure only admin can access
if(!is_logged_in() || !is_admin()){
    header("Location: ../auth/login.php");
    exit;
}

// Handle Add Category
if(isset($_POST['add_category'])){
    $name = trim($_POST['name']);

    // Image upload
    $image = "";
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $target_dir = "../assets/images/categories/";
        if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $filename = time() . "_" . basename($_FILES['image']['name']);
        $target_file = $target_dir . $filename;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $allowed_types = ["jpg","jpeg","png","gif"];
        if(in_array($file_type, $allowed_types)){
            if(move_uploaded_file($_FILES['image']['tmp_name'], $target_file)){
                $image = $filename;
            }
        }
    }

    if(!empty($name)){
        $stmt = $conn->prepare("INSERT INTO categories (name,image) VALUES (?,?)");
        $stmt->execute([$name,$image]);
    }
    header("Location: manage_categories.php");
    exit;
}

// Handle Delete
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    // Delete image file
    $stmt = $conn->prepare("SELECT image FROM categories WHERE id=?");
    $stmt->execute([$id]);
    $cat = $stmt->fetch(PDO::FETCH_ASSOC);
    if($cat && !empty($cat['image'])){
        $img_path = "../assets/images/categories/".$cat['image'];
        if(file_exists($img_path)) unlink($img_path);
    }

    $stmt = $conn->prepare("DELETE FROM categories WHERE id=?");
    $stmt->execute([$id]);
    header("Location: manage_categories.php");
    exit;
}

// Handle Edit Category
if(isset($_POST['edit_category'])){
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);

    // Handle image upload if new image is provided
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $target_dir = "../assets/images/categories/";
        if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);

        $filename = time() . "_" . basename($_FILES['image']['name']);
        $target_file = $target_dir . $filename;
        $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $allowed_types = ["jpg","jpeg","png","gif"];
        if(in_array($file_type, $allowed_types)){
            if(move_uploaded_file($_FILES['image']['tmp_name'], $target_file)){
                // Delete old image
                $stmt = $conn->prepare("SELECT image FROM categories WHERE id=?");
                $stmt->execute([$id]);
                $old = $stmt->fetch(PDO::FETCH_ASSOC);
                if($old && !empty($old['image'])){
                    $old_path = "../assets/images/categories/".$old['image'];
                    if(file_exists($old_path)) unlink($old_path);
                }
                // Update new image
                $stmt = $conn->prepare("UPDATE categories SET name=?, image=? WHERE id=?");
                $stmt->execute([$name, $filename, $id]);
            }
        }
    } else {
        // Only update name
        $stmt = $conn->prepare("UPDATE categories SET name=? WHERE id=?");
        $stmt->execute([$name, $id]);
    }
    header("Location: manage_categories.php");
    exit;
}

// Handle Search + Pagination
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

if(!empty($search)){
    $keyword = "%" . $search . "%";
    $count_stmt = $conn->prepare("SELECT COUNT(*) FROM categories WHERE name LIKE ?");
    $count_stmt->execute([$keyword]);
    $total_rows = $count_stmt->fetchColumn();

    $stmt = $conn->prepare("SELECT * FROM categories WHERE name LIKE ? ORDER BY id DESC LIMIT ? OFFSET ?");
    $stmt->bindValue(1, $keyword, PDO::PARAM_STR);
    $stmt->bindValue(2, $limit, PDO::PARAM_INT);
    $stmt->bindValue(3, $offset, PDO::PARAM_INT);
    $stmt->execute();
} else {
    $count_stmt = $conn->query("SELECT COUNT(*) FROM categories");
    $total_rows = $count_stmt->fetchColumn();

    $stmt = $conn->prepare("SELECT * FROM categories ORDER BY id DESC LIMIT ? OFFSET ?");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->bindValue(2, $offset, PDO::PARAM_INT);
    $stmt->execute();
}

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total_pages = ceil($total_rows / $limit);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Categories - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body {font-family: Arial,sans-serif; margin:0; padding:0; background:#f4f4f4;}
        .sidebar {width:220px; height:100vh; background:#007bff; color:white; position:fixed; top:0; left:0; padding-top:50px;}
        .sidebar a {display:block; color:white; padding:15px 20px; text-decoration:none; font-size:16px;}
        .sidebar a:hover {background:#0056b3;}
        .content {margin-left:220px; padding:40px;}
        h1 {color:#333; margin-bottom:20px;}
        form {margin-bottom:30px; background:white; padding:20px; border-radius:10px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
        input[type="text"], input[type="file"] {padding:10px; width:40%; border:1px solid #ccc; border-radius:5px; margin-right:10px;}
        button {padding:10px 20px; background:#007bff; color:white; border:none; border-radius:5px; cursor:pointer;}
        button:hover {background:#0056b3;}
        table {width:100%; border-collapse:collapse; background:white; box-shadow:0 0 10px rgba(0,0,0,0.1);}
        th, td {padding:12px; border-bottom:1px solid #ddd; text-align:center;}
        th {background:#007bff; color:white;}
        tr:hover {background:#f9f9f9;}
        img {width:80px; height:80px; object-fit:cover; border-radius:8px;}
        .delete-btn {color:white; background:red; padding:5px 10px; border-radius:5px; text-decoration:none;}
        .delete-btn:hover {background:darkred;}
        .edit-btn {color:white; background:green; padding:5px 10px; border-radius:5px; text-decoration:none;}
        .edit-btn:hover {background:darkgreen;}
        .search-form {margin-bottom:20px;}
        .search-form input[type="text"] {width:250px;}
        .pagination {text-align:center; margin-top:20px;}
        .pagination a {
            padding:8px 14px;
            margin:2px;
            background:#007bff;
            color:white;
            text-decoration:none;
            border-radius:5px;
        }
        .pagination a.active {background:#0056b3;}
        .pagination a:hover {background:#00408d;}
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
    <h1>Manage Categories</h1>

    <!-- Add Category Form -->
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Category Name" required>
        <input type="file" name="image" accept="image/*" required>
        <button type="submit" name="add_category">Add Category</button>
    </form>

    <!-- Search Form -->
    <form method="GET" action="" class="search-form">
        <input type="text" name="search" placeholder="Search category..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Search</button>
        <?php if(!empty($search)): ?>
            <a href="manage_categories.php" style="margin-left:10px; color:#007bff;">Clear</a>
        <?php endif; ?>
    </form>

    <!-- Category List -->
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Image</th>
            <th>Action</th>
        </tr>
        <?php if(count($categories) > 0): ?>
            <?php foreach($categories as $cat): ?>
                <tr>
                    <td><?= $cat['id'] ?></td>
                    <td><?= htmlspecialchars($cat['name']) ?></td>
                    <td>
                        <?php if(!empty($cat['image'])): ?>
                            <img src="../assets/images/categories/<?= htmlspecialchars($cat['image']) ?>" alt="">
                        <?php else: ?>
                            No Image
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="#" class="edit-btn" onclick="openEditForm(<?= $cat['id'] ?>,'<?= htmlspecialchars(addslashes($cat['name'])) ?>')">Edit</a>
                        <a href="manage_categories.php?delete=<?= $cat['id'] ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this category?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">No categories found.</td></tr>
        <?php endif; ?>
    </table>

    <!-- Pagination -->
    <div class="pagination">
        <?php if($page > 1): ?>
            <a href="?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>">&laquo; Prev</a>
        <?php endif; ?>

        <?php for($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>" class="<?= ($i == $page) ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>

        <?php if($page < $total_pages): ?>
            <a href="?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>">Next &raquo;</a>
        <?php endif; ?>
    </div>

    <!-- Edit Category Modal -->
    <div id="editModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center;">
        <form method="POST" enctype="multipart/form-data" style="background:white; padding:20px; border-radius:10px;">
            <h3>Edit Category</h3>
            <input type="hidden" name="id" id="edit_id">
            <input type="text" name="name" id="edit_name" placeholder="Category Name" required>
            <input type="file" name="image" accept="image/*">
            <button type="submit" name="edit_category">Update</button>
            <button type="button" onclick="closeEditForm()" style="background:red; margin-left:10px;">Cancel</button>
        </form>
    </div>

    <script>
        function openEditForm(id,name){
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_name').value = name;
            document.getElementById('editModal').style.display = 'flex';
        }
        function closeEditForm(){
            document.getElementById('editModal').style.display = 'none';
        }
    </script>
</div>
</body>
</html>
