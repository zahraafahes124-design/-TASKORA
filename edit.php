
<?php
$error = $error ?? null;
$task = $task ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TASKORA | Edit Task</title>
    <link rel="stylesheet" href="/TASKORA/public/css/style.css">
</head>
<body>

<div class="form-container">
    <div class="form-card">

        <h1>Edit Task</h1>
        <p>Update your task details.</p>

        <?php if ($error): ?>
            <div class="error-message">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST"
              action="/TASKORA/public/index.php?page=edit-task&id=<?= (int)($task['id'] ?? 0) ?>">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <label>Task Title</label>
            <input type="text" name="title"
                   value="<?= htmlspecialchars($task['title'] ?? '') ?>"
                   required>

            <label>Description</label>
            <textarea name="description"><?= htmlspecialchars($task['description'] ?? '') ?></textarea>

            <label>Priority</label>
            <select name="priority">
                <?php foreach (['Low', 'Medium', 'High'] as $priority): ?>
                    <option value="<?= $priority ?>"
                        <?= ($task['priority'] ?? 'Medium') === $priority ? 'selected' : '' ?>>
                        <?= $priority ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Status</label>
            <select name="status">
                <?php foreach (['Pending', 'In Progress', 'Completed'] as $status): ?>
                    <option value="<?= $status ?>"
                        <?= ($task['status'] ?? 'Pending') === $status ? 'selected' : '' ?>>
                        <?= $status ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Due Date</label>
            <input type="date" name="due_date"
                   value="<?= htmlspecialchars($task['due_date'] ?? '') ?>">

            <button type="submit">Save Changes</button>
        </form>

        <a href="/TASKORA/public/index.php?page=dashboard">Back to Dashboard</a>

    </div>
</div>

</body>
</html>
