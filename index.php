
<?php

$tasks = $tasks ?? [];

$filters = $filters ?? [
    'search' => '',
    'status' => '',
    'priority' => ''
];

// Calculate task statistics
$totalTasks = count($tasks);
$completedTasks = 0;
$pendingTasks = 0;
$inProgressTasks = 0;

foreach ($tasks as $task) {
    if ($task['status'] === 'Completed') {
        $completedTasks++;
    } elseif ($task['status'] === 'Pending') {
        $pendingTasks++;
    } elseif ($task['status'] === 'In Progress') {
        $inProgressTasks++;
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TASKORA | Dashboard</title>

    <link rel="stylesheet" href="/TASKORA/public/css/style.css">
</head>

<body>

<div class="dashboard-container">

    <header class="dashboard-header">

        <div>
            <h1>TASKORA</h1>
            <p>
                Welcome,
                <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?>!
            </p>
        </div>

        <form method="POST" action="index.php?page=logout">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
            >

            <button type="submit">Logout</button>

        </form>

    </header>

    <!-- STATISTICS -->
    <section class="stats-grid">

        <div class="stat-card">
            <h3>Total Tasks</h3>
            <p><?= $totalTasks ?></p>
        </div>

        <div class="stat-card">
            <h3>Pending</h3>
            <p><?= $pendingTasks ?></p>
        </div>

        <div class="stat-card">
            <h3>In Progress</h3>
            <p><?= $inProgressTasks ?></p>
        </div>

        <div class="stat-card">
            <h3>Completed</h3>
            <p><?= $completedTasks ?></p>
        </div>

    </section>

    <!-- TASKS SECTION -->
    <section class="tasks-section">

        <div class="section-heading">

            <div>
                <h2>My Tasks</h2>
                <p>Manage your daily work in one place.</p>
            </div>

            <a
                href="index.php?page=create-task"
                class="add-task-btn"
            >
                + Add New Task
            </a>

        </div>

        <!-- SEARCH AND FILTERS -->
        <form method="GET" action="index.php" class="filter-form">

            <input
                type="hidden"
                name="page"
                value="dashboard"
            >

            <input
                type="text"
                name="search"
                placeholder="Search tasks..."
                value="<?= htmlspecialchars($filters['search']) ?>"
            >

            <select name="status">

                <option value="">All Statuses</option>

                <option value="Pending"
                    <?= $filters['status'] === 'Pending' ? 'selected' : '' ?>>
                    Pending
                </option>

                <option value="In Progress"
                    <?= $filters['status'] === 'In Progress' ? 'selected' : '' ?>>
                    In Progress
                </option>

                <option value="Completed"
                    <?= $filters['status'] === 'Completed' ? 'selected' : '' ?>>
                    Completed
                </option>

            </select>

            <select name="priority">

                <option value="">All Priorities</option>

                <option value="Low"
                    <?= $filters['priority'] === 'Low' ? 'selected' : '' ?>>
                    Low
                </option>

                <option value="Medium"
                    <?= $filters['priority'] === 'Medium' ? 'selected' : '' ?>>
                    Medium
                </option>

                <option value="High"
                    <?= $filters['priority'] === 'High' ? 'selected' : '' ?>>
                    High
                </option>

            </select>

            <button type="submit" class="search-btn">
                Search
            </button>

            <a
                href="index.php?page=dashboard"
                class="clear-btn"
            >
                Clear Filters
            </a>

        </form>

        <!-- TASK LIST -->
        <?php if (empty($tasks)): ?>

            <div class="empty-state">

                <h3>No tasks found</h3>

                <p>
                    Try changing your search or filters,
                    or create a new task.
                </p>

            </div>

        <?php else: ?>

            <div class="task-list">

                <?php foreach ($tasks as $task): ?>

                    <?php
                        $statusClass = '';

                        if ($task['status'] === 'Pending') {
                            $statusClass = 'status-pending';
                        } elseif ($task['status'] === 'In Progress') {
                            $statusClass = 'status-progress';
                        } elseif ($task['status'] === 'Completed') {
                            $statusClass = 'status-completed';
                        }
                    ?>

                    <article class="task-card">

                        <div class="task-info">

                            <h3>
                                <?= htmlspecialchars($task['title']) ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($task['description'] ?? '') ?>
                            </p>

                            <div class="task-meta">

                                <span class="priority-label">
                                    Priority:
                                    <?= htmlspecialchars($task['priority']) ?>
                                </span>

                                <span class="status-badge <?= $statusClass ?>">
                                    <?= htmlspecialchars($task['status']) ?>
                                </span>

                            </div>

                            <?php if (!empty($task['due_date'])): ?>

                                <p class="due-date">
                                    Due:
                                    <?= htmlspecialchars($task['due_date']) ?>
                                </p>

                            <?php endif; ?>

                        </div>

                        <div class="task-actions">

                            <a
                                href="index.php?page=edit-task&id=<?= (int) $task['id'] ?>"
                                class="edit-btn"
                            >
                                Edit
                            </a>

                            <form
                                method="POST"
                                action="index.php?page=delete-task"
                                onsubmit="return confirm('Are you sure you want to delete this task?');"
                            >

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
                                >

                                <input
                                    type="hidden"
                                    name="task_id"
                                    value="<?= (int) $task['id'] ?>"
                                >

                                <button
                                    type="submit"
                                    class="delete-btn"
                                >
                                    Delete
                                </button>

                            </form>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </section>

</div>

</body>
</html>

