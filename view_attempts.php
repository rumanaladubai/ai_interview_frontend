<?php
require 'config.php';

// If session_start() is not in config.php, add: session_start();

// 🔐 Only admins allowed
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? 'user') !== 'admin') {
    header('Location: admin_login.php');
    exit;
}

$adminId = $_SESSION['user_id'];
$message = '';
$selectedAttempt = null;
$selectedAnswers = [];

// If a specific attempt is requested
if (isset($_GET['attempt_id'])) {
    $attemptId = (int)$_GET['attempt_id'];

    if ($attemptId > 0) {
        // Fetch attempt with user & interview info
        $stmt = $pdo->prepare("
            SELECT a.*, 
                   u.name AS user_name, u.email AS user_email,
                   i.title AS interview_title
            FROM attempts a
            LEFT JOIN users u ON a.user_id = u.id
            LEFT JOIN interviews i ON a.interview_id = i.id
            WHERE a.id = ?
        ");
        $stmt->execute([$attemptId]);
        $selectedAttempt = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($selectedAttempt) {
            // Fetch answers for this attempt
            $stmt = $pdo->prepare("
                SELECT * FROM answers
                WHERE attempt_id = ?
                ORDER BY question_index ASC, id ASC
            ");
            $stmt->execute([$attemptId]);
            $selectedAnswers = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $message = "Attempt not found.";
        }
    }
}

// Fetch recent attempts for listing
$stmt = $pdo->query("
    SELECT a.*, 
           u.name AS user_name, u.email AS user_email,
           i.title AS interview_title
    FROM attempts a
    LEFT JOIN users u ON a.user_id = u.id
    LEFT JOIN interviews i ON a.interview_id = i.id
    ORDER BY a.id DESC
    LIMIT 50
");
$attempts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>View Attempts - Admin Panel</title>
<style>
body {
  margin:0; padding:0;
  background:#0d0d0d;
  font-family:'Segoe UI', Tahoma, sans-serif;
  color:white;
}

.topbar {
  background:#111;
  padding:1rem 2rem;
  display:flex;
  justify-content:space-between;
  align-items:center;
  border-bottom:1px solid #333;
}
.logo { font-size:1.3rem; font-weight:bold; }
.logo span { color:#7c5fff; }

.user-info { font-size:.9rem; color:#ccc; }
.user-info a {
  color:#ff9b9b;
  text-decoration:none;
  margin-left:.6rem;
}
.user-info a:hover { text-decoration:underline; }

.container {
  max-width:1200px;
  margin:2rem auto;
  padding:0 1.4rem 2rem;
}

h1 { margin-bottom:.3rem; }
.subtitle { color:#aaa; font-size:.95rem; margin-bottom:1.2rem; }

.message {
  background:#3b214d;
  border:1px solid #7c5fff;
  padding:.7rem 1rem;
  border-radius:10px;
  margin-bottom:1rem;
  color:#f1d7ff;
  font-size:.9rem;
}

.section-title {
  font-size:1rem;
  margin:0 0 .6rem;
}

/* Cards */
.card {
  background:rgba(255,255,255,0.04);
  border:1px solid #2d2d2d;
  border-radius:16px;
  padding:1rem 1.2rem;
  box-shadow:0 0 15px rgba(0,0,0,.6);
  margin-bottom:1.4rem;
}

/* Table */
table {
  width:100%; border-collapse:collapse; font-size:.88rem;
}
th, td {
  padding:.7rem .6rem;
  border-bottom:1px solid #333;
}
th {
  background:#1b1b1b;
  font-weight:bold;
}
tr:hover { background:#181818; }

.pill {
  display:inline-block;
  padding:.16rem .55rem;
  border-radius:999px;
  background:#222;
  font-size:.78rem;
  color:#aaa;
}
.pill-score {
  background:#103a4d;
  color:#c0efff;
}
.pill-status {
  background:#3b2b10;
  color:#ffe1a3;
}
.small {
  font-size:.78rem; color:#888;
}

/* Buttons & links */
.btn-view {
  border-radius:25px;
  padding:.38rem .9rem;
  font-size:.8rem;
  border:1px solid #555;
  background:transparent;
  color:#ddd;
  text-decoration:none;
  cursor:pointer;
  transition:.2s;
  display:inline-block;
}
.btn-view:hover { background:#222; }

.back-link {
  font-size:.85rem;
  color:#b9a6ff;
  text-decoration:none;
}
.back-link:hover { text-decoration:underline; }

/* Q/A section */
.qa-item {
  border-top:1px solid #2b2b2b;
  padding-top:.8rem;
  margin-top:.8rem;
}
.qa-question {
  font-weight:600;
  margin-bottom:.3rem;
}
.qa-answer-label {
  font-size:.8rem;
  color:#aaa;
}
.qa-answer {
  font-size:.9rem;
  margin:.1rem 0 .4rem;
}
.qa-feedback {
  font-size:.85rem;
  color:#d3c2ff;
  background:#221b38;
  padding:.4rem .6rem;
  border-radius:8px;
  margin-top:.2rem;
  white-space:pre-wrap;
}
.badge-score {
  display:inline-block;
  padding:.12rem .5rem;
  border-radius:999px;
  font-size:.75rem;
  background:#14311e;
  color:#c5ffd3;
}

/* Flex for header row */
.flex-header {
  display:flex;
  justify-content:space-between;
  align-items:center;
  gap:.5rem;
  flex-wrap:wrap;
}
</style>
</head>

<body>
<div class="topbar">
  <div class="logo">⚙️ <span>Interview Coach</span> — Admin Dashboard</div>
</div>

<?php include 'admin_nav.php'; ?>


<div class="container">
  <div class="flex-header">
    <div>
      <h1>Interview Attempts</h1>
      <p class="subtitle">See candidate performance, AI feedback, and detailed Q&A.</p>
    </div>
    <?php if ($selectedAttempt): ?>
      <a href="view_attempts.php" class="back-link">← Back to all attempts</a>
    <?php endif; ?>
  </div>

  <?php if ($message): ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <?php if ($selectedAttempt): ?>
    <!-- Attempt detail view -->
    <div class="card">
      <div class="section-title">Attempt #<?= (int)$selectedAttempt['id'] ?> details</div>
      <p>
        <strong>Candidate:</strong>
        <?= htmlspecialchars($selectedAttempt['user_name'] ?? 'Unknown') ?>
        <?php if (!empty($selectedAttempt['user_email'])): ?>
          <span class="pill"><?= htmlspecialchars($selectedAttempt['user_email']) ?></span>
        <?php endif; ?>
        <br>
        <strong>Interview:</strong>
        <?= htmlspecialchars($selectedAttempt['interview_title'] ?? '—') ?><br>
        <strong>Started:</strong>
        <span class="small"><?= htmlspecialchars($selectedAttempt['started_at']) ?></span><br>
        <strong>Finished:</strong>
        <span class="small"><?= htmlspecialchars($selectedAttempt['finished_at'] ?? 'In progress / N/A') ?></span>
      </p>

      <p>
        <strong>Overall Score:</strong>
        <?php if ($selectedAttempt['overall_score'] !== null): ?>
          <span class="pill pill-score"><?= htmlspecialchars($selectedAttempt['overall_score']) ?></span>
        <?php else: ?>
          <span class="small">Not scored</span>
        <?php endif; ?>
      </p>

      <?php if (!empty($selectedAttempt['feedback'])): ?>
        <p><strong>Overall Feedback:</strong><br>
        <span class="small"><?= nl2br(htmlspecialchars($selectedAttempt['feedback'])) ?></span></p>
      <?php endif; ?>

      <?php if (!empty($selectedAttempt['mistakes'])): ?>
        <p><strong>Key Mistakes:</strong><br>
        <span class="small"><?= nl2br(htmlspecialchars($selectedAttempt['mistakes'])) ?></span></p>
      <?php endif; ?>

      <?php if (!empty($selectedAttempt['improvement_tips'])): ?>
        <p><strong>Improvement Tips:</strong><br>
        <span class="small"><?= nl2br(htmlspecialchars($selectedAttempt['improvement_tips'])) ?></span></p>
      <?php endif; ?>
    </div>

    <!-- Q/A list -->
    <div class="card">
      <div class="section-title">Question-wise breakdown</div>
      <?php if ($selectedAnswers): ?>
        <?php foreach ($selectedAnswers as $ans): ?>
          <div class="qa-item">
            <div class="qa-question">
              Q<?= (int)$ans['question_index'] + 1 ?>. 
              <?= htmlspecialchars($ans['question']) ?>
            </div>
            <div class="qa-answer-label">Candidate's Answer:</div>
            <div class="qa-answer"><?= nl2br(htmlspecialchars($ans['answer'])) ?></div>

            <?php if ($ans['ai_feedback'] !== null && $ans['ai_feedback'] !== ''): ?>
              <div class="qa-feedback">
                <?= nl2br(htmlspecialchars($ans['ai_feedback'])) ?>
              </div>
            <?php endif; ?>

            <?php if ($ans['ai_score'] !== null): ?>
              <div style="margin-top:.25rem;">
                <span class="badge-score">Score: <?= htmlspecialchars($ans['ai_score']) ?></span>
              </div>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="small">No answers found for this attempt.</p>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <!-- Attempts list -->
  <div class="card">
    <div class="section-title">Recent Attempts</div>
    <?php if ($attempts): ?>
      <table>
        <tr>
          <th>ID</th>
          <th>Candidate</th>
          <th>Interview</th>
          <th>Started</th>
          <th>Finished</th>
          <th>Score</th>
          <th>Action</th>
        </tr>
        <?php foreach ($attempts as $a): ?>
          <tr>
            <td>#<?= (int)$a['id'] ?></td>
            <td>
              <strong><?= htmlspecialchars($a['user_name'] ?? 'Unknown') ?></strong><br>
              <?php if (!empty($a['user_email'])): ?>
                <span class="pill"><?= htmlspecialchars($a['user_email']) ?></span>
              <?php endif; ?>
            </td>
            <td>
              <span class="small"><?= htmlspecialchars($a['interview_title'] ?? '—') ?></span>
            </td>
            <td><span class="small"><?= htmlspecialchars($a['started_at']) ?></span></td>
            <td>
              <span class="small">
                <?= htmlspecialchars($a['finished_at'] ?? 'In progress / N/A') ?>
              </span>
            </td>
            <td>
              <?php if ($a['overall_score'] !== null): ?>
                <span class="pill pill-score"><?= htmlspecialchars($a['overall_score']) ?></span>
              <?php else: ?>
                <span class="small">Not scored</span>
              <?php endif; ?>
            </td>
            <td>
              <a class="btn-view" href="view_attempts.php?attempt_id=<?= (int)$a['id'] ?>">View</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php else: ?>
      <p class="small">No attempts found.</p>
    <?php endif; ?>
  </div>
</div>
</body>
</html>             