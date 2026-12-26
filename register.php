
<?php
$error = $error ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TASKORA | Create Account</title>
    <link rel="stylesheet" href="/TASKORA/public/css/style.css">
</head>
<body>

<div class="auth-container">
    <div class="auth-card">
        <h1>TASKORA</h1>
        <p>Create your account and organize your work.</p>

        <?php if ($error): ?>
            <div class="error-message">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="/TASKORA/public/index.php?page=register">
            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <label>Full Name</label>
            <input type="text" name="name" placeholder="Enter your name" required>

            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="At least 8 characters" required>

            <button type="submit">Create Account</button>
        </form>

        <p class="auth-switch">
            Already have an account?
            <a href="/TASKORA/public/index.php?page=login">Sign in</a>
        </p>
    </div>
</div>

</body>
</html>
