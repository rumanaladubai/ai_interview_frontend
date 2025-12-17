<?php
require __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config.php';
require_login();

use GuzzleHttp\Client;

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

$attempt_id = $input['attempt_id'] ?? null;
$question_index = $input['question_index'] ?? null;
$question = $input['question'] ?? '';
$answer = $input['answer'] ?? '';

if (!$attempt_id || $question === '' || $answer === '') {
    echo json_encode(['success'=>false, 'error'=>'Missing data']);
    exit;
}

// Save user answer
$stmt = $pdo->prepare("
    INSERT INTO answers (attempt_id, question_index, question, answer)
    VALUES (?, ?, ?, ?)
");
$stmt->execute([$attempt_id, $question_index, $question, $answer]);
$answer_id = $pdo->lastInsertId();

// Prepare AI evaluation via Groq
$apiKey = $_ENV['GROQ_API_KEY'];

$prompt = "Evaluate this interview answer.

Return ONLY JSON with:
{
  \"ai_feedback\": \"(2–3 sentences of constructive feedback)\",
  \"ai_score\": 0–10
}

Question: $question
Answer: $answer
";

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
                ['role'=>'system', 'content'=>'Return ONLY valid JSON. No extra text.'],
                ['role'=>'user', 'content'=>$prompt]
            ],
            'temperature' => 0.2
        ]
    ]);

    $data = json_decode($response->getBody(), true);
    $content = $data['choices'][0]['message']['content'] ?? '{}';
    $parsed = json_decode($content, true);

    $feedback = $parsed['ai_feedback'] ?? "Feedback unavailable";
    $score    = $parsed['ai_score'] ?? null;

} catch (Exception $e) {
    echo json_encode(['success'=>false, 'error'=>$e->getMessage()]);
    exit;
}

// Save AI results
$stmt = $pdo->prepare("UPDATE answers SET ai_feedback=?, ai_score=? WHERE id=?");
$stmt->execute([$feedback, $score, $answer_id]);

echo json_encode([
    'success'=>true,
    'ai_feedback'=>$feedback,
    'ai_score'=>$score
]);
?>
