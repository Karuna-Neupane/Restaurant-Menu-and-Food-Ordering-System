<?php
session_start();
require '../config/db.php';
require '../includes/functions.php';

/* User-only protection */
if (!is_logged_in() || !is_user()) {
    redirect('../auth/login.php');
}

include '../includes/header.php';

/* Filters */
$search = trim($_GET['search'] ?? '');
$cuisine = trim($_GET['cuisine'] ?? '');
$minPrice = $_GET['min_price'] ?? '';
$maxPrice = $_GET['max_price'] ?? '';
$available = isset($_GET['available']) ? 1 : '';

/* Get cuisines */
$cuisines = $pdo->query(
    "SELECT DISTINCT cuisine FROM menu_items 
     WHERE cuisine IS NOT NULL AND cuisine != ''"
)->fetchAll(PDO::FETCH_COLUMN);

/* Build query */
$sql = "SELECT * FROM menu_items WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= " AND name LIKE ?";
    $params[] = $search . '%';
}

if ($cuisine !== '') {
    $sql .= " AND cuisine = ?";
    $params[] = $cuisine;
}

if ($minPrice !== '') {
    $sql .= " AND price >= ?";
    $params[] = $minPrice;
}

if ($maxPrice !== '') {
    $sql .= " AND price <= ?";
    $params[] = $maxPrice;
}

if ($available) {
    $sql .= " AND available = 1";
}

$sql .= " ORDER BY name ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$menuItems = $stmt->fetchAll();
?>

<div class="main-content">
    <div class="container">

        <h2>Menu</h2>

        <!-- NAV ACTIONS -->
        <div style="margin-bottom:20px;">
            <a href="cart.php" class="btn btn-warning">View Cart</a>
            <a href="orders.php" class="btn btn-primary">My Orders</a>
        </div>

        <!-- SEARCH -->
        <form method="get" class="search-bar">
            <input type="text" name="search" placeholder="Search by name" value="<?= sanitize($search) ?>">

            <select name="cuisine">
                <option value="">All Cuisines</option>
                <?php foreach ($cuisines as $c): ?>
                    <option value="<?= sanitize($c) ?>" <?= $cuisine === $c ? 'selected' : '' ?>>
                        <?= sanitize($c) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="number" step="0.01" name="min_price" placeholder="Min Price"
                value="<?= sanitize($minPrice) ?>">

            <input type="number" step="0.01" name="max_price" placeholder="Max Price"
                value="<?= sanitize($maxPrice) ?>">

            <div class="checkbox-row">
                <label>
                    <input type="checkbox" name="available" <?= $available ? 'checked' : '' ?>>
                    Available
                </label>
            </div>

            <button class="btn btn-success">Search</button>
        </form>

        <!-- MENU LIST -->
        <?php if (!$menuItems): ?>
            <p>No items found.</p>
        <?php else: ?>
            <div class="menu-grid">
                <?php foreach ($menuItems as $item): ?>
                    <div class="menu-card">
                        <h3><?= sanitize($item['name']) ?></h3>
                        <p><?= sanitize($item['cuisine']) ?></p>
                        <p class="price">Rs. <?= number_format($item['price'], 2) ?></p>

                        <?php if ($item['available']): ?>
                            <button class="btn btn-success add-to-cart" data-id="<?= $item['id'] ?>">
                                Add to Cart
                            </button>
                        <?php else: ?>
                            <span style="color:red;">Not Available</span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</div>

<script src="../assets/js/cart.js"></script>

<?php include '../includes/footer.php'; ?>