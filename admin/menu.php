<?php
session_start();
require '../config/db.php';
require '../includes/functions.php';

/* Admin-only protection */
if (!is_logged_in() || !is_admin()) {
    redirect('../auth/login.php');
}

include '../includes/header.php';

$success = $error = '';
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

/* Handle POST actions */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf($_POST['csrf_token']))
        die("CSRF token mismatch");

    $name = trim($_POST['name']);
    $category_id = $_POST['category_id'] ?? null;
    $price = $_POST['price'] ?? null;
    $cuisine = trim($_POST['cuisine'] ?? '');
    $available = isset($_POST['available']) ? 1 : 0;

    // Add Menu Item
    if (isset($_POST['add'])) {
        if ($name && $category_id && $price !== '') {
            $stmt = $pdo->prepare("INSERT INTO menu_items(name,category_id,price,cuisine,available) VALUES(?,?,?,?,?)");
            $success = $stmt->execute([$name, $category_id, $price, $cuisine, $available]) ? "Menu item added!" : "Failed to add item.";
        } else
            $error = "All fields are required!";
    }

    // Edit Menu Item
    if (isset($_POST['edit'])) {
        $id = $_POST['id'];
        if ($name && $category_id && $price !== '') {
            $stmt = $pdo->prepare("UPDATE menu_items SET name=?,category_id=?,price=?,cuisine=?,available=? WHERE id=?");
            $success = $stmt->execute([$name, $category_id, $price, $cuisine, $available, $id]) ? "Menu item updated!" : "Failed to update item.";
        } else
            $error = "All fields are required!";
    }

    // Delete Menu Item
    if (isset($_POST['delete'])) {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id=?");
        $success = $stmt->execute([$id]) ? "Menu item deleted!" : "Failed to delete item.";
    }
}

/* Fetch Menu Items */
$menuItems = $pdo->query("
    SELECT m.*, c.name AS category_name
    FROM menu_items m
    LEFT JOIN categories c ON m.category_id = c.id
    ORDER BY m.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="main-content">
    <div class="container">
        <h2>Manage Menu Items</h2>

        <?php if ($success)
            echo "<p class='success'>{$success}</p>"; ?>
        <?php if ($error)
            echo "<p class='error'>{$error}</p>"; ?>

        <!-- Back to Dashboard -->
        <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>

        <h3>Add Menu Item</h3>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="text" name="name" placeholder="Item Name" required>
            <select name="category_id" required>
                <option value="">Select Category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>"><?= sanitize($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="number" step="0.01" name="price" placeholder="Price (Rs.)" required>
            <input type="text" name="cuisine" placeholder="Cuisine">

            <div class="checkbox-row">
                <input type="checkbox" name="available" id="available">
                <label for="available">Available</label>
            </div>

            <input type="submit" name="add" value="Add">
        </form>

        <h3>Existing Menu Items</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Cuisine</th>
                <th>Available</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($menuItems as $item): ?>
                <tr>
                    <td><?= sanitize($item['id']) ?></td>
                    <td><?= sanitize($item['name']) ?></td>
                    <td><?= sanitize($item['category_name']) ?></td>
                    <td>Rs. <?= number_format($item['price'], 2) ?></td>
                    <td><?= sanitize($item['cuisine']) ?></td>
                    <td><?= $item['available'] ? 'Yes' : 'No' ?></td>
                    <td>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                            <input type="text" name="name" value="<?= sanitize($item['name']) ?>" required>
                            <select name="category_id" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $item['category_id'] ? 'selected' : '' ?>>
                                        <?= sanitize($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <input type="number" step="0.01" name="price" value="<?= $item['price'] ?>" required>
                            <input type="text" name="cuisine" value="<?= sanitize($item['cuisine']) ?>">
                            <div class="checkbox-row">
                                <label><input type="checkbox" name="available" <?= $item['available'] ? 'checked' : '' ?>>
                                    Available</label>
                            </div>
                            <input type="submit" name="edit" value="Edit">
                        </form>
                        <form method="post" style="display:inline;" onsubmit="return confirm('Delete this item?')">
                            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                            <input type="submit" name="delete" value="Delete">
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>