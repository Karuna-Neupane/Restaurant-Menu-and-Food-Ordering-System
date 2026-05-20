<?php
// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get current filename safely
$currentFile = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Pages where back button should NOT appear
$hideBackButtonFiles = [
    'index.php',
    'login.php',
    'register.php'
];

// Decide if back button should be shown
$showBackButton = !in_array($currentFile, $hideBackButtonFiles);

// Determine safe back URL
$backUrl = $_SERVER['HTTP_REFERER'] ?? '';

$unsafeBackPages = [
    'logout.php',
    'login.php',
    'register.php',
    'checkout.php'
];

$useReferer = true;
foreach ($unsafeBackPages as $page) {
    if (str_contains($backUrl, $page)) {
        $useReferer = false;
        break;
    }
}

// Final back destination
if (!$useReferer || empty($backUrl)) {
    // Role-based fallback
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
        $backUrl = '../admin/dashboard.php';
    } elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'user') {
        $backUrl = '../user/menu.php';
    } else {
        $backUrl = '../public/index.php';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Restaurant System</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <nav class="navbar">
        <div class="nav-left">
            <?php if ($showBackButton): ?>
                <a href="<?= htmlspecialchars($backUrl) ?>" class="back-btn" title="Go Back">&#11013;</a>
            <?php endif; ?>

            <h2>Restaurant System</h2>
        </div>

        <div class="nav-right">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="../auth/logout.php" onclick="return confirmLogout();">Logout</a>
            <?php else: ?>
                <a href="../auth/login.php">Login</a>
                <a href="../auth/register.php">Register</a>
            <?php endif; ?>

            <?php if (isset($_SESSION['name'])): ?>
                <div class="user-greeting">
                    Hello, <?= sanitize($_SESSION['name']) ?>!
                </div>
            <?php endif; ?>
        </div>
    </nav>