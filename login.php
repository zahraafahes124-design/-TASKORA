
<?php
$error = $error ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TASKORA | Login</title>
    <link rel="stylesheet" href="/TASKORA/public/css/style.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">
        <h1>TASKORA</h1>
        <p>Welcome back! Let's organize your day.</p>

        <?php if ($error): ?>
            <div class="error-message">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="/TASKORA/public/index.php?page=login">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
            >

            <label>Email Address</label>
            <input type="email" name="email"
                   placeholder="Enter your email" required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Enter your password" required>

            <button type="submit">Sign In</button>
        </form>

        <p class="auth-switch">
            Don't have an account?
            <a href="/TASKORA/public/index.php?page=register">Create account</a>
        </p>
    </div>
</div>

</body>
</html>
