<?php
session_start();
require '../config/db.php';
require '../includes/functions.php';

/* Admin-only protection */
if (!is_logged_in() || !is_admin()) {
    redirect('../auth/login.php');
}

/* Fetch dashboard stats */
$totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalMenuItems = $pdo->query("SELECT COUNT(*) FROM menu_items")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();

include '../includes/header.php';
?>

<div class="main-content">
    <div class="container">

        <h2>Admin Dashboard</h2>

        <div class="dashboard-cards">

            <div class="card">
                <h3>Total Categories</h3>
                <p><?= $totalCategories ?></p>
                <a href="categories.php" class="btn btn-primary">Manage Categories</a>
            </div>

            <div class="card">
                <h3>Total Menu Items</h3>
                <p><?= $totalMenuItems ?></p>
                <a href="menu.php" class="btn btn-success">Manage Menu</a>
            </div>

            <div class="card">
                <h3>Total Orders</h3>
                <p><?= $totalOrders ?></p>
                <a href="orders.php" class="btn btn-warning">View Orders</a>
            </div>

        </div>

    </div>
</div>

<?php include '../includes/footer.php'; ?>