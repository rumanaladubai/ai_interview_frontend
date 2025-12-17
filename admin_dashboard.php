<?php
require 'config.php'; 
// If session_start() is not in config.php, uncomment this:
// session_start();

// 🔐 Allow only logged-in admins
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? 'user') !== 'admin') {
    header('Location: admin_login.php');
    exit;
}

try {
    // Dashboard stats
    $usersCount        = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $interviewsCount   = $pdo->query("SELECT COUNT(*) FROM interviews")->fetchColumn();
    $attemptsCount     = $pdo->query("SELECT COUNT(*) FROM attempts")->fetchColumn();
    $feedbackCount     = $pdo->query("SELECT COUNT(*) FROM candidate_feedback")->fetchColumn();
    $messagesCount     = $pdo->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();

    // Latest users
    $stmt = $pdo->query("SELECT id, name, email, role, created_at 
                         FROM users 
                         ORDER BY id DESC 
                         LIMIT 5");
    $latestUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Latest interviews
    $stmt = $pdo->query("SELECT i.id, i.title, i.description, i.created_at, u.name AS creator_name
                         FROM interviews i
                         LEFT JOIN users u ON i.created_by = u.id
                         ORDER BY i.id DESC 
                         LIMIT 5");
    $latestInterviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Latest contact messages
    $stmt = $pdo->query("SELECT id, name, email, message, created_at 
                         FROM contact_messages 
                         ORDER BY id DESC 
                         LIMIT 5");
    $latestMessages = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    // fallback if any query fails
    $usersCount = $interviewsCount = $attemptsCount = $feedbackCount = $messagesCount = 0;
    $latestUsers = $latestInterviews = $latestMessages = [];
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Dashboard - Interview Coach</title>
    <style>
        body {
          background-color: #050505;
          font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
          margin: 0;
          padding: 0;
          color: white;
        }

        .topbar {
          background-color: #111;
          padding: 1rem 2rem;
          display: flex;
          justify-content: space-between;
          align-items: center;
          border-bottom: 1px solid #333;
        }

        .logo {
          font-size: 1.3rem;
          font-weight: bold;
        }
        .logo span {
          color: #7c5fff;
        }

        .user-info {
          font-size: 0.9rem;
          color: #ccc;
        }

        .user-info a {
          color: #ff9b9b;
          text-decoration: none;
          margin-left: 0.7rem;
        }
        .user-info a:hover {
          text-decoration: underline;
        }

        .container {
          max-width: 1100px;
          margin: 2rem auto;
          padding: 0 1.2rem 2rem;
        }

        h1 {
          margin: 0 0 0.3rem;
        }

        .subtitle {
          margin: 0 0 1.5rem;
          color: #aaa;
          font-size: 0.95rem;
        }

        .grid {
          display: grid;
          grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
          gap: 1rem;
          margin-bottom: 2rem;
        }

        .card {
          background: radial-gradient(circle at top left, #26214a, #151515);
          padding: 1rem 1.2rem;
          border-radius: 12px;
          border: 1px solid #333;
        }

        .card h3 {
          margin: 0 0 0.4rem;
          font-size: 0.95rem;
        }

        .card p {
          margin: 0.1rem 0;
          font-size: 0.85rem;
          color: #ccc;
        }

        .card .number {
          font-size: 1.8rem;
          font-weight: bold;
          margin: 0.2rem 0 0.3rem;
        }

        .section {
          margin-bottom: 2rem;
        }

        .section-title {
          font-size: 1.05rem;
          margin-bottom: 0.7rem;
          border-left: 4px solid #7c5fff;
          padding-left: 0.6rem;
        }

        table {
          width: 100%;
          border-collapse: collapse;
          background-color: #101010;
          border-radius: 10px;
          overflow: hidden;
          font-size: 0.86rem;
        }

        th, td {
          padding: 0.55rem 0.7rem;
          text-align: left;
          border-bottom: 1px solid #222;
        }

        th {
          background-color: #181818;
          font-weight: 600;
        }

        tr:last-child td {
          border-bottom: none;
        }

        tr:nth-child(even) {
          background-color: #111;
        }

        .tag {
          display: inline-block;
          padding: 0.15rem 0.5rem;
          border-radius: 999px;
          font-size: 0.78rem;
          text-transform: uppercase;
          letter-spacing: 0.03em;
        }

        .tag-user {
          background-color: #1f3b4d;
          color: #bde3ff;
        }
        .tag-admin {
          background-color: #3b214d;
          color: #f0c2ff;
        }

        .pill {
          display: inline-block;
          padding: 0.1rem 0.5rem;
          border-radius: 10px;
          background-color: #222;
          font-size: 0.76rem;
          color: #aaa;
        }

        .btn-small {
          display: inline-block;
          padding: 0.3rem 0.7rem;
          border-radius: 999px;
          font-size: 0.78rem;
          border: 1px solid #444;
          color: #ddd;
          text-decoration: none;
          margin-top: 0.4rem;
        }
        .btn-small:hover {
          background-color: #222;
        }

        .top-links {
          margin-top: 0.7rem;
          font-size: 0.85rem;
        }
        .top-links a {
          color: #b9a6ff;
          text-decoration: none;
          margin-right: 1rem;
        }
        .top-links a:hover {
          text-decoration: underline;
        }
        .admin-btn {
  display: inline-block;
  background: linear-gradient(90deg, #9f8bff, #7c5fff);
  padding: 0.7rem 1.3rem;
  border-radius: 30px;
  color: white;
  text-decoration: none;
  font-weight: bold;
  font-size: 0.95rem;
  margin-bottom: 1.5rem;
  transition: 0.3s ease;
}
.admin-btn:hover {
  background: linear-gradient(90deg, #b2a3ff, #9171ff);
  transform: translateY(-2px);
}

    </style>
</head>
<body>
    <div class="topbar">
  <div class="logo">⚙️ <span>Interview Coach</span> — Admin Dashboard</div>
</div>

<?php include 'admin_nav.php'; ?>


    <div class="container">
        <h1>Admin Dashboard</h1>
        <p class="subtitle">
            Overview of users, interviews, attempts, feedback and contact messages.
        </p>

        <div class="grid">
            <div class="card">
                <h3>Users</h3>
                <div class="number"><?= (int)$usersCount ?></div>
                <p>Total registered users.</p>
            </div>

            <div class="card">
                <h3>Interviews</h3>
                <div class="number"><?= (int)$interviewsCount ?></div>
                <p>Interview templates created.</p>
            </div>

            <div class="card">
                <h3>Attempts</h3>
                <div class="number"><?= (int)$attemptsCount ?></div>
                <p>Recorded interview attempts.</p>
            </div>

            <div class="card">
                <h3>Feedback</h3>
                <div class="number"><?= (int)$feedbackCount ?></div>
                <p>Candidate feedback entries.</p>
            </div>

            <div class="card">
                <h3>Contact Messages</h3>
                <div class="number"><?= (int)$messagesCount ?></div>
                <p>Messages from users.</p>
            </div>
        </div>

        


        <!-- Latest users -->
        <div class="section">
            <div class="section-title">Latest Registered Users</div>
            <?php if ($latestUsers): ?>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Name & Email</th>
                        <th>Role</th>
                        <th>Joined</th>
                    </tr>
                    <?php foreach ($latestUsers as $u): ?>
                        <tr>
                            <td>#<?= (int)$u['id'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($u['name']) ?></strong><br>
                                <span class="pill"><?= htmlspecialchars($u['email']) ?></span>
                            </td>
                            <td>
                                <?php if (($u['role'] ?? 'user') === 'admin'): ?>
                                    <span class="tag tag-admin">Admin</span>
                                <?php else: ?>
                                    <span class="tag tag-user">User</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($u['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>No users found.</p>
            <?php endif; ?>
        </div>

        <!-- Latest interviews -->
        <div class="section">
            <div class="section-title">Latest Interviews</div>
            <?php if ($latestInterviews): ?>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Created By</th>
                        <th>Created At</th>
                    </tr>
                    <?php foreach ($latestInterviews as $i): ?>
                        <tr>
                            <td>#<?= (int)$i['id'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($i['title']) ?></strong><br>
                                <span class="pill">
                                    <?= htmlspecialchars(mb_strimwidth($i['description'] ?? '', 0, 40, '...')) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($i['creator_name'] ?? '—') ?></td>
                            <td><?= htmlspecialchars($i['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>No interviews created yet.</p>
            <?php endif; ?>
        </div>

        <!-- Latest contact messages -->
        <div class="section">
            <div class="section-title">Recent Contact Messages</div>
            <?php if ($latestMessages): ?>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>From</th>
                        <th>Message</th>
                        <th>Received At</th>
                    </tr>
                    <?php foreach ($latestMessages as $m): ?>
                        <tr>
                            <td>#<?= (int)$m['id'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($m['name'] ?? 'Guest') ?></strong><br>
                                <span class="pill"><?= htmlspecialchars($m['email'] ?? '—') ?></span>
                            </td>
                            <td><?= htmlspecialchars(mb_strimwidth($m['message'] ?? '', 0, 60, '...')) ?></td>
                            <td><?= htmlspecialchars($m['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>No contact messages.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
