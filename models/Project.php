<?php

class Project
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getProjectsByUser($userId)
    {
        $sql = "SELECT DISTINCT p.*
                FROM projects p
                JOIN tasks t ON p.id = t.project_id
                WHERE t.assigned_member_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        return $stmt->get_result();
    }

    public function getProjectById($id)
    {
        $sql = "SELECT * FROM projects WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }
    public function getProjectsByMember($userId)
{
    $sql = "SELECT p.*
            FROM projects p
            JOIN tasks t ON t.project_id = p.id
            WHERE t.assigned_member_id = ?
            GROUP BY p.id";

    $stmt = $this->conn->prepare($sql);

    if (!$stmt) {
        die("SQL Error: " . $this->conn->error);
    }

    $stmt->bind_param("i", $userId);
    $stmt->execute();

    return $stmt->get_result();
}
}

?>
