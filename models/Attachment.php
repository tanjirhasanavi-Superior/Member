<?php

class Attachment
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function getFiles($projectId)
    {
        $sql = "SELECT *
                FROM attachments
                WHERE project_id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("i", $projectId);

        $stmt->execute();

        return $stmt->get_result();
    }
}
?>