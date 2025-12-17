<?php
// api/tts.php
require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config.php';
require_login();

use Dotenv\Dotenv;
use GuzzleHttp\Client;

header('Content-Type: application/json');

// load env (already loaded in config, but safe)
$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->safeLoad();

$input = json_decode(file_get_contents('php://input'), true);
$text = trim($input['text'] ?? '');
$voice = trim($input['voice'] ?? 'default');

if ($text === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Missing text']);
    exit;
}

// get Groq key from .env
$apiKey = $_ENV['GROQ_API_KEY'] ?? null;
if (!$apiKey) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'GROQ_API_KEY not set']);
    exit;
}

$client = new Client();

try {
    // Example request for Groq TTS (adjust to real API if different)
    $resp = $client->post('https://api.groq.com/v1/audio/speech', [
        'headers' => [
            'Authorization' => 'Bearer ' . $apiKey,
            'Content-Type' => 'application/json',
        ],
        'json' => [
            // model name, voice, and input text — adjust if Groq's schema differs
            'model' => 'gpt-tts-1',      // example; change if your Groq TTS model is different
            'voice' => $voice,
            'input' => $text,
            'format' => 'mp3',
            'sample_rate' => 24000
        ],
        'timeout' => 30
    ]);

    $data = json_decode($resp->getBody(), true);

    // Many TTS endpoints return either:
    //  - a direct URL to the audio, or
    //  - a base64-encoded audio blob.
    // We'll try to handle both.

    // Example shape expectations:
    // $data['audio_base64'] OR $data['url']

    if (!empty($data['audio_base64'])) {
        echo json_encode(['success' => true, 'audio_base64' => $data['audio_base64']]);
        exit;
    } elseif (!empty($data['url'])) {
        echo json_encode(['success' => true, 'audio_url' => $data['url']]);
        exit;
    } else {
        // If the API returned raw binary, you'll need to adapt to write a temp file and return its URL.
        // Fallback: if the response is binary MP3 we can base64 it here
        $raw = (string) $resp->getBody();
        if ($raw !== '') {
            $b64 = base64_encode($raw);
            echo json_encode(['success' => true, 'audio_base64' => $b64]);
            exit;
        }
    }

    // Unknown response shape
    echo json_encode(['success' => false, 'error' => 'Unexpected TTS response', 'raw' => $data]);

} catch (Exception $e) {
    error_log("TTS Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'TTS request failed: ' . $e->getMessage()]);
}
