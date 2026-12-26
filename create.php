
<?php
$error = $error ?? null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TASKORA | Create Task</title>
    <link rel="stylesheet" href="/TASKORA/public/css/style.css">
</head>
<body>

<div class="form-container">
    <div class="form-card">

        <h1>Create New Task</h1>
        <p>Add a task to your personal workspace.</p>

        <?php if ($error): ?>
            <div class="error-message">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="/TASKORA/public/index.php?page=create-task">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <label>Task Title</label>
            <input type="text" name="title"
                   placeholder="Enter task title" required>

            <label>Description</label>
            <textarea name="description"
                      placeholder="Describe your task"></textarea>

            <label>Priority</label>
            <select name="priority">
                <option value="Low">Low</option>
                <option value="Medium" selected>Medium</option>
                <option value="High">High</option>
            </select>

            <label>Status</label>
            <select name="status">
                <option value="Pending">Pending</option>
                <option value="In Progress">In Progress</option>
                <option value="Completed">Completed</option>
            </select>

            <label>Due Date</label>
            <input type="date" name="due_date">

            <button type="submit">Create Task</button>
        </form>

        <a href="/TASKORA/public/index.php?page=dashboard">Back to Dashboard</a>

    </div>
</div>

</body>
</html>
