<?php

class Message
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getMessages($projectId)
    {
        $sql = "SELECT *
                FROM project_messages
                WHERE project_id = ?
                ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $projectId);

        $stmt->execute();

        return $stmt->get_result();
    }

    public function sendMessage(
        $projectId,
        $clientId,
        $message
    ) {

        $sql = "INSERT INTO project_messages
                (project_id, client_id, message)
                VALUES (?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "iis",
            $projectId,
            $clientId,
            $message
        );

        return $stmt->execute();
    }
}
?>