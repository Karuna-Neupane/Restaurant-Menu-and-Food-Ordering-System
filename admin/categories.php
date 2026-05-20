<?php
session_start();
require '../config/db.php';
require '../includes/functions.php';

/* Admin-only protection */
if (!is_logged_in() || !is_admin()) {
    redirect('../auth/login.php');
}

$success = $error = '';

/* HANDLE POST ACTIONS */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!check_csrf($_POST['csrf_token'])) {
        die("CSRF token mismatch");
    }

    // Add Category
    if (isset($_POST['add'])) {
        $name = trim($_POST['name']);
        if ($name) {
            $stmt = $pdo->prepare("INSERT INTO categories(name) VALUES(?)");
            if ($stmt->execute([$name])) {
                header("Location: categories.php?success=added");
                exit;
            }
        }
        header("Location: categories.php?error=add");
        exit;
    }

    // Edit Category
    if (isset($_POST['edit'])) {
        $id = $_POST['id'];
        $name = trim($_POST['name']);
        if ($name) {
            $stmt = $pdo->prepare("UPDATE categories SET name=? WHERE id=?");
            if ($stmt->execute([$name, $id])) {
                header("Location: categories.php?success=updated");
                exit;
            }
        }
        header("Location: categories.php?error=edit");
        exit;
    }

    // Delete Category
    if (isset($_POST['delete'])) {
        $id = $_POST['id'];
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id=?");
        if ($stmt->execute([$id])) {
            header("Location: categories.php?success=deleted");
            exit;
        }
        header("Location: categories.php?error=delete");
        exit;
    }
}

/* HANDLE MESSAGES */
if (isset($_GET['success'])) {
    $success = match ($_GET['success']) {
        'added' => 'Category added successfully!',
        'updated' => 'Category updated successfully!',
        'deleted' => 'Category deleted successfully!',
        default => ''
    };
}

if (isset($_GET['error'])) {
    $error = 'Something went wrong. Please try again.';
}

/* FETCH CATEGORIES */
$categories = $pdo->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="main-content">
    <div class="container">

        <h2>Manage Categories</h2>

        <?php if ($success): ?>
            <p class="success"><?= sanitize($success) ?></p>
        <?php endif; ?>
        <?php if ($error): ?>
            <p class="error"><?= sanitize($error) ?></p>
        <?php endif; ?>

        <!-- Back to Dashboard -->
        <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>

        <h3>Add Category</h3>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <input type="text" name="name" placeholder="Category Name" required>
            <input type="submit" name="add" value="Add Category">
        </form>

        <h3>Existing Categories</h3>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($categories as $cat): ?>
                <tr>
                    <td><?= sanitize($cat['id']) ?></td>
                    <td><?= sanitize($cat['name']) ?></td>
                    <td>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                            <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                            <input type="text" name="name" value="<?= sanitize($cat['name']) ?>" required>
                            <input type="submit" name="edit" value="Edit">
                        </form>

                        <form method="post" style="display:inline;" onsubmit="return confirm('Delete this category?')">
                            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                            <input type="hidden" name="id" value="<?= $cat['id'] ?>">
                            <input type="submit" name="delete" value="Delete">
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

    </div>
</div>

<?php include '../includes/footer.php'; ?>