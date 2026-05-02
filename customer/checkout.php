<?php
require_once '../config.php';
check_auth('customer');

// Simplified checkout — simulated, no payment integration

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['place_order'])) {
    $user_id = $_SESSION['id'];
    $total_amount = 0;
    
    // Recalculate total to be safe
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        $product_ids = array_keys($_SESSION['cart']);
        $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
        
        // Include name for exception messages
        $stmt = $pdo->prepare("SELECT id, name, price_inr, stock_quantity FROM products WHERE id IN ($placeholders)");
        $stmt->execute($product_ids);
        $products = $stmt->fetchAll(PDO::FETCH_UNIQUE); 

        $pdo->beginTransaction();
        try {
            foreach ($_SESSION['cart'] as $product_id => $quantity) {
                // Check stock
                if($products[$product_id]['stock_quantity'] < $quantity){
                    throw new Exception("Product '". $products[$product_id]['name'] . "' is out of stock.");
                }
                $total_amount += $products[$product_id]['price_inr'] * $quantity;
            }

            // ✅ Use $total_amount for INR (matches your DB column)
            $sql = "INSERT INTO orders (user_id, total_amount_inr, status) VALUES (?, ?, 'Pending')";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$user_id, $total_amount]);
            $order_id = $pdo->lastInsertId();

            // ✅ Use INR column names
            $sql_items = "INSERT INTO order_items (order_id, product_id, quantity, price_per_unit_inr) VALUES (?, ?, ?, ?)";
            $sql_stock = "UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?";
            $stmt_items = $pdo->prepare($sql_items);
            $stmt_stock = $pdo->prepare($sql_stock);

            foreach ($_SESSION['cart'] as $product_id => $quantity) {
                $stmt_items->execute([$order_id, $product_id, $quantity, $products[$product_id]['price_inr']]);
                $stmt_stock->execute([$quantity, $product_id]);
            }
            
            $pdo->commit();
            
            // Clear cart and redirect
            unset($_SESSION['cart']);
            header("location: invoice.php?order_id=" . $order_id);
            exit;

        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Order could not be placed: " . $e->getMessage();
        }
    }
}

// Display cart summary
$cart_summary = [];
$total_price = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    $product_ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($product_ids), '?'));
    $stmt = $pdo->prepare("SELECT id, name, price_inr FROM products WHERE id IN ($placeholders)");
    $stmt->execute($product_ids);
    $products_in_cart = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach($products_in_cart as $product) {
        $quantity = $_SESSION['cart'][$product['id']];
        $total_price += $product['price_inr'] * $quantity;
        $cart_summary[] = $product['name'] . ' (x' . $quantity . ')';
    }
} else {
    header('Location: cart.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include 'customer_header.php'; ?>
    <div class="container">
        <h1>Checkout</h1>
        <div class="form-wrapper">
            <h2>Order Summary</h2>
            <p><?php echo implode(', ', $cart_summary); ?></p>
            <h3>Total: ₹<?php echo number_format($total_price, 2); ?></h3>
            <hr>
            <p>This is a simulated checkout. No payment is required.</p>
            <?php if (isset($error)) echo "<p class='alert alert-danger'>$error</p>"; ?>
            <form action="checkout.php" method="POST">
                <button type="submit" name="place_order" class="btn">Place Order</button>
            </form>
        </div>
    </div>
</body>
</html>
