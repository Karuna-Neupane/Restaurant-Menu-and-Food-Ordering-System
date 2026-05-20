<?php
session_start();
require '../config/db.php';
require '../includes/functions.php';

/* User-only protection */
if (!is_logged_in() || !is_user())
    redirect('../auth/login.php');

include '../includes/header.php';

$stmt = $pdo->prepare("
    SELECT c.menu_id, c.quantity, m.name, m.price
    FROM cart c
    JOIN menu_items m ON c.menu_id = m.id
    WHERE c.user_id = ?
");
$stmt->execute([$_SESSION['user_id']]);
$cartItems = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="container">

        <h2>My Cart</h2>

        <?php if (!$cartItems): ?>
            <p>Your cart is empty.</p>
            <a href="menu.php" class="btn btn-primary">Go to Menu</a>
        <?php else: ?>

            <form id="cart-form" method="post" action="checkout.php">
                <table>
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="select-all"></th>
                            <th>Item</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        $total = 0;
                        foreach ($cartItems as $item):
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                            ?>

                            <tr>
                                <td><input type="checkbox" class="item-checkbox" name="items[]" value="<?= $item['menu_id'] ?>">
                                </td>
                                <td><?= sanitize($item['name']) ?></td>
                                <td>Rs. <?= number_format($item['price'], 2) ?></td>
                                <td>
                                    <button type="button" class="qty-btn" data-id="<?= $item['menu_id'] ?>"
                                        data-action="decrease">-</button>
                                    <span id="qty-<?= $item['menu_id'] ?>"><?= $item['quantity'] ?></span>
                                    <button type="button" class="qty-btn" data-id="<?= $item['menu_id'] ?>"
                                        data-action="increase">+</button>
                                </td>
                                <td>Rs. <span class="subtotal" id="subtotal-<?= $item['menu_id'] ?>"
                                        data-price="<?= $item['price'] ?>"> <?= number_format($subtotal, 2) ?>
                                    </span>
                                </td>
                            </tr>


                        <?php endforeach; ?>
                    </tbody>
                </table>

                <div style="margin-top:20px; text-align:right;">
                    <h3 id="cart-total">Total: Rs. <?= number_format($total, 2) ?></h3>
                </div>

                <a href="menu.php" class="btn btn-primary">Continue Shopping</a>
                <button type="submit" class="btn btn-success">Proceed to Order</button>

            </form>
        <?php endif; ?>

    </div>
</div>

<script src="../assets/js/cart.js"></script>
<?php include '../includes/footer.php'; ?>