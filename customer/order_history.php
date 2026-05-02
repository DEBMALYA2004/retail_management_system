<?php
require_once '../config.php';
check_auth('customer');

$user_id = $_SESSION['id'];
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Order History</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include 'customer_header.php'; ?>
    <div class="container">
        <h1>My Order History</h1>
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">Your order has been placed successfully!</div>
        <?php endif; ?>
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $order): ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <td><?php echo $order['created_at']; ?></td>
                    <td>₹<?php echo number_format($order['total_amount_inr'], 2); ?></td>
                    <td><?php echo htmlspecialchars($order['status']); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="4">You have no past orders.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
