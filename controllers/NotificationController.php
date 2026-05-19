<?php


require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Notification.php';
require_once __DIR__ . '/../functions/csrf.php';

header('Content-Type: application/json');

if (!isset($_SESSION['client_id'])) { echo json_encode(['status'=>'error','message'=>'Unauthorized']); exit(); }
$conn = getDB();
$notif = new Notification($conn);

$action = $_GET['action'] ?? '';

if ($action === 'list') {
    $res = $notif->listForUser((int)$_SESSION['client_id']);
    if ($res === false) { echo json_encode(['status'=>'error']); exit(); }
    $items = [];
    while ($row = $res->fetch_assoc()) $items[] = $row;
    echo json_encode(['status'=>'success','items'=>$items]);
    exit();
}

if ($action === 'mark_read' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verify_csrf_token($token)) { echo json_encode(['status'=>'error','message'=>'Invalid CSRF']); exit(); }
    $id = intval($_POST['id'] ?? 0);
    $ok = $notif->markRead($id, (int)$_SESSION['client_id']);
    echo json_encode(['status'=>$ok ? 'success' : 'error']);
    exit();
}

echo json_encode(['status'=>'error','message'=>'Unknown action']);
exit();
