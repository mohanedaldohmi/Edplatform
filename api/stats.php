<?php
require_once __DIR__ . '/../app/bootstrap.php';
use App\Core\Database;
header('Content-Type: application/json');
$pdo = Database::connection();

function countTable($pdo, $table) {
    return (int)$pdo->query("SELECT COUNT(*) c FROM {$table}")->fetch()['c'];
}

echo json_encode([
    'posts' => countTable($pdo, 'posts'),
    'pages' => countTable($pdo, 'pages'),
    'users' => countTable($pdo, 'users'),
    'comments' => countTable($pdo, 'comments'),
]);
