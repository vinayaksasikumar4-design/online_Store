<?php
session_start();
include '../includes/config.php';
include '../includes/functions.php';
if(!is_admin()) redirect('/auth/login.php');

$sales = [];
if(isset($_POST['generate']) || isset($_POST['download_excel'])){
    $from = $_POST['from'];
    $to = $_POST['to'];

    $stmt = $conn->prepare("
        SELECT o.id, o.total, o.order_date, o.payment_method, u.name as customer_name
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        WHERE o.order_date BETWEEN ? AND ?
    ");
    $stmt->execute([$from, $to]);
    $sales = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Excel download
    if(isset($_POST['download_excel'])){
        header("Content-Type: application/vnd.ms-excel; charset=utf-8");
        header("Content-Disposition: attachment; filename=sales_report_{$from}_to_{$to}.xls");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo "<table border='1'>";
        echo "<tr style='background-color:#007bff; color:white;'>";
        echo "<th>Order ID</th>";
        echo "<th>Customer</th>";
        echo "<th>Total Amount</th>";
        echo "<th>Date</th>";
        echo "<th>Payment Method</th>";
        echo "</tr>";

        foreach($sales as $row){
            $date = date('d-m-Y', strtotime($row['order_date'])); // formatted date
            $total = number_format($row['total'], 2); // formatted currency
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td>{$row['customer_name']}</td>";
            echo "<td>₹{$total}</td>";
            echo "<td>{$date}</td>";
            echo "<td>{$row['payment_method']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sales Report</title>
<style>
body { font-family: 'Segoe UI', Arial, sans-serif; background: #f8f9fa; margin: 0; padding: 30px; }
h1 { text-align: center; color: #333; margin-bottom: 20px; }
form { background: #fff; width: 400px; margin: 0 auto 20px; padding: 20px; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
input[type="date"], button { width: 100%; padding: 10px; margin-top: 10px; margin-bottom: 15px; border-radius: 5px; border: 1px solid #ccc; font-size: 15px; }
button { background: #007bff; color: white; border: none; cursor: pointer; transition: 0.3s; }
button:hover { background: #0056b3; }
table { width: 90%; margin: 20px auto; border-collapse: collapse; background: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
th, td { padding: 12px; text-align: center; border-bottom: 1px solid #ddd; }
th { background: #007bff; color: white; }
tr:hover { background: #f1f1f1; }
.back-btn { display: inline-block; margin: 20px auto; padding: 10px 15px; background: #6c757d; color: white; text-decoration: none; border-radius: 5px; text-align: center; }
.back-btn:hover { background: #5a6268; }
.download-btn { display: inline-block; margin: 10px auto 20px; padding: 10px 15px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; }
.download-btn:hover { background: #218838; }
</style>
</head>
<body>

<h1>Sales Report</h1>

<div style="text-align:center;">
    <a class="back-btn" href="dashboard.php">← Back to Dashboard</a>
</div>

<form method="POST">
    <label>From:</label>
    <input type="date" name="from" required value="<?= htmlspecialchars($_POST['from'] ?? '') ?>">
    <label>To:</label>
    <input type="date" name="to" required value="<?= htmlspecialchars($_POST['to'] ?? '') ?>">
    <button name="generate">Generate Report</button>
</form>

<?php if(isset($sales) && count($sales) > 0): ?>
    <form method="POST" style="text-align:center;">
        <input type="hidden" name="from" value="<?= htmlspecialchars($_POST['from'] ?? '') ?>">
        <input type="hidden" name="to" value="<?= htmlspecialchars($_POST['to'] ?? '') ?>">
        <button class="download-btn" name="download_excel">Download as Excel</button>
    </form>

    <table>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Total (₹)</th>
            <th>Date</th>
            <th>Payment Method</th>
        </tr>
        <?php foreach($sales as $s): ?>
        <tr>
            <td><?= htmlspecialchars($s['id']) ?></td>
            <td><?= htmlspecialchars($s['customer_name']) ?></td>
            <td>₹<?= number_format($s['total'], 2) ?></td>
            <td><?= date('d-m-Y', strtotime($s['order_date'])) ?></td>
            <td><?= htmlspecialchars($s['payment_method']) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php elseif(isset($sales)): ?>
    <p style="text-align:center; color:#888;">No sales found for the selected period.</p>
<?php endif; ?>

</body>
</html>
