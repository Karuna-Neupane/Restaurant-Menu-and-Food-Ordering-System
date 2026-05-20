<?php
session_start();

require '../config/db.php';
require '../includes/functions.php';

/* User-only protection */
if (!is_logged_in() || !is_user()) {
    redirect('../auth/login.php');
}

$showSuccess = false;
if (!empty($_SESSION['order_success'])) {
    $showSuccess = true;
    unset($_SESSION['order_success']);
}

include '../includes/header.php';

$user_id = $_SESSION['user_id'];

/* Fetch user's orders */
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="main-content">
    <div class="container">
        <h2>My Orders</h2>
        <a href="menu.php" class="btn btn-primary">Go to Menu</a>

        <?php if (empty($orders)): ?>
            <p>You have no orders yet.</p>
        <?php else: ?>

            <?php if ($showSuccess): ?>
                <div class="alert alert-success"> Order placed successfully! </div>
            <?php endif; ?>

            <table>
                <tr>
                    <th>Order ID</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= sanitize($order['id']) ?></td>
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
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>