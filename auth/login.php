<?php
session_start();

require '../config/db.php';
require '../includes/functions.php';

$message = '';

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!check_csrf($_POST['csrf_token'])) {
        die("CSRF validation failed");
    }

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($email && $password) {

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {

            // Store session data
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            // Redirect by role
            if ($user['role'] === 'admin') {
                redirect('../admin/dashboard.php');
            } else {
                redirect('../user/menu.php');
            }

        } else {
            $message = "<div class='alert alert-error'>Invalid email or password</div>";
        }

    } else {
        $message = "<div class='alert alert-error'>All fields are required</div>";
    }
}

include '../includes/header.php';
?>

<div class="main-content">
    <div class="container">

        <h2>Login</h2>

        <?= $message ?>

        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <input type="submit" value="Login" class="btn btn-primary">
        </form>

        <p>
            Don’t have an account?
            <a href="register.php">Register here</a>
        </p>

    </div>
</div>

<?php include '../includes/footer.php'; ?>