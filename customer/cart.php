<?php
require_once '../config.php';
check_auth('customer');

// --- Handle quantity update (increase/decrease) ---
if (isset($_GET['update']) && isset($_GET['id'])) {
    $product_id = (int) $_GET['id'];
    $action = $_GET['update']; // 'increase' or 'decrease'

    if (isset($_SESSION['cart'][$product_id])) {
        if ($action === 'increase') {
            $_SESSION['cart'][$product_id]++;
        } elseif ($action === 'decrease') {
            $_SESSION['cart'][$product_id]--;
            if ($_SESSION['cart'][$product_id] <= 0) {
                unset($_SESSION['cart'][$product_id]); // remove item if 0
            }
        }
    }

    header('Location: cart.php');
    exit;
}

// --- Handle remove from cart ---
if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    header('Location: cart.php');
    exit;
}

// --- Load cart items ---
$cart_items = [];
$total_price = 0;

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    
    $stmt = $pdo->prepare("SELECT id, name, price_inr FROM products WHERE id IN ($placeholders)");
    $stmt->execute($product_ids);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach($products as $product) {
        $quantity = $_SESSION['cart'][$product['id']];
        $subtotal = $product['price_inr'] * $quantity;
        $total_price += $subtotal;
        $cart_items[] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price_inr'],
            'quantity' => $quantity,
            'subtotal' => $subtotal
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .qty-controls {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .qty-btn {
            background-color: #f58220;
            border: none;
            color: white;
            font-size: 16px;
            width: 28px;
            height: 28px;
            border-radius: 4px;
            cursor: pointer;
        }
        .qty-btn:hover {
            background-color: #d46a12;
        }
        table td, table th {
            padding: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php include 'customer_header.php'; ?>
    <div class="container">
        <h1>Your Shopping Cart</h1>
        <?php if (!empty($cart_items)): ?>
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item): ?>
                <tr>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td>₹<?php echo number_format($item['price'], 2); ?></td>
                    <td>
                        <!-- ✅ Quantity controls -->
                        <div class="qty-controls">
                            <a href="cart.php?update=decrease&id=<?php echo $item['id']; ?>" class="qty-btn">-</a>
                            <span><?php echo $item['quantity']; ?></span>
                            <a href="cart.php?update=increase&id=<?php echo $item['id']; ?>" class="qty-btn">+</a>
                        </div>
                    </td>
                    <td>₹<?php echo number_format($item['subtotal'], 2); ?></td>
                    <td><a href="cart.php?remove=<?php echo $item['id']; ?>" class="btn btn-danger">Remove</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div style="text-align: right; margin-top: 20px;">
            <h2>Total: ₹<?php echo number_format($total_price, 2); ?></h2>
            <a href="checkout.php" class="btn">Proceed to Checkout</a>
        </div>
        <?php else: ?>
        <p>Your cart is empty. <a href="shop.php">Go shopping!</a></p>
        <?php endif; ?>
    </div>
</body>
</html>
