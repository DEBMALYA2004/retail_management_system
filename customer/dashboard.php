<?php
require_once '../config.php';
check_auth('customer');

// Fetch recent orders for the logged-in user
$user_id = $_SESSION['id'];
$recent_orders = $pdo->prepare("SELECT id, total_amount_inr, status, created_at FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$recent_orders->execute([$user_id]);
$orders = $recent_orders->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Dashboard</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include 'customer_header.php'; ?>
    <div class="container">
        <h1>My Dashboard</h1>
        <p>Hello, <strong><?php echo htmlspecialchars($_SESSION["name"]); ?></strong>! Welcome to your account.</p>

        <h2>Recent Orders</h2>
        <?php if($orders): ?>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $order): ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <td>₹<?php echo number_format($order['total_amount_inr'], 2); ?></td>
                    <td><?php echo htmlspecialchars($order['status']); ?></td>
                    <td><?php echo $order['created_at']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <p style="margin-top: 1rem;"><a href="order_history.php">View all orders...</a></p>
        <?php else: ?>
        <p>You have not placed any orders yet. <a href="shop.php">Start shopping now!</a></p>
        <?php endif; ?>
    </div>
</body>
</html>


