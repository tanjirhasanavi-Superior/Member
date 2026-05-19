<?php

session_start();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/User.php';

$conn = getDB();
$userModel = new User($conn);

$action = $_GET['action'] ?? '';


if ($action === 'login') {

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $result = $userModel->login($email);

    if ($result && $result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password_hash'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: ../views/member/dashboard.php");
            exit();
        }
    }

    header("Location: ../views/auth/login.php?error=1");
    exit();
}


if ($action === 'register') {

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';

    $ok = $userModel->register($name, $email, $phone, $password);

    if ($ok) {
        header("Location: ../views/auth/login.php?registered=1");
        exit();
    }

    header("Location: ../views/auth/register.php?error=1");
    exit();
}