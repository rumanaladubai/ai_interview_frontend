<?php
require __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config.php';
require_login();

use GuzzleHttp\Client;

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$attempt_id = $input['attempt_id'] ?? null;

if (!$attempt_id) {
    echo json_encode(['success'=>false,'error'=>'Missing attempt id']);
    exit;
}

$stmt = $pdo->prepare("
    SELECT question, answer, ai_feedback, ai_score
    FROM answers
    WHERE attempt_id=?
    ORDER BY question_index
");
$stmt->execute([$attempt_id]);
$answers = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$answers) {
    echo json_encode(['success'=>false,'error'=>'No answers found']);
    exit;
}

$summary = "Analyze the interview and return STRICT JSON ONLY:

{
  \"overall_feedback\": \"short summary\",
  \"overall_score\": 0-10,
  \"mistakes\": [\"mistake 1\", \"mistake 2\"],
  \"improvement_tips\": [\"tip 1\", \"tip 2\"]
}

DATA:
";

foreach ($answers as $i => $a) {
    $summary .= "Q".($i+1).": {$a['question']}
A: {$a['answer']}
Feedback: {$a['ai_feedback']}
Score: {$a['ai_score']}

";
}

$apiKey = $_ENV['GROQ_API_KEY'];
$client = new Client();

try {

    $response = $client->post("https://api.groq.com/openai/v1/chat/completions", [
        'headers' => [
            'Authorization' => "Bearer $apiKey",
            'Content-Type' => 'application/json'
        ],
        'json' => [
            'model' => 'llama-3.3-70b-versatile',
            'messages' => [
                ['role' => 'system', 'content' => 'Return JSON only. No extra text.'],
                ['role' => 'user', 'content' => $summary]
            ],
            'temperature' => 0.2
        ]
    ]);

    $data = json_decode($response->getBody(), true);
    $content = $data['choices'][0]['message']['content'] ?? '';

    preg_match('/\{.*\}/s', $content, $m);
    $parsed = json_decode($m[0] ?? '{}', true);

    $overall_feedback = $parsed['overall_feedback'] ?? "No summary";
    $overall_score = $parsed['overall_score'] ?? null;
    $mistakes = json_encode($parsed['mistakes'] ?? []);
    $tips = json_encode($parsed['improvement_tips'] ?? []);

} catch (Exception $e) {
    echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
    exit;
}

$stmt = $pdo->prepare("
    UPDATE attempts
    SET finished_at = NOW(),
        overall_score = ?,
        feedback = ?,
        mistakes = ?,
        improvement_tips = ?
    WHERE id=?
");
$stmt->execute([$overall_score, $overall_feedback, $mistakes, $tips, $attempt_id]);

echo json_encode([
    'success' => true,
    'overall_score' => $overall_score,
    'overall_feedback' => $overall_feedback
]);
