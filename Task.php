<?php

class Task
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll($userId, $filters = [])
    {
        $sql = "SELECT * FROM tasks WHERE user_id = ?";
        $params = [$userId];

        // Search
        if (!empty($filters['search'])) {
            $sql .= " AND (title LIKE ? OR description LIKE ?)";
            $search = "%" . $filters['search'] . "%";
            $params[] = $search;
            $params[] = $search;
        }

        // Status filter
        if (in_array($filters['status'] ?? '', [
            'Pending', 'In Progress', 'Completed'
        ], true)) {
            $sql .= " AND status = ?";
            $params[] = $filters['status'];
        }

        // Priority filter
        if (in_array($filters['priority'] ?? '', [
            'Low', 'Medium', 'High'
        ], true)) {
            $sql .= " AND priority = ?";
            $params[] = $filters['priority'];
        }

        $sql .= " ORDER BY created_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function create($data, $userId)
    {
        $sql = "INSERT INTO tasks
                (user_id, title, description, priority, status, due_date)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $userId,
            $data['title'],
            $data['description'],
            $data['priority'],
            $data['status'],
            $data['due_date'] ?: null
        ]);
    }

    public function delete($taskId, $userId)
    {
        $sql = "DELETE FROM tasks WHERE id = ? AND user_id = ?";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$taskId, $userId]);
    }

    public function update($taskId, $data, $userId)
    {
        $sql = "UPDATE tasks
                SET title = ?, description = ?, priority = ?,
                    status = ?, due_date = ?
                WHERE id = ? AND user_id = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $data['title'],
            $data['description'],
            $data['priority'],
            $data['status'],
            $data['due_date'] ?: null,
            $taskId,
            $userId
        ]);
    }
}

