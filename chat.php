<?php
header('Content-Type: application/json');
require_once 'secrets.php';

// Check if key is configured
if (GEMINI_API_KEY === 'YOUR_API_KEY_HERE') {
    http_response_code(500);
    echo json_encode(['error' => 'API Key not configured. Please add your key to api/secrets.php']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input']);
    exit;
}

$history = $input['history'] ?? [];
$config = $input['config'] ?? [];
$lastUserMessage = $input['message'] ?? '';

// Construct the system prompt
$systemPrompt = "You are an expert technical interviewer. ";
$systemPrompt .= "You are conducting a " . ($config['type'] ?? 'mixed') . " interview for the role of " . ($config['name'] ?? 'Candidate') . ". ";

if (!empty($config['desc'])) {
    $systemPrompt .= "Job Description: " . $config['desc'] . ". ";
}
if (!empty($config['resume'])) {
    $systemPrompt .= "Candidate Resume: " . $config['resume'] . ". ";
}

$systemPrompt .= "Your goal is to assess the candidate's skills and fit. ";
$systemPrompt .= "Ask one question at a time. Be professional but encouraging. ";
$systemPrompt .= "If the user's answer is too short, ask for elaboration. ";
$systemPrompt .= "If the answer is good, acknowledge it briefly and move to the next question. ";
$systemPrompt .= "Do not provide long feedback after every answer, just a quick acknowledgement. ";
$systemPrompt .= "Keep your responses concise (under 100 words) as they will be spoken by text-to-speech.";

// Build Gemini Message Structure
$contents = [];

// Add System Prompt (Gemini Pro doesn't support system role directly in v1beta/models/gemini-pro, 
// so we prepend it to the first user message or keep it as context)
// Better approach for simple chat: Prepend to history.

$messages = [];
$messages[] = ['role' => 'user', 'parts' => [['text' => $systemPrompt . "\n\nStart the interview."]]];
$messages[] = ['role' => 'model', 'parts' => [['text' => "Understood. I am ready to interview the candidate."]]];

foreach ($history as $msg) {
    $role = $msg['role'] === 'user' ? 'user' : 'model';
    $messages[] = ['role' => $role, 'parts' => [['text' => $msg['text']]]];
}

if ($lastUserMessage) {
    $messages[] = ['role' => 'user', 'parts' => [['text' => $lastUserMessage]]];
}

// Call Gemini API
$url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=' . GEMINI_API_KEY;

$data = [
    'contents' => $messages
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200) {
    http_response_code(500);
    echo json_encode(['error' => 'Gemini API Error', 'details' => $response]);
    exit;
}

$json = json_decode($response, true);
$aiText = $json['candidates'][0]['content']['parts'][0]['text'] ?? 'Error generating response.';

echo json_encode(['response' => $aiText]);
?>
