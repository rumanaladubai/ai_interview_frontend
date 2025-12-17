<?php
require __DIR__ . '/vendor/autoload.php';
require 'config.php';
require_login();

$attempt_id = $_GET['attempt_id'] ?? null;
if (!$attempt_id) die('Attempt id missing');

// Fetch attempt
$stmt = $pdo->prepare("
    SELECT a.*, i.title, i.description, u.name
    FROM attempts a
    JOIN interviews i ON a.interview_id = i.id
    JOIN users u ON a.user_id = u.id
    WHERE a.id=?
");
$stmt->execute([$attempt_id]);
$attempt = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$attempt) die('Attempt not found');

// Fetch answers
$stmt = $pdo->prepare("SELECT * FROM answers WHERE attempt_id=? ORDER BY question_index");
$stmt->execute([$attempt_id]);
$answers = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Decode mistakes + tips
$mistakes = json_decode($attempt['mistakes'] ?? '[]', true);
$tips = json_decode($attempt['improvement_tips'] ?? '[]', true);

// Score %
$percentage = $attempt['overall_score'] !== null
    ? round(($attempt['overall_score'] / 10) * 100)
    : 0;
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Interview Report</title>

<style>
/* DASHBOARD MATCHING COLORS */
:root {
    --primary: #7c5fff;
    --primary-hover: #9f8bff;
    --bg: #0d0d0d;
    --card-bg: #1a1a1a;
    --text-light: #aaa;
    --text-muted: #ccc;
    --danger: #ff4d6d;
    --success: #4cd964;
}

body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: var(--bg);
    color: #fff;
}

.container {
    max-width: 1100px;
    margin: auto;
    padding: 2rem;
}

h1, h2, h3 {
    color: var(--primary);
}

.card {
    background: var(--card-bg);
    padding: 1.5rem;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(124, 95, 255, 0.18);
    margin-bottom: 2rem;
}

/* Score Circle */
.score-circle {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    margin: 20px auto;
    background: conic-gradient(var(--primary) <?= $percentage ?>%, #2a2a2a <?= $percentage ?>%);
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 32px;
    font-weight: bold;
    color: #fff;
    box-shadow: 0 0 25px rgba(124, 95, 255, 0.4);
}

.answer-card {
    background: #161616;
    border-left: 4px solid var(--primary);
    padding: 1rem;
    margin-bottom: 1.2rem;
    border-radius: 8px;
}

.answer-card p {
    color: var(--text-light);
}

/* Mistakes Card */
.mistake-item {
    color: var(--danger);
    margin-bottom: 6px;
    font-weight: bold;
}

/* Improvement Tips Card */
.tip-item {
    color: var(--success);
    margin-bottom: 6px;
    font-weight: bold;
}

.button {
    background: var(--primary);
    color: #fff;
    padding: 0.7rem 1.3rem;
    border-radius: 20px;
    font-weight: bold;
    text-decoration: none;
    display: inline-block;
    margin-right: 10px;
    transition: 0.3s;
}

.button:hover {
    background: var(--primary-hover);
}
</style>

</head>
<body>

<div class="container">

    <h1>Interview Report — <?= htmlspecialchars($attempt['title']) ?></h1>

    <p style="color: var(--text-light);">
        Candidate: <strong><?= htmlspecialchars($attempt['name']) ?></strong><br>
        Started: <?= htmlspecialchars($attempt['started_at']) ?><br>
        Finished: <?= htmlspecialchars($attempt['finished_at']) ?>
    </p>

    <!-- Score Circle -->
    <div class="score-circle"><?= $percentage ?>%</div>

    <!-- Overall Feedback -->
    <div class="card">
        <h2>Overall Feedback</h2>
        <p style="color: var(--text-muted);">
            <?= nl2br(htmlspecialchars($attempt['feedback'] ?? 'No feedback available')) ?>
        </p>
    </div>

    <!-- Mistakes -->
    <?php if (!empty($mistakes)): ?>
    <div class="card">
        <h2>Mistakes During Interview</h2>
        <?php foreach ($mistakes as $m): ?>
            <div class="mistake-item">⚠️ <?= htmlspecialchars($m) ?></div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Improvement Tips -->
    <?php if (!empty($tips)): ?>
    <div class="card">
        <h2>Tips for Improvement</h2>
        <?php foreach ($tips as $t): ?>
            <div class="tip-item">✔ <?= htmlspecialchars($t) ?></div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <h2>Answer Breakdown</h2>

    <?php foreach ($answers as $a): ?>
    <div class="answer-card">
        <h3>Q<?= $a['question_index']+1 ?>: <?= htmlspecialchars($a['question']) ?></h3>
        <p><strong>Your Answer:</strong> <?= nl2br(htmlspecialchars($a['answer'])) ?></p>
        <p><strong>AI Feedback:</strong> <?= nl2br(htmlspecialchars($a['ai_feedback'])) ?></p>
        <p><strong>Score:</strong> <?= htmlspecialchars($a['ai_score']) ?>/10</p>
    </div>
    <?php endforeach; ?>

    <a href="dashboard.php" class="button">← Back to Dashboard</a>
    <button onclick="window.print()" class="button">Download / Print PDF</button>

</div>

</body>
</html>
