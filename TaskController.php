
<?php

require_once __DIR__ . "/../models/Task.php";

class TaskController
{
    private $task;

    public function __construct($pdo)
    {
        $this->task = new Task($pdo);
    }

    // Get tasks with search and filters
    public function getTasks($userId, $filters = [])
    {
        return $this->task->getAll($userId, $filters);
    }

    // Create task
    public function createTask($data, $userId)
    {
        $title = trim($data['title'] ?? '');

        if ($title === '') {
            return "Task title is required.";
        }

        $priority = $data['priority'] ?? 'Medium';
        $status = $data['status'] ?? 'Pending';

        if (!in_array($priority, ['Low', 'Medium', 'High'], true)) {
            return "Invalid priority.";
        }

        if (!in_array($status, ['Pending', 'In Progress', 'Completed'], true)) {
            return "Invalid status.";
        }

        $taskData = [
            'title' => $title,
            'description' => trim($data['description'] ?? ''),
            'priority' => $priority,
            'status' => $status,
            'due_date' => $data['due_date'] ?? ''
        ];

        return $this->task->create($taskData, $userId);
    }

    // Delete task
    public function deleteTask($taskId, $userId)
    {
        return $this->task->delete($taskId, $userId);
    }

    // Update task
    public function updateTask($taskId, $data, $userId)
    {
        $title = trim($data['title'] ?? '');

        if ($title === '') {
            return "Task title is required.";
        }

        $priority = $data['priority'] ?? 'Medium';
        $status = $data['status'] ?? 'Pending';

        if (!in_array($priority, ['Low', 'Medium', 'High'], true)) {
            return "Invalid priority.";
        }

        if (!in_array($status, ['Pending', 'In Progress', 'Completed'], true)) {
            return "Invalid status.";
        }

        $taskData = [
            'title' => $title,
            'description' => trim($data['description'] ?? ''),
            'priority' => $priority,
            'status' => $status,
            'due_date' => $data['due_date'] ?? ''
        ];

        return $this->task->update($taskId, $taskData, $userId);
    }
}
