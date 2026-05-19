<?php

session_start();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Task.php';

if (!isset($_SESSION['user_id'])) {
    exit("Unauthorized");
}

$conn = getDB();
$taskModel = new Task($conn);

$taskId = intval($_POST['task_id'] ?? 0);
$status = $_POST['status'] ?? '';

$result = $taskModel->updateStatus($taskId, $status);

if ($result) {
    echo "Task updated successfully";
} else {
    echo "Failed to update task";
}