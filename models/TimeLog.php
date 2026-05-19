<?php

class TimeLog {
    private $conn;
    public function __construct($db){ $this->conn = $db; }

    public function logHours(int $taskId, int $userId, float $hours, ?string $note) {
        $sql = "INSERT INTO time_logs (task_id, user_id, hours, note) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) { error_log("TimeLog::logHours prepare: ".$this->conn->error); return false; }
        $stmt->bind_param("iids", $taskId, $userId, $hours, $note);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function listByUser(int $userId) {
        $sql = "SELECT tl.*, t.title FROM time_logs tl JOIN tasks t ON tl.task_id = t.id WHERE tl.user_id = ? ORDER BY tl.logged_at DESC";
        $stmt = $this->conn->prepare($sql);
        if ($stmt === false) { error_log("TimeLog::listByUser prepare: ".$this->conn->error); return false; }
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $res = $stmt->get_result();
        $stmt->close();
        return $res;
    }
}
?>
