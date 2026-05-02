<?php
require_once '../config.php';
check_auth('admin');

// Handle Add/Edit Category
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_category'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $category_id = $_POST['category_id'];

    if (empty($category_id)) {
        $sql = "INSERT INTO categories (name, description) VALUES (?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $description]);
    } else {
        $sql = "UPDATE categories SET name=?, description=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $description, $category_id]);
    }
    header("location: categories.php");
    exit;
}

// Handle Delete Category
if (isset($_GET['delete'])) {
    // Note: In a real app, you'd check if any products are using this category first.
    $id = $_GET['delete'];
    $sql = "DELETE FROM categories WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    header("location: categories.php");
    exit;
}

// Fetch categories
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

$edit_category = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $edit_category = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Categories</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include 'admin_header.php'; ?>
    <div class="container">
        <h1>Manage Categories</h1>

        <div class="form-wrapper" style="max-width: none; margin: 2rem 0;">
            <h2><?php echo $edit_category ? 'Edit Category' : 'Add New Category'; ?></h2>
            <form action="categories.php" method="post">
                <input type="hidden" name="category_id" value="<?php echo $edit_category['id'] ?? ''; ?>">
                <div class="form-group">
                    <label>Category Name</label>
                    <input type="text" name="name" value="<?php echo $edit_category['name'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description"><?php echo $edit_category['description'] ?? ''; ?></textarea>
                </div>
                <button type="submit" name="save_category" class="btn"><?php echo $edit_category ? 'Update' : 'Add'; ?></button>
                <?php if($edit_category): ?>
                 <a href="categories.php" class="btn btn-secondary">Cancel Edit</a>
                 <?php endif; ?>
            </form>
        </div>

        <h2>Existing Categories</h2>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($categories as $category): ?>
                <tr>
                    <td><?php echo htmlspecialchars($category['name']); ?></td>
                    <td><?php echo htmlspecialchars($category['description']); ?></td>
                    <td>
                        <a href="categories.php?edit=<?php echo $category['id']; ?>" class="btn btn-secondary">Edit</a>
                        <a href="categories.php?delete=<?php echo $category['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
