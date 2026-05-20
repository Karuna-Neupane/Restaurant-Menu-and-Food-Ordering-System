<?php
session_start();

require '../config/db.php';
require '../includes/functions.php';

/*  User-only protection */
if (!is_logged_in() || !is_user()) {
    redirect('../auth/login.php');
}

include '../includes/header.php';

/* Filters */
$search = $_GET['q'] ?? '';
$category = $_GET['category'] ?? '';
$minPrice = $_GET['min_price'] ?? '';
$maxPrice = $_GET['max_price'] ?? '';

/* Fetch categories */
$categories = $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

/* Build search query */
$sql = "
    SELECT m.*, c.name AS category_name
    FROM menu_items m
    LEFT JOIN categories c ON m.category_id = c.id
    WHERE 1
";

$params = [];

if ($search !== '') {
    $sql .= " AND m.name LIKE ?";
    $params[] = "%{$search}%";
}

if ($category !== '') {
    $sql .= " AND m.category_id = ?";
    $params[] = (int) $category;
}

if ($minPrice !== '') {
    $sql .= " AND m.price >= ?";
    $params[] = (float) $minPrice;
}

if ($maxPrice !== '') {
    $sql .= " AND m.price <= ?";
    $params[] = (float) $maxPrice;
}

$sql .= " ORDER BY m.name ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$menuItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="main-content">
    <div class="container">
        <h2>Search Menu</h2>

        <form method="get">
            <input type="text" name="q" placeholder="Search by name" value="<?= sanitize($search) ?>">

            <select name="category">
                <option value="">All Categories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= ($category == $cat['id']) ? 'selected' : '' ?>>
                        <?= sanitize($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="number" name="min_price" placeholder="Min Price" step="0.01"
                value="<?= sanitize($minPrice) ?>">

            <input type="number" name="max_price" placeholder="Max Price" step="0.01"
                value="<?= sanitize($maxPrice) ?>">

            <input type="submit" value="Search" class="btn btn-primary">
        </form>

        <div id="search-results">
            <?php if (!empty($menuItems)): ?>
                <?php foreach ($menuItems as $item): ?>
                    <div class="menu-item">
                        <h4>
                            <?= sanitize($item['name']) ?>
                            ($<?= number_format($item['price'], 2) ?>)
                        </h4>
                        <p>
                            <?= sanitize($item['category_name'] ?? 'Uncategorized') ?>
                            | <?= sanitize($item['cuisine']) ?>
                        </p>
                        <?php if ($item['available']): ?>
                            <button class="add-to-cart btn btn-success" data-id="<?= $item['id'] ?>">
                                Add to Cart
                            </button>
                        <?php else: ?>
                            <span class="text-muted">Not Available</span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No items found.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="../assets/js/cart.js"></script>
<?php include '../includes/footer.php'; ?>