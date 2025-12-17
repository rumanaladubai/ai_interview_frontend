<?php
require 'config.php';
// If session_start() is not in config.php, add: session_start();

// 🔐 Only admins
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? 'user') !== 'admin') {
    header('Location: admin_login.php');
    exit;
}

$message = '';

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_message') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->execute([$id]);
        $message = "Message deleted.";
    }
}

// Fetch messages
$stmt = $pdo->query("
    SELECT id, user_id, name, email, message, created_at
    FROM contact_messages
    ORDER BY id DESC
");
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>View Messages - Admin Panel</title>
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
  max-width:1100px;
  margin:2rem auto;
  padding:0 1.4rem 2rem;
}

h1 { margin-bottom:.3rem; }
.subtitle { color:#aaa; font-size:.95rem; margin-bottom:1.2rem; }

.message-alert {
  background:#3b214d;
  border:1px solid #7c5fff;
  padding:.7rem 1rem;
  border-radius:10px;
  margin-bottom:1rem;
  color:#f1d7ff;
  font-size:.9rem;
}

/* Card */
.card {
  background:rgba(255,255,255,0.04);
  border:1px solid #2d2d2d;
  border-radius:16px;
  padding:1rem 1.2rem;
  box-shadow:0 0 15px rgba(0,0,0,.6);
}

/* Table */
table {
  width:100%; border-collapse:collapse; font-size:.88rem;
}
th, td {
  padding:.7rem .6rem;
  border-bottom:1px solid #333;
  vertical-align:top;
}
th {
  background:#1b1b1b;
  font-weight:bold;
}
tr:hover { background:#181818; }

.pill-email {
  display:inline-block;
  padding:.18rem .55rem;
  border-radius:999px;
  background:#222;
  font-size:.78rem;
  color:#aaa;
}
.small {
  font-size:.78rem; color:#888;
}

/* Buttons */
.btn-delete {
  border-radius:25px;
  padding:.35rem .9rem;
  font-size:.8rem;
  border:1px solid #9b3b3b;
  background:#6e1c1c;
  color:#ffb3b3;
  cursor:pointer;
  transition:.2s;
}
.btn-delete:hover { background:#8a2525; }
.user-info {
  display:flex;
  align-items:center;
  gap:1rem;
  flex-wrap:wrap;
}

.admin-label {
  color:#b693ff;
  font-size:.88rem;
  margin-right:1rem;
}

.nav-links {
  display:flex;
  gap:.5rem;
  flex-wrap:wrap;
}

.nav-btn {
  background:#1e1e1e;
  border:1px solid #3a3a3a;
  padding:.45rem .9rem;
  border-radius:25px;
  font-size:.85rem;
  color:#e8e8e8;
  text-decoration:none;
  transition:.25s ease;
}

.nav-btn:hover {
  background:linear-gradient(90deg,#9f8bff,#7c5fff);
  border-color:#7c5fff;
  transform:translateY(-2px);
}

.logout {
  background:#6e1c1c;
  border-color:#a33;
}

.logout:hover {
  background:#a33;
  border-color:#ff5555;
}
.topbar {
  background:#111;
  padding:1.3rem 2rem .8rem;
  text-align:center;
  border-bottom:1px solid #333;
}

.logo {
  font-size:1.5rem;
  font-weight:bold;
}
.logo span { color:#7c5fff; }

.nav-container {
  text-align:center;
  padding:1rem 0 1.3rem;
  border-bottom:1px solid #222;
}

.user-label {
  color:#b693ff;
  font-size:.95rem;
  margin-bottom:.6rem;
}

.nav-links {
  display:flex;
  justify-content:center;
  flex-wrap:wrap;
  gap:.6rem;
}

.nav-btn {
  background:#1e1e1e;
  border:1px solid #3a3a3a;
  padding:.5rem 1rem;
  border-radius:25px;
  font-size:.87rem;
  color:white;
  text-decoration:none;
  transition:.25s ease;
}
.nav-btn:hover {
  background:linear-gradient(90deg,#9f8bff,#7c5fff);
  border-color:#7c5fff;
  transform:translateY(-2px);
}

.logout {
  background:#6e1c1c;
  border-color:#a33;
}
.logout:hover {
  background:#a33;
  border-color:#ff5555;
}


</style>
</head>

<body>
<div class="topbar">
  <div class="logo">⚙️ <span>Interview Coach</span> — View Messages</div>
</div>

<?php include 'admin_nav.php'; ?>





<div class="container">
  <h1>Contact Messages</h1>
  <p class="subtitle">Messages submitted through your contact form.</p>

  <?php if ($message): ?>
    <div class="message-alert"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <div class="card">
    <?php if ($messages): ?>
      <table>
        <tr>
          <th>ID</th>
          <th>Sender</th>
          <th>Message</th>
          <th>Received</th>
          <th>Action</th>
        </tr>
        <?php foreach ($messages as $m): ?>
          <tr>
            <td>#<?= (int)$m['id'] ?></td>
            <td>
              <strong><?= htmlspecialchars($m['name'] ?? 'Guest') ?></strong><br>
              <?php if (!empty($m['email'])): ?>
                <span class="pill-email"><?= htmlspecialchars($m['email']) ?></span>
              <?php endif; ?>
              <?php if (!empty($m['user_id'])): ?>
                <div class="small">User ID: <?= (int)$m['user_id'] ?></div>
              <?php endif; ?>
            </td>
            <td>
              <div class="small"><?= nl2br(htmlspecialchars($m['message'] ?? '')) ?></div>
            </td>
            <td>
              <span class="small"><?= htmlspecialchars($m['created_at']) ?></span>
            </td>
            <td>
              <form method="post" onsubmit="return confirm('Delete this message?');">
                <input type="hidden" name="action" value="delete_message">
                <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                <button type="submit" class="btn-delete">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php else: ?>
      <p class="small">No contact messages found.</p>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
