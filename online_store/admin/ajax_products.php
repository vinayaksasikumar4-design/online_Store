<?php
session_start();
include '../includes/config.php';
include '../includes/functions.php';

class ProductHandler {
    private $conn;
    private $limit = 5;

    public function __construct($dbConn) {
        $this->conn = $dbConn;
    }

    public function fetchProducts($search = '', $categoryFilter = 0, $page = 1) {
        $offset = ($page - 1) * $this->limit;
        $where = [];
        $params = [];

        // --- Build WHERE clause
        if ($search !== '') {
            $where[] = "p.name LIKE ?";
            $params[] = "%$search%";
        }

        if ($categoryFilter > 0) {
            $where[] = "p.category_id = ?";
            $params[] = $categoryFilter;
        }

        $whereSQL = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        // --- Count total products
        $count_sql = "SELECT COUNT(*) FROM products p $whereSQL";
        $count_stmt = $this->conn->prepare($count_sql);
        $count_stmt->execute($params);
        $total_rows = $count_stmt->fetchColumn();
        $total_pages = ceil($total_rows / $this->limit);

        // --- Fetch paginated products
        $sql = "SELECT p.*, c.name AS cat_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                $whereSQL 
                ORDER BY p.id DESC
                LIMIT {$this->limit} OFFSET $offset";

        $stmt = $this->conn->prepare($sql);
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
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$categoryFilter = isset($_GET['category_filter']) ? intval($_GET['category_filter']) : 0;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;

$productHandler = new ProductHandler($conn);
$productHandler->fetchProducts($search, $categoryFilter, $page);
?>
