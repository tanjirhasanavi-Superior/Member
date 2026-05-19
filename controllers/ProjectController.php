<?php

session_start();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/Task.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/auth/login.php");
    exit();
}

$conn = getDB();

$projectModel = new Project($conn);
$taskModel = new Task($conn);

$projectId = intval($_GET['id'] ?? 0);

$project = $projectModel->getProjectById($projectId);

if (!$project) {
    die("Project not found");
}

$tasks = $taskModel->getTasksByProject($projectId);



$projectId = $_GET['project_id'] ?? 0;

if (!$projectId) {
    die("Project ID missing");
}


$tasksResult = $taskModel->getTasksByProject($projectId);


$tasks = [];

while ($row = $tasksResult->fetch_assoc()) {
    $tasks[] = $row;
}


require_once __DIR__ . '/../views/project/task_board.php';