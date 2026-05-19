<?php
session_start();
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Task.php';
require_once __DIR__ . '/../views/project/task_board.php';

header('Content-Type: application/json');

if (!isset($_SESSION['client_id'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit();
}

$conn = getDB();
$taskModel = new Task($conn);

$taskId = intval($_POST['task_id'] ?? 0);
$status = $_POST['status'] ?? '';

$allowed = ['todo','in_progress','review','done','blocked'];

if (!in_array($status, $allowed)) {
    echo json_encode(["status" => "error", "message" => "Invalid status"]);
    exit();
}

$sql = "UPDATE tasks SET status = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $status, $taskId);

if ($stmt->execute()) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}


$data = json_decode(file_get_contents("php://input"), true);


if ($taskId && $status) {
    $taskModel->updateStatus($taskId, $status);
}

echo json_encode(["success" => true]);