<?php
session_start();
require '../config/db.php';
require '../includes/functions.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf($_POST['csrf_token']))
        die("CSRF error");

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($name && $email && $password) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email=?");
        $stmt->execute([$email]);

        if ($stmt->rowCount()) {
            $message = "<p class='alert alert-error'>Email already exists</p>";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare(
                "INSERT INTO users (name,email,password) VALUES (?,?,?)"
            );
            $stmt->execute([$name, $email, $hash]);

            // Don't log the user in automatically
            $message = "<p class='alert alert-success'>Registration successful! Please <a href='login.php'>login</a> to continue.</p>";
        }
    } else {
        $message = "<p class='alert alert-error'>All fields are required</p>";
    }
}

include '../includes/header.php';
?>

<div class="main-content">
    <div class="container">
        <h2>Register</h2>

        <?= $message ?>

        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

            <label>Name</label>
            <input type="text" name="name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <input type="submit" value="Register" class="btn btn-success">
        </form>

        <p>
            Already have an account?
            <a href="login.php">Login</a>
        </p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>