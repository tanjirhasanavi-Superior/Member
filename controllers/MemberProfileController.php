<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Member.php';
require_once __DIR__ . '/../functions/csrf.php';

if (!isset($_SESSION['client_id'])) {
    header('Location: ../views/auth/login.php');
    exit();
}

$conn = getDB();
if (!$conn) {
    http_response_code(500);
    echo "Database connection error";
    exit();
}

$memberModel = new Member($conn);
$memberId = (int)$_SESSION['client_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/member/profile.php');
    exit();
}


$token = $_POST['csrf_token'] ?? '';
if (!verify_csrf_token($token)) {
    header('Location: ../views/member/profile.php?error=csrf');
    exit();
}


$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');

if ($name === '') {
    header('Location: ../views/member/profile.php?error=invalid_name');
    exit();
}


$profilePicPath = null;
if (!empty($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['profile_pic'];

    // Basic upload error check
    if ($file['error'] !== UPLOAD_ERR_OK) {
        header('Location: ../views/member/profile.php?error=upload');
        exit();
    }

  
    $maxBytes = 2 * 1024 * 1024;
    if ($file['size'] > $maxBytes) {
        header('Location: ../views/member/profile.php?error=size');
        exit();
    }


    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!array_key_exists($mime, $allowed)) {
        header('Location: ../views/member/profile.php?error=type');
        exit();
    }

  
    $uploadDir = __DIR__ . '/../uploads/profile_pics';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

  
    $ext = $allowed[$mime];
    $basename = bin2hex(random_bytes(12));
    $filename = $basename . '.' . $ext;
    $destination = $uploadDir . '/' . $filename;

  
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        header('Location: ../views/member/profile.php?error=save');
        exit();
    }

  
    @chmod($destination, 0644);

  
    $profilePicPath = 'uploads/profile_pics/' . $filename;

    
    $existing = $memberModel->getById($memberId);
    if ($existing && !empty($existing['profile_pic'])) {
        $old = __DIR__ . '/../' . $existing['profile_pic'];
        if (is_file($old)) @unlink($old);
    }
}


$ok = $memberModel->updateProfile($memberId, $name, $phone, $profilePicPath ?? $existing['profile_pic'] ?? null);

if ($ok) {
    header('Location: ../views/member/profile.php?success=1');
    exit();
} else {
    header('Location: ../views/member/profile.php?error=save');
    exit();
}
