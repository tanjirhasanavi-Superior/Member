<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Task.php';

if (!isset($_SESSION['client_id'])) {
    header('Location: ../views/auth/login.php');
    exit();
}

$conn = getDB();

$taskModel = new Task($conn);

$personalTasks = $taskModel->getTasksByMember(
    $_SESSION['client_id']
);