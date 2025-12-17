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
$editInterview = null;

// Helper: convert textarea lines to JSON array
function questions_to_json($text) {
    $lines = preg_split("/\r\n|\n|\r/", trim($text));
    $lines = array_filter(array_map('trim', $lines)); // remove empty lines
    return json_encode(array_values($lines), JSON_UNESCAPED_UNICODE);
}

// Handle save (create / update)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_interview') {
    $id            = (int)($_POST['interview_id'] ?? 0);
    $title         = trim($_POST['title'] ?? '');
    $description   = trim($_POST['description'] ?? '');
    $questionsText = trim($_POST['questions'] ?? '');

    if ($title === '') {
        $message = "Title is required.";
    } else {
        $questionsJson = questions_to_json($questionsText);

        if ($id > 0) {
            // Update existing
            $stmt = $pdo->prepare("UPDATE interviews SET title = ?, description = ?, questions = ? WHERE id = ?");
            $stmt->execute([$title, $description, $questionsJson, $id]);
            $message = "Interview updated successfully.";
        } else {
            // Create new
            $stmt = $pdo->prepare("INSERT INTO interviews (title, description, created_by, questions) VALUES (?, ?, ?, ?)");
            $stmt->execute([$title, $description, $adminId, $questionsJson]);
            $message = "Interview created successfully.";
        }
    }
}

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_interview') {
    $id = (int)($_POST['interview_id'] ?? 0);
    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM interviews WHERE id = ?");
        $stmt->execute([$id]);
        $message = "Interview deleted.";
    }
}

