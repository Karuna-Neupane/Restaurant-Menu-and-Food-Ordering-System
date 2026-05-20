<?php
session_start();
require '../config/db.php';
require '../includes/functions.php';

/* User-only protection */
if (!is_logged_in() || !is_user()) {
    redirect('../auth/login.php');
}

$error = '';
$total = 0;

/* SAVE SELECTED ITEMS FROM CART */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['items'])) {
    $_SESSION['selected_items'] = $_POST['items'];
}

$selected = $_SESSION['selected_items'] ?? [];

/* If no items selected, go back to cart */
if (!$selected) {
    redirect('cart.php');
}

/* FETCH ONLY SELECTED CART ITEMS */
$placeholders = implode(',', array_fill(0, count($selected), '?'));

$stmt = $pdo->prepare("
    SELECT c.menu_id, c.quantity, m.name, m.price
    FROM cart c
    JOIN menu_items m ON c.menu_id = m.id
    WHERE c.user_id = ?
    AND c.menu_id IN ($placeholders)
");

$stmt->execute(array_merge([$_SESSION['user_id']], $selected));
$items = $stmt->fetchAll();

/* PLACE ORDER */
if (isset($_POST['order'])) {

    if (!$items) {
        $error = "No items to place order.";
    } else {
        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $pdo->beginTransaction();
        try {
            /* Insert order */
            $stmt = $pdo->prepare("
                INSERT INTO orders (user_id, total, status)
                VALUES (?, ?, 'pending')
            ");
            $stmt->execute([$_SESSION['user_id'], $total]);
            $orderId = $pdo->lastInsertId();

            /* Insert order items */
            $stmtItem = $pdo->prepare("
                INSERT INTO order_items (order_id, menu_item_id, quantity, price)
                VALUES (?, ?, ?, ?)
            ");

            /* Remove ordered items from cart */
            $stmtDel = $pdo->prepare("
                DELETE FROM cart WHERE user_id = ? AND menu_id = ?
            ");

            foreach ($items as $item) {
                $stmtItem->execute([
                    $orderId,
                    $item['menu_id'],
                    $item['quantity'],
                    $item['price']
                ]);

                $stmtDel->execute([
                    $_SESSION['user_id'],
                    $item['menu_id']
                ]);
            }

            $pdo->commit();

            unset($_SESSION['selected_items']);
            redirect('orders.php');
            exit;

        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Order failed. Please try again.";
        }
    }
}

include '../includes/header.php';
?>

<div class="main-content">
    <div class="container">

        <h2>Checkout</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= sanitize($error) ?></div>
        <?php endif; ?>

        <?php if ($items): ?>

            <table class="table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    $total = 0; // Initialize total before loop
                    foreach ($items as $item):
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal; // Add subtotal to total
                        ?>
                        <tr>
                            <td><?= sanitize($item['name']) ?></td>
                            <td>Rs. <?= number_format($item['price'], 2) ?></td>
                            <td><?= $item['quantity'] ?></td>
                            <td>Rs. <?= number_format($subtotal, 2) ?></td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>

            <div style="margin-top:15px; text-align:right;">
                <h3>Total: Rs. <?= number_format($total, 2) ?></h3>
            </div>

            <div style="margin-top:20px;">
                <a href="cart.php" class="btn btn-primary">Go to Cart</a>

                <form method="post" style="display:inline;">
                    <button type="submit" name="order" class="btn btn-success">
                        Place Order
                    </button>
                </form>
            </div>

        <?php else: ?>
            <p>No items selected.</p>
        <?php endif; ?>

    </div>
</div>

<?php include '../includes/footer.php'; ?>