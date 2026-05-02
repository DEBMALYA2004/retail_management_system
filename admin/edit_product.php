<?php
require_once '../config.php';
check_auth('admin');

// --- Validate ID ---
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: products.php');
    exit;
}

$product_id = (int) $_GET['id'];

// --- Fetch categories ---
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

// --- Fetch current product data ---
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    echo "<p>Product not found.</p>";
    exit;
}

// --- Handle form submission ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_product'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price_inr = $_POST['price_inr'];
    $stock_quantity = $_POST['stock_quantity'];
    $category_id = $_POST['category_id'];

    try {
        $stmt = $pdo->prepare("UPDATE products 
                               SET name = ?, description = ?, price_inr = ?, stock_quantity = ?, category_id = ?
                               WHERE id = ?");
        $stmt->execute([$name, $description, $price_inr, $stock_quantity, $category_id, $product_id]);
        $success = "Product updated successfully!";
        
        // Refresh product data after update
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $error = "Error updating product: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .form-wrapper {
            max-width: 600px;
            margin: 2rem auto;
        }
    </style>
</head>
<body>
    <?php include 'admin_header.php'; ?>

    <div class="container">
        <h1>Edit Product</h1>

        <?php if (isset($success)) echo "<p class='alert alert-success'>$success</p>"; ?>
        <?php if (isset($error)) echo "<p class='alert alert-danger'>$error</p>"; ?>

        <div class="form-wrapper">
            <form action="edit_product.php?id=<?php echo $product_id; ?>" method="POST">
                <div class="form-group">
                    <label for="name">Product Name</label>
                    <input type="text" name="name" id="name" required value="<?php echo htmlspecialchars($product['name']); ?>">
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="price_inr">Price (₹)</label>
                    <input type="number" name="price_inr" id="price_inr" step="0.01" required value="<?php echo htmlspecialchars($product['price_inr']); ?>">
                </div>

                <div class="form-group">
                    <label for="stock_quantity">Stock Quantity</label>
                    <input type="number" name="stock_quantity" id="stock_quantity" required value="<?php echo htmlspecialchars($product['stock_quantity']); ?>">
                </div>

                <div class="form-group">
                    <label for="category_id">Category</label>
                    <select name="category_id" id="category_id" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php if ($cat['id'] == $product['category_id']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" name="update_product" class="btn">Update Product</button>
                <a href="products.php" class="btn btn-secondary">Back to Products</a>
            </form>
        </div>
    </div>
</body>
</html>
