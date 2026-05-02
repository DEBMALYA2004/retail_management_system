<?php
require_once '../config.php';
// No auth check needed here, anyone can view products

// Add to cart logic (unchanged)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
        header("location: /auth/login.php");
        exit;
    }
    
    $product_id = $_POST['product_id'];
    $quantity = 1; // Default quantity

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }
    header("location: cart.php");
    exit;
}

// ✅ Step 1: Fetch all categories
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

// ✅ Step 2: Check if a category is selected
$selected_category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;

// ✅ Step 3: Fetch products based on category selection
if ($selected_category_id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category_id = ? AND stock_quantity >= 0 ORDER BY created_at DESC");
    $stmt->execute([$selected_category_id]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Also get category name for heading
    $stmt2 = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
    $stmt2->execute([$selected_category_id]);
    $category_name = $stmt2->fetchColumn();
} else {
    $products = [];
    $category_name = null;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shop</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .product-card {
            border: 1px solid #ddd;
            padding: 1rem;
            text-align: center;
            flex-basis: 250px;
            border-radius: 8px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .product-card img { 
            max-width: 100%; 
            height: 150px; 
            object-fit: cover; 
            border-radius: 6px;
            margin-bottom: 10px;
        }
        .category-select { 
            margin-bottom: 2rem; 
        }
        .stock-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 0.9rem;
            margin-top: 5px;
        }
        .in-stock {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .out-of-stock {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <?php 
        // Customer header or fallback header
        if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true && $_SESSION['role'] === 'customer') {
            include 'customer_header.php';
        } else {
            echo '
            <header>
                <nav>
                    <a href="/index.html" class="logo">RetailCo</a>
                    <ul>
                        <li><a href="/index.html">Home</a></li>
                        <li><a href="/customer/shop.php">Shop</a></li>
                        <li><a href="/auth/login.php">Login</a></li>
                    </ul>
                </nav>
            </header>';
        }
    ?>

    <div class="container">
        <h1>Shop by Category</h1>

        <!-- ✅ Step 4: Category selection dropdown -->
        <form method="GET" action="shop.php" class="category-select">
            <label for="category_id">Select Category:</label>
            <select name="category_id" id="category_id" onchange="this.form.submit()">
                <option value="">-- Choose a category --</option>
                <?php foreach($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php if ($cat['id'] == $selected_category_id) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <!-- ✅ Step 5: Show products only after a category is chosen -->
        <?php if ($selected_category_id > 0): ?>
            <h2><?php echo htmlspecialchars($category_name); ?></h2>
            <?php if (!empty($products)): ?>
                <div class="card-container">
                    <?php foreach($products as $product): ?>
                        <div class="product-card card">
                            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                            <p>₹<?php echo number_format($product['price_inr'], 2); ?></p>
                            <p><?php echo htmlspecialchars($product['description']); ?></p>

                            <!-- ✅ Stock Status Indicator -->
                            <?php if ($product['stock_quantity'] > 0): ?>
                                <div class="stock-status in-stock">
                                    In Stock (<?php echo (int)$product['stock_quantity']; ?> available)
                                </div>
                            <?php else: ?>
                                <div class="stock-status out-of-stock">
                                    Out of Stock
                                </div>
                            <?php endif; ?>

                            <form action="shop.php" method="POST" style="margin-top:10px;">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <button type="submit" name="add_to_cart" class="btn" 
                                    <?php echo ($product['stock_quantity'] <= 0) ? 'disabled' : ''; ?>>
                                    <?php echo ($product['stock_quantity'] > 0) ? 'Add to Cart' : 'Unavailable'; ?>
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>No products available in this category.</p>
            <?php endif; ?>
        <?php else: ?>
            <p>Please select a category to view products.</p>
        <?php endif; ?>
    </div>
</body>
</html>
