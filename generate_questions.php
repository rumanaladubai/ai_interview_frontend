<?php
require 'config.php';
require_login();

$interview_id = $_POST['interview_id'] ?? null;
if(!$interview_id) exit(json_encode(['success'=>false,'error'=>'No interview ID']));

$stmt = $pdo->prepare("SELECT * FROM interviews WHERE id=?");
$stmt->execute([$interview_id]);
$interview = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$interview) exit(json_encode(['success'=>false,'error'=>'Interview not found']));

if($interview['questions'] && json_decode($interview['questions'],true)){
    echo json_encode(['success'=>true,'questions'=>json_decode($interview['questions'],true)]);
    exit;
}

require 'vendor/autoload.php';
use OpenAI\OpenAI;
$client = new OpenAI($_ENV['OPENAI_API_KEY']);

$prompt = "Generate 5 concise interview questions for:\nTitle: {$interview['title']}\nDescription: {$interview['description']}";
$response = $client->chat()->create([
    'model'=>'gpt-4',
    'messages'=>[['role'=>'user','content'=>$prompt]]
]);

$text = $response->choices[0]->message->content ?? '';
$questions = array_values(array_filter(array_map('trim', explode("\n",$text))));

$stmt = $pdo->prepare("UPDATE interviews SET questions=? WHERE id=?");
$stmt->execute([json_encode($questions), $interview_id]);

echo json_encode(['success'=>true,'questions'=>$questions]);
