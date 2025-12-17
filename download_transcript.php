<?php
require "config.php";
require_login();

$interviewId = $_GET['interview_id'] ?? null;
if (!$interviewId) { die("Invalid request"); }

$stmt = $pdo->prepare("SELECT history_json FROM interview_transcripts WHERE interview_id = ?");
$stmt->execute([$interviewId]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) { die("Transcript not found"); }

$filename = "transcript_interview_$interviewId.txt";

header('Content-Type: text/plain');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$history = json_decode($row['history_json'], true);
foreach ($history as $entry) {
    echo strtoupper($entry['role']) . ":\n";
    echo $entry['content'] . "\n\n";
}
exit;
