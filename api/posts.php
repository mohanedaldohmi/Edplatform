<?php
require_once __DIR__ . '/../app/bootstrap.php';
use App\Core\Database;
header('Content-Type: application/json');

$pdo = Database::connection();
$action = $_REQUEST['action'] ?? 'list';

if ($action === 'list') {
    $stmt = $pdo->query('SELECT id,title FROM posts ORDER BY id DESC');
    echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    echo json_encode(['success' => false, 'message' => 'CSRF check failed']);
    exit;
}

if ($action === 'create') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $stmt = $pdo->prepare('INSERT INTO posts(title,content,user_id,created_at) VALUES(:title,:content,1,NOW())');
    $stmt->execute(['title' => $title, 'content' => $content]);
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'delete') {
    $stmt = $pdo->prepare('DELETE FROM posts WHERE id=:id');
    $stmt->execute(['id' => (int)($_POST['id'] ?? 0)]);
    echo json_encode(['success' => true]);
    exit;
}
