<?php

class Task
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

      public function getTasksByProject($projectId)
    {
        $sql = "SELECT id, title, status, project_id
                FROM tasks
                WHERE project_id = ?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            die("SQL ERROR: " . $this->conn->error);
        }

        $stmt->bind_param("i", $projectId);
        $stmt->execute();

        return $stmt->get_result();
    }

    public function updateStatus($taskId, $status)
    {
        $sql = "UPDATE tasks SET status=? WHERE id=?";

        $stmt = $this->conn->prepare($sql);

        if (!$stmt) {
            die("SQL ERROR: " . $this->conn->error);
        }

        $stmt->bind_param("si", $status, $taskId);

        return $stmt->execute();
    }

  

}