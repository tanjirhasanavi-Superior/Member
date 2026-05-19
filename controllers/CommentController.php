<?php
session_start();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Comment.php';

header("Content-Type: application/json");

$conn = getDB();
$comment = new Comment($conn);

if ($_POST['action'] == "add") {

    $ok = $comment->add(
        $_POST['task_id'],
        $_SESSION['member_id'],
        $_POST['comment']
    );

    echo json_encode(["status" => $ok ? "success" : "error"]);
    exit();
}