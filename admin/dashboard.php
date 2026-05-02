<?php
require_once '../config.php';
check_auth('admin');

// Fetching some stats for dashboard
$users_count = $pdo->query("SELECT count(*) FROM users")->fetchColumn();
$products_count = $pdo->query("SELECT count(*) FROM products")->fetchColumn();
$orders_count = $pdo->query("SELECT count(*) FROM orders")->fetchColumn();
$sales_total = $pdo->query("SELECT SUM(total_amount_inr) FROM orders WHERE status = 'Delivered'")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include 'admin_header.php'; ?>
    <div class="container">
        <h1>Admin Dashboard</h1>
        <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION["name"]); ?></strong>. Here's a summary of the store.</p>

        <div class="card-container">
            <div class="card">
                <h3>Total Users</h3>
                <p><?php echo $users_count; ?></p>
            </div>
            <div class="card">
                <h3>Total Products</h3>
                <p><?php echo $products_count; ?></p>
            </div>
            <div class="card">
                <h3>Total Orders</h3>
                <p><?php echo $orders_count; ?></p>
            </div>
            <div class="card">
                <h3>Total Revenue</h3>
                <p>$<?php echo number_format($sales_total, 2); ?></p>
            </div>
        </div>
    </div>
</body>
</html>