// If editing, load interview
if (isset($_GET['edit_id'])) {
    $editId = (int)$_GET['edit_id'];
    if ($editId > 0) {
        $stmt = $pdo->prepare("SELECT * FROM interviews WHERE id = ?");
        $stmt->execute([$editId]);
        $editInterview = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

/*
 * 🧠 Fetch all interviews
 *  - static_q_count: JSON_LENGTH(interviews.questions)
 *  - transcript_msg_count: max messages in history_json (from interview_transcripts)
 *  - transcript_attempts: how many transcripts for that interview
 */
$stmt = $pdo->query("
    SELECT 
        i.*,
        u.name AS creator_name,
        JSON_LENGTH(i.questions) AS static_q_count,
        COALESCE(t_stats.msg_count, 0)      AS transcript_msg_count,
        COALESCE(t_stats.attempt_count, 0)  AS transcript_attempts
    FROM interviews i
    LEFT JOIN users u ON i.created_by = u.id
    LEFT JOIN (
        SELECT 
            interview_id,
            MAX(JSON_LENGTH(history_json)) AS msg_count,
            COUNT(*)                       AS attempt_count
        FROM interview_transcripts
        GROUP BY interview_id
    ) AS t_stats ON t_stats.interview_id = i.id
    ORDER BY i.id DESC
");
$interviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Prepare form values (for edit mode)
$formTitle       = $editInterview['title']       ?? '';
$formDescription = $editInterview['description'] ?? '';
$formQuestions   = '';

if ($editInterview) {
    $decoded = json_decode($editInterview['questions'], true);
    if (is_array($decoded)) {
        $formQuestions = implode("\n", $decoded);
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Manage Interviews - Admin Panel</title>
<style>
body {
  margin:0; padding:0;
  background:#0d0d0d;
  font-family: 'Segoe UI', Tahoma, sans-serif;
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

.container {
  max-width:1200px;
  margin:2rem auto;
  padding:0 1.5rem;
}

h1 { margin-bottom:.3rem; }
.subtitle { font-size:.95rem; color:#aaa; margin-bottom:1.2rem; }

.message {
  background:#3b214d;
  border:1px solid #7c5fff;
  padding:.7rem 1rem;
  border-radius:10px;
  margin-bottom:1rem;
  color:#f1d7ff;
  font-size:.9rem;
}

.admin-linkbar {
  margin-bottom:1rem;
  font-size:.9rem;
}
.admin-linkbar a {
  color:#b9a6ff;
  text-decoration:none;
  margin-right:1rem;
}
.admin-linkbar a:hover { text-decoration:underline; }

/* Form card */
.form-card, .table-card {
  background:rgba(255,255,255,0.04);
  border:1px solid #2d2d2d;
  border-radius:16px;
  padding:1rem 1.2rem;
  margin-bottom:1.8rem;
  box-shadow:0 0 15px rgba(0,0,0,.6);
}

.form-title {
  font-size:1rem;
  margin-bottom:.6rem;
}

label {
  font-size:.9rem;
  display:block;
  margin-top:.6rem;
  margin-bottom:.2rem;
}

input[type="text"], textarea {
  width:100%;
  background:#1c1c1c;
  border-radius:8px;
  border:1px solid #444;
  padding:.55rem .7rem;
  color:white;
  font-size:.9rem;
  resize:vertical;
}

textarea {
  min-height:130px;
}

.helper {
  font-size:.78rem;
  color:#888;
}

/* Buttons */
.btn-main {
  border:none;
  border-radius:25px;
  padding:.55rem 1.2rem;
  font-size:.9rem;
  font-weight:bold;
  cursor:pointer;
  background:linear-gradient(90deg,#9f8bff,#7c5fff);
  color:white;
  margin-top:.9rem;
  transition:.2s;
}
.btn-main:hover { opacity:.9; }

.btn-outline {
  border-radius:25px;
  padding:.35rem .9rem;
  font-size:.8rem;
  border:1px solid #555;
  background:transparent;
  color:#ddd;
  cursor:pointer;
  transition:.2s;
}
.btn-outline:hover { background:#222; }

.btn-danger {
  border-radius:25px;
  padding:.35rem .9rem;
  font-size:.8rem;
  border:1px solid #9b3b3b;
  background:#6e1c1c;
  color:#ffb3b3;
  cursor:pointer;
  transition:.2s;
}
.btn-danger:hover { background:#8a2525; }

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
  padding:.18rem .55rem;
  border-radius:999px;
  background:#222;
  font-size:.78rem;
  color:#aaa;
}
.tag-question-count {
  background:#103a4d;
  color:#c0efff;
}
.small {
  font-size:.78rem; color:#888;
}
</style>
</head>

<body>
<div class="topbar">
  <div class="logo">⚙️ <span>Interview Coach</span> — Manage Interviews</div>
</div>

<?php include 'admin_nav.php'; ?>

<div class="container">
  <h1>Manage Interviews</h1>
  <p class="subtitle">Create, edit, and delete interview templates used in the app.</p>

  <?php if ($message): ?>
    <div class="message"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <div class="admin-linkbar">
    <?php if ($editInterview): ?>
      <span class="small">Editing interview #<?= (int)$editInterview['id'] ?> —
        <a href="manage_interviews.php">Cancel edit</a>
      </span>
    <?php endif; ?>
  </div>

  <!-- Form: create / edit interview -->
  <div class="form-card">
    <div class="form-title">
      <?= $editInterview ? 'Edit Interview' : 'Create New Interview' ?>
    </div>
    <form method="post">
      <input type="hidden" name="action" value="save_interview">
      <input type="hidden" name="interview_id" value="<?= $editInterview['id'] ?? 0 ?>">

      <label>Title</label>
      <input type="text" name="title" value="<?= htmlspecialchars($formTitle) ?>" required>

      <label>Description (optional)</label>
      <textarea name="description" rows="3"><?= htmlspecialchars($formDescription) ?></textarea>

      <label>Questions (one per line)</label>
      <textarea name="questions" placeholder="Example:&#10;Tell me about yourself.&#10;What are your strengths?"><?= htmlspecialchars($formQuestions) ?></textarea>
      <div class="helper">These will be saved as a JSON array in the <code>questions</code> column.</div>

      <button type="submit" class="btn-main">
        <?= $editInterview ? 'Save Changes' : 'Create Interview' ?>
      </button>
    </form>
  </div>

  <!-- Table: list all interviews -->
  <div class="table-card">
    <h2 style="font-size:1rem; margin:0 0 .7rem;">All Interviews</h2>
    <?php if ($interviews): ?>
      <table>
        <tr>
          <th>ID</th>
          <th>Title & Description</th>
          <th>Questions</th>
          <th>Attempts</th>
          <th>Created By</th>
          <th>Created At</th>
          <th>Actions</th>
        </tr>
        <?php foreach ($interviews as $i):
            $staticQ       = (int)($i['static_q_count'] ?? 0);
            $msgCount      = (int)($i['transcript_msg_count'] ?? 0);
            // If no static questions saved, estimate from transcript messages
            $estimatedFromTranscript = $msgCount > 0 ? (int)floor($msgCount / 2) : 0;
            $qCount       = $staticQ > 0 ? $staticQ : $estimatedFromTranscript;
            $attemptCount = (int)($i['transcript_attempts'] ?? 0);
        ?>
          <tr>
            <td>#<?= (int)$i['id'] ?></td>
            <td>
              <strong><?= htmlspecialchars($i['title']) ?></strong><br>
              <span class="small">
                <?= htmlspecialchars(mb_strimwidth($i['description'] ?? '', 0, 60, '...')) ?>
              </span>
            </td>
            <td>
              <span class="pill tag-question-count">
                <?= $qCount ?> question<?= $qCount === 1 ? '' : 's' ?>
              </span>
            </td>
            <td>
              <span class="pill">
                <?= $attemptCount ?> attempt<?= $attemptCount === 1 ? '' : 's' ?>
              </span>
            </td>
            <td>
              <span class="small"><?= htmlspecialchars($i['creator_name'] ?? '—') ?></span>
            </td>
            <td>
              <span class="small"><?= htmlspecialchars($i['created_at']) ?></span>
            </td>
            <td>
              <a class="btn-outline" href="manage_interviews.php?edit_id=<?= (int)$i['id'] ?>">Edit</a>
              <form method="post" style="display:inline-block;"
                    onsubmit="return confirm('Delete this interview?');">
                <input type="hidden" name="action" value="delete_interview">
                <input type="hidden" name="interview_id" value="<?= (int)$i['id'] ?>">
                <button type="submit" class="btn-danger">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php else: ?>
      <p class="small">No interviews created yet.</p>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
