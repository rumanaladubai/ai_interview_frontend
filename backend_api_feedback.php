<?php
/**
 * backend_api_feedback.php
 * FINAL FIXED VERSION — 100% stable evaluation backend
 */

header('Content-Type: application/json');

require __DIR__ . '/vendor/autoload.php';
require 'config.php';
require_login();

use GuzzleHttp\Client;

/* ------------------------------
   Read Input
------------------------------ */
$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!$data || !isset($data["transcript"])) {
    echo json_encode(["error" => "Transcript missing"]);
    exit;
}

$transcript = $data["transcript"];
if (!is_array($transcript)) {
    echo json_encode(["error" => "Transcript must be an array"]);
    exit;
}

/* ------------------------------
   Convert transcript → Q/A pairs
------------------------------ */
$qaPairs = [];
$currentQuestion = "";

foreach ($transcript as $msg) {

    $role = $msg["role"] ?? "";
    $content = trim($msg["content"] ?? "");

    if ($role === "assistant" && $content !== "") {
        // store last question
        $currentQuestion = substr($content, 0, 400);
    }

    if ($role === "user" && $content !== "") {
        $qaPairs[] = [
            "question" => $currentQuestion,
            "answer"   => substr($content, 0, 600)
        ];
    }
}

/* ------------------------------
   Validate API KEY
------------------------------ */
$apiKey = $_ENV['GROQ_API_KEY'] ?? getenv('GROQ_API_KEY');
if (!$apiKey) {
    echo json_encode(["error" => "Missing GROQ_API_KEY"]);
    exit;
}

/* ------------------------------
   Groq Client
------------------------------ */
$client = new Client([
    'base_uri' => 'https://api.groq.com/openai/v1/',
    'timeout'  => 70
]);

/* ------------------------------
   Groq Call Function
------------------------------ */
function evaluateBatch($client, $apiKey, $qaChunk)
{
    $evaluationPrompt = "
Return ONLY a JSON object following EXACTLY this schema:

{
  \"feedback\": [
    {
      \"question\": \"string\",
      \"answer\": \"string\",
      \"score\": number,      // score MUST be between 0 and 100
      \"feedback\": [\"point1\", \"point2\"],
      \"tips\": [\"tip1\", \"tip2\"]
    }
  ]
}

RULES:
- Score MUST be from 0 to 100
- Good answers must get high scores (80-100)
- Decent answers 60–79
- Weak answers 40–59
- Very weak answers 0–39
- JSON ONLY. No markdown, no extra text.
- Evaluate EACH question-answer pair strictly.
";

    $messages = [
        ["role" => "system", "content" => "You are an expert interview evaluator. Always return VALID JSON ONLY."],
        ["role" => "user",   "content" => $evaluationPrompt],
        ["role" => "user",   "content" => json_encode($qaChunk, JSON_UNESCAPED_UNICODE)]
    ];

    $response = $client->post("chat/completions", [
        "headers" => [
            "Authorization" => "Bearer $apiKey",
            "Content-Type" => "application/json"
        ],
        "json" => [
            "model" => "llama-3.3-70b-versatile",
            "messages" => $messages,
            "temperature" => 0.15,
            "max_tokens" => 5000,
            "response_format" => ["type" => "json_object"]
        ]
    ]);

    $json = json_decode($response->getBody(), true);

    $content = $json["choices"][0]["message"]["content"] ?? "";
    $decoded = json_decode(trim($content), true);

    if (!$decoded || !isset($decoded["feedback"])) {
        return [
            "feedback" => [],
            "error" => "Invalid JSON returned by AI"
        ];
    }

    // fix any invalid scores
    foreach ($decoded["feedback"] as &$item) {
        if (!isset($item["score"])) $item["score"] = 0;

        // force score range 0-100
        if ($item["score"] < 0)   $item["score"] = 0;
        if ($item["score"] > 100) $item["score"] = 100;
    }

    return $decoded;
}

/* ------------------------------
   Split into batches of 5 Q/A
------------------------------ */
$chunks = array_chunk($qaPairs, 5);
$allFeedback = [];

/* ------------------------------
   Process Each Batch
------------------------------ */
foreach ($chunks as $chunkIndex => $chunk) {

    try {
        $result = evaluateBatch($client, $apiKey, $chunk);

        if (isset($result["feedback"])) {
            $allFeedback = array_merge($allFeedback, $result["feedback"]);
        }

    } catch (Throwable $e) {
        $allFeedback[] = [
            "question" => "Error in batch " . ($chunkIndex + 1),
            "answer" => "",
            "score" => 0,
            "feedback" => [
                "Error occurred: " . $e->getMessage()
            ],
            "tips" => [
                "Retry this batch manually"
            ]
        ];
    }
}


/* ------------------------------
   Final Output
------------------------------ */
echo json_encode([
    "feedback" => $allFeedback
], JSON_UNESCAPED_UNICODE);

exit;

?>
