<?php

class Activity
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getProjectActivities($projectId)
    {
        $sql = "SELECT *
                FROM activity_logs
                WHERE project_id = ?
                ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $projectId);

        $stmt->execute();

        return $stmt->get_result();
    }
}
?>