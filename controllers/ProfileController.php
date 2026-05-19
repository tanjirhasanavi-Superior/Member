<?php

session_start();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/User.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/auth/login.php");
    exit();
}

$conn = getDB();
$userModel = new User($conn);

$user = $userModel->getById($_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'] ?? '';
   
    $profilePic = $user['profile_pic'] ?? null;

 
    if (!empty($_FILES['profile_pic']['name'])) {

        $uploadDir = __DIR__ . '/../uploads/profile/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . '_' . basename($_FILES['profile_pic']['name']);
        $target = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target)) {
            $profilePic = $fileName;
        }
    }

  
    $userModel->updateProfile(
        $_SESSION['user_id'],
        $name,
       
        $profilePic
    );

   
    if (!empty($_POST['new_password'])) {
        $userModel->changePassword($_SESSION['user_id'], $_POST['new_password']);
    }

  
    header("Location: /member/views/member/profile.php");
    exit();
}