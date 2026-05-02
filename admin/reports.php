<?php
require_once '../config.php';
check_auth('admin');

// Sales report
$sales_report = $pdo->query("SELECT DATE(created_at) as sale_date, COUNT(id) as orders_count, SUM(total_amount_inr) as daily_total FROM orders WHERE status='Delivered' GROUP BY DATE(created_at) ORDER BY sale_date DESC")->fetchAll(PDO::FETCH_ASSOC);

// Stock report (low stock items)
$low_stock_products = $pdo->query("SELECT name, stock_quantity FROM products WHERE stock_quantity < 20 ORDER BY stock_quantity ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include 'admin_header.php'; ?>
    <div class="container">
        <h1>Reports</h1>
        
        <h2>Daily Sales Report</h2>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Orders Completed</th>
                    <th>Total Revenue</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($sales_report as $report): ?>
                <tr>
                    <td><?php echo $report['sale_date']; ?></td>
                    <td><?php echo $report['orders_count']; ?></td>
                    <td>₹<?php echo number_format($report['daily_total'], 2); ?></td>
                </tr>
                <?php endforeach; ?>
                 <?php if(empty($sales_report)): ?>
                <tr><td colspan="3">No sales data found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <h2 style="margin-top: 2rem;">Low Stock Report</h2>
        <table>
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Quantity Remaining</th>
                </tr>
            </thead>
            <tbody>
                 <?php foreach($low_stock_products as $product): ?>
                <tr>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td><?php echo $product['stock_quantity']; ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($low_stock_products)): ?>
                <tr><td colspan="2">No low stock items found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
