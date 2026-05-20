<?php
session_start();

require '../config/db.php';
require '../includes/functions.php';

header('Content-Type: application/json');

/* User-only protection */
if (!is_logged_in() || !is_user()) {
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized'
    ]);
    exit;
}

if (!isset($_POST['menu_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request'
    ]);
    exit;
}

$user_id = $_SESSION['user_id'];
$menu_id = (int) $_POST['menu_id'];

/* Check if item already exists in cart */
$stmt = $pdo->prepare(
    "SELECT id, quantity FROM cart WHERE user_id = ? AND menu_id = ?"
);
$stmt->execute([$user_id, $menu_id]);
$item = $stmt->fetch();

if ($item) {
    /* Increase quantity */
    $stmt = $pdo->prepare(
        "UPDATE cart SET quantity = quantity + 1 WHERE id = ?"
    );
    $stmt->execute([$item['id']]);
} else {
    /* Insert new cart item */
    $stmt = $pdo->prepare(
        "INSERT INTO cart (user_id, menu_id, quantity) VALUES (?, ?, 1)"
    );
    $stmt->execute([$user_id, $menu_id]);
}

echo json_encode([
    'success' => true,
    'message' => 'Item added to cart'
]);
?>