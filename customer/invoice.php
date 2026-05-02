<?php
require_once '../config.php';
check_auth('customer');

// Ensure order_id is provided
if (!isset($_GET['order_id'])) {
    header('Location: order_history.php');
    exit;
}

$order_id = (int) $_GET['order_id'];

// Fetch order info
$stmt = $pdo->prepare("
    SELECT o.id, o.total_amount_inr, o.status, o.created_at, u.name AS customer_name, u.email
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.id = ? AND u.id = ?
");
$stmt->execute([$order_id, $_SESSION['id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo "<p>Order not found.</p>";
    exit;
}

// Fetch order items
$stmt_items = $pdo->prepare("
    SELECT p.name, oi.quantity, oi.price_per_unit_inr
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
");
$stmt_items->execute([$order_id]);
$items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Invoice #<?php echo htmlspecialchars($order['id']); ?></title>
<link rel="stylesheet" href="../style.css">
<style>
body {
    background: #fff;
    font-family: Arial, sans-serif;
    color: #333;
}
.invoice-container {
    max-width: 700px;
    margin: 2rem auto;
    padding: 2rem;
    border: 1px solid #ccc;
    background: #fafafa;
}
.header {
    text-align: center;
    margin-bottom: 1.5rem;
}
.header h1 {
    color: #f58220;
}
.invoice-details, .customer-details {
    margin-bottom: 1rem;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1rem;
}
table th, table td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: left;
}
table th {
    background-color: #f58220;
    color: white;
}
.total {
    text-align: right;
    font-weight: bold;
    margin-top: 1rem;
}
.print-btn {
    display: inline-block;
    background-color: #f58220;
    color: #fff;
    padding: 0.6rem 1.2rem;
    border-radius: 4px;
    text-decoration: none;
    margin-top: 1.5rem;
}
.print-btn:hover {
    background-color: #d46a12;
}
</style>
</head>
<body>
    <?php include 'customer_header.php'; ?>
    <div class="invoice-container">
        <div class="header">
            <h1>RetailCo</h1>
            <h2>Invoice #<?php echo $order['id']; ?></h2>
        </div>
        
        <div class="customer-details">
            <p><strong>Customer:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
            <p><strong>Date:</strong> <?php echo date("d M Y, h:i A", strtotime($order['created_at'])); ?></p>
            <p><strong>Status:</strong> <?php echo htmlspecialchars($order['status']); ?></p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price (₹)</th>
                    <th>Subtotal (₹)</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total = 0;
                foreach ($items as $item): 
                    $subtotal = $item['quantity'] * $item['price_per_unit_inr'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td><?php echo number_format($item['price_per_unit_inr'], 2); ?></td>
                    <td><?php echo number_format($subtotal, 2); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total">
            <p>Total Amount: ₹<?php echo number_format($total, 2); ?></p>
        </div>

        <div style="text-align: center;">
            <a href="javascript:window.print()" class="print-btn">🖨️ Print Invoice</a>
            <a href="order_history.php" class="print-btn" style="background:#555;">Back to Orders</a>
        </div>
    </div>
</body>
</html>
