<?php
session_start();
include '../includes/config.php';
include '../includes/functions.php';
if(!is_logged_in() || !is_admin()){
    header("Location: ../auth/login.php");
    exit;
}

function ProductsTable($search = '', $categoryFilter = 0, $page = 1, $limit = 5){
    global $conn;
    $offset = ($page - 1) * $limit;
    $where = [];
    $params = [];

    if ($search !== '') {
    $where[] = "p.name LIKE ?";
    $params[] = "%$search%";
}
$whereSQL = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$count_sql = "SELECT COUNT(*) FROM products p $whereSQL";
$count_stmt = $conn->prepare($count_sql);
$count_stmt->execute($params);
$total_rows = $count_stmt->fetchColumn();
$total_pages = ceil($total_rows / $limit);

$sql = "SELECT p.*, c.name AS cat_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        $whereSQL 
        ORDER BY p.id DESC
        LIMIT $limit OFFSET $offset";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$response = [
    'products' => $products,
    'pagination' => [
        'current_page' => $page,
        'total_pages' => $total_pages
    ]
];

header('Content-Type: application/json');
echo json_encode($response);
exit;

}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$categoryFilter = isset($_GET['category_filter']) ? intval($_GET['category_filter']) : 0;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;

echo ProductsTable($search, $categoryFilter, $page);
?>