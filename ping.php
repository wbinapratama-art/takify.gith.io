<?php
require __DIR__ . '/bootstrap.php';

header('Content-Type: application/json');

if (!UserSession::check()) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'reason' => 'unauthenticated']);
    exit;
}

try {
    $uid = UserSession::id();
    Database::conn()
        ->prepare('UPDATE users SET last_seen_at = NOW() WHERE id = :id')
        ->execute(['id' => $uid]);
    echo json_encode(['ok' => true, 'ts' => time()]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'reason' => 'db_error']);
}