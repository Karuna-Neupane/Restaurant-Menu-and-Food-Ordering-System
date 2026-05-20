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

/* Update Order Status */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    if (!check_csrf($_POST['csrf_token']))
        die("CSRF token mismatch");

    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status=? WHERE id=?");
    $success = $stmt->execute([$status, $order_id]) ? "Order status updated!" : "Failed to update status.";
}

/* Fetch Orders */
$orders = $pdo->query("
    SELECT o.*, u.name AS username
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    ORDER BY o.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="main-content">
    <div class="container">
        <h2>Manage Orders</h2>
        <?php if ($success)
            echo "<p class='success'>{$success}</p>"; ?>
        <?php if ($error)
            echo "<p class='error'>{$error}</p>"; ?>

        <!-- Back to Dashboard -->
        <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>

        <table>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Items</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($orders as $order): ?>

                <tr>
                    <td><?= sanitize($order['id']) ?></td>
                    <td><?= sanitize($order['username']) ?></td>
                    
                    <td>
                        <?php
                        $itemsStmt = $pdo->prepare("
                            SELECT m.name, oi.quantity 
                            FROM order_items oi 
                            JOIN menu_items m ON oi.menu_item_id = m.id 
                            WHERE oi.order_id = ?
                        ");
                        $itemsStmt->execute([$order['id']]);
                        $items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($items as $i) {
                            echo sanitize($i['name']) . " x " . sanitize($i['quantity']) . "<br>";
                        }
                        ?>
                    </td>

                    <td>Rs. <?= number_format($order['total'], 2) ?></td>
                    <td><?= ucfirst(sanitize($order['status'])) ?></td>
                    <td><?= sanitize($order['created_at']) ?></td>
                    
                    <td>
                        <form method="post">
                            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">

                            <select name="status">
                                <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="preparing" <?= $order['status'] == 'preparing' ? 'selected' : '' ?>>Preparing</option>
                                <option value="completed" <?= $order['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            </select>

                            <input type="submit" name="update" value="Update">

                        </form>
                    </td>
                    
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>