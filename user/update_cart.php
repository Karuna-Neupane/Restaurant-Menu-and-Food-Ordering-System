<?php
session_start();
require '../config/db.php';
require '../includes/functions.php';

header('Content-Type: application/json');

/* User-only protection */
if (!is_logged_in() || !is_user()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if (!isset($_POST['menu_id'], $_POST['action'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$user_id = $_SESSION['user_id'];
$menu_id = (int) $_POST['menu_id'];
$action = $_POST['action'];

/* Fetch current cart item */
$stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND menu_id = ?");
$stmt->execute([$user_id, $menu_id]);
$item = $stmt->fetch();

if (!$item) {
    echo json_encode(['success' => false, 'message' => 'Item not in cart']);
    exit;
}

$quantity = $item['quantity'];

if ($action === 'increase') {
    $quantity++;
} elseif ($action === 'decrease') {
    $quantity--;
    if ($quantity < 1)
        $quantity = 1; // prevent zero or negative
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
    exit;
}

/* Update cart quantity */
$stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
$stmt->execute([$quantity, $item['id']]);

echo json_encode([
    'success' => true,
    'quantity' => $quantity
]);
?>