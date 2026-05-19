<?php

session_start();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Project.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/auth/login.php");
    exit();
}

$conn = getDB();

$projectModel = new Project($conn);

$userId = $_SESSION['user_id'];

/* IMPORTANT: this must return result object */
$projects = $projectModel->getProjectsByMember($userId);

?>