<?php

class Comment {

    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function add($taskId, $userId, $comment) {

        $sql = "INSERT INTO comments(task_id,user_id,comment) VALUES (?,?,?)";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param("iis", $taskId, $userId, $comment);

        return $stmt->execute();
    }

    public function getByTask($taskId) {

        $sql = "SELECT c.*, u.name 
                FROM comments c 
                JOIN users u ON u.id=c.user_id
                WHERE task_id=? ORDER BY c.id DESC";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) return false;

        $stmt->bind_param("i", $taskId);
        $stmt->execute();

        return $stmt->get_result();
    }
}