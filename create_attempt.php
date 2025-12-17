<?php
require __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config.php';
require_login();

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$interview_id = $input['interview_id'] ?? null;

if (!$interview_id) {
    echo json_encode(['success'=>false, 'error'=>'Missing interview id']);
    exit;
}

$stmt = $pdo->prepare("
    INSERT INTO attempts (interview_id, user_id, started_at)
    VALUES (?, ?, NOW())
");
$stmt->execute([$interview_id, $_SESSION['user_id']]);

echo json_encode([
    'success' => true,
    'attempt_id' => $pdo->lastInsertId()
]);
