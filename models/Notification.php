<?php

class Notification {
    private $conn;
    public function __construct($db){ $this->conn = $db; }

    public function listForUser(int $userId) {
        $sql = "SELECT id, type, payload, is_read, created_at FROM notifications WHERE user_id = ? ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) { error_log("Notification::listForUser prepare: ".$this->conn->error); return false; }
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $res = $stmt->get_result();
        $stmt->close();
        return $res;
    }

    public function markRead(int $id, int $userId) {
        $sql = "UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?";
        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) { error_log("Notification::markRead prepare: ".$this->conn->error); return false; }
        $stmt->bind_param("ii", $id, $userId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
?>
