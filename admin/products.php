<?php
require_once '../config.php';
check_auth('admin');

// --- ADD NEW PRODUCT ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price_inr = $_POST['price_inr']; // ✅ Updated
    $stock_quantity = $_POST['stock_quantity'];
    $category_id = $_POST['category_id'];

    try {
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price_inr, stock_quantity, category_id)
                               VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $description, $price_inr, $stock_quantity, $category_id]);
        $success = "Product added successfully!";
    } catch (PDOException $e) {
        $error = "Error adding product: " . $e->getMessage();
    }
}

// --- DELETE PRODUCT ---
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $success = "Product deleted successfully!";
    } catch (PDOException $e) {
        $error = "Error deleting product: " . $e->getMessage();
    }
}

// --- FETCH CATEGORIES ---
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

// --- FETCH PRODUCTS ---
$products = $pdo->query("
    SELECT p.id, p.name, p.description, p.price_inr, p.stock_quantity, c.name AS category_name
    FROM products p
    JOIN categories c ON p.category_id = c.id
    ORDER BY p.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Products</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .form-wrapper {
            margin-bottom: 2rem;
        }
        textarea {
            height: 80px;
        }
    </style>
</head>
<body>
    <?php include 'admin_header.php'; ?>

    <div class="container">
        <h1>Manage Products</h1>

        <!-- ALERT MESSAGES -->
        <?php if (isset($success)) echo "<p class='alert alert-success'>$success</p>"; ?>
        <?php if (isset($error)) echo "<p class='alert alert-danger'>$error</p>"; ?>

        <!-- ADD PRODUCT FORM -->
        <div class="form-wrapper">
            <h2>Add New Product</h2>
            <form action="products.php" method="POST">
                <div class="form-group">
                    <label for="name">Product Name</label>
                    <input type="text" name="name" id="name" required>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" required></textarea>
                </div>

                <div class="form-group">
                    <label for="price_inr">Price (₹)</label>
                    <input type="number" name="price_inr" id="price_inr" step="0.01" required>
                </div>

                <div class="form-group">
                    <label for="stock_quantity">Stock Quantity</label>
                    <input type="number" name="stock_quantity" id="stock_quantity" required>
                </div>

                <div class="form-group">
                    <label for="category_id">Category</label>
                    <select name="category_id" id="category_id" required>
                        <option value="">-- Select Category --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>">
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" name="add_product" class="btn">Add Product</button>
            </form>
        </div>

        <!-- PRODUCT LIST -->
        <h2>Existing Products</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price (₹)</th>
                    <th>Stock</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $p): ?>
                    <tr>
                        <td><?php echo $p['id']; ?></td>
                        <td><?php echo htmlspecialchars($p['name']); ?></td>
                        <td><?php echo htmlspecialchars($p['description']); ?></td>
                        <td>₹<?php echo number_format($p['price_inr'], 2); ?></td>
                        <td><?php echo $p['stock_quantity']; ?></td>
                        <td><?php echo htmlspecialchars($p['category_name']); ?></td>
                        <td>
                            <a href="edit_product.php?id=<?php echo $p['id']; ?>" class="btn btn-secondary">Edit</a>
                            <a href="products.php?delete=<?php echo $p['id']; ?>" class="btn btn-danger" onclick="return confirm('Delete this product?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align:center;">No products found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
