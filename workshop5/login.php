<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // find the user
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();

    // correct password? then log in
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EduSphere</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <header>
        <div class="logo">Edu<span>Sphere</span></div>
        <nav>
            <a href="index.php">Home</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </nav>
    </header>

    <main>
        <div class="main-content">
            <h2>Login</h2>

            <?php if ($error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="post">
                <p>
                    <input type="text" name="username" placeholder="Username">
                </p>
                <p>
                    <input type="password" name="password" placeholder="Password">
                </p>
                <button type="submit" class="btn">Login</button>
            </form>

            <p style="margin-top: 15px;">Don't have an account? <a href="register.php">Register here</a></p>
        </div>
    </main>

    <footer>
        <h3>EduSphere</h3>
        <p>Learn. Explore. Grow.</p>
        <p>&copy; 2026 EduSphere. All Rights Reserved.</p>
    </footer>
</body>
</html>
