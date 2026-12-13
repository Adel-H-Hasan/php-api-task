<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

require __DIR__ . '/db.php';
$method = $_SERVER['REQUEST_METHOD'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$body = json_decode(file_get_contents('php://input'), true) ?? [];
function respond(int $code, array $data): never { http_response_code($code); echo json_encode($data); exit; }

try {
    if ($method === 'GET') {
        if ($id > 0) {
            $q = $pdo->prepare('SELECT * FROM tasks WHERE id = ?'); $q->execute([$id]);
            $task = $q->fetch(); $task ? respond(200, $task) : respond(404, ['error' => 'Task not found']);
        }
        respond(200, $pdo->query('SELECT * FROM tasks ORDER BY id DESC')->fetchAll());
    }

    if ($method === 'POST') {
        $title = trim($body['title'] ?? '');
        if ($title === '') respond(400, ['error' => 'title is required']);
        $q = $pdo->prepare('INSERT INTO tasks (title, description) VALUES (?, ?)');
        $q->execute([$title, $body['description'] ?? null]);
        respond(201, ['id' => (int)$pdo->lastInsertId(), 'message' => 'Task created']);
    }

    if ($method === 'PUT' && $id > 0) {
        $title = trim($body['title'] ?? ''); $status = $body['status'] ?? 'pending';
        if ($title === '' || !in_array($status, ['pending', 'completed'], true)) respond(400, ['error' => 'A title and valid status are required']);
        $q = $pdo->prepare('UPDATE tasks SET title = ?, description = ?, status = ? WHERE id = ?');
        $q->execute([$title, $body['description'] ?? null, $status, $id]);
        $q->rowCount() ? respond(200, ['message' => 'Task updated']) : respond(404, ['error' => 'Task not found']);
    }

    if ($method === 'DELETE' && $id > 0) {
        $q = $pdo->prepare('DELETE FROM tasks WHERE id = ?'); $q->execute([$id]);
        $q->rowCount() ? respond(200, ['message' => 'Task deleted']) : respond(404, ['error' => 'Task not found']);
    }
    respond(405, ['error' => 'Use GET, POST, PUT, or DELETE with an id where needed']);
} catch (Throwable $error) {
    respond(500, ['error' => 'Server error']);
}
