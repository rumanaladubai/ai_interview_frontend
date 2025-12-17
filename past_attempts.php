<?php
require 'config.php';
require_login();

// Fetch recent attempts for this logged-in user
$stmt = $pdo->prepare("
    SELECT 
        a.id,
        a.overall_score,
        a.started_at,
        a.finished_at,
        a.interview_id,
        i.title AS interview_title
    FROM attempts a
    LEFT JOIN interviews i ON a.interview_id = i.id
    WHERE a.user_id = ?
    ORDER BY a.id DESC
");
$stmt->execute([$_SESSION['user_id']]);
$attempts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get user profile info (for header)
$stmt_user = $pdo->prepare("SELECT name, profile_image FROM users WHERE id = ?");
$stmt_user->execute([$_SESSION['user_id']]);
$user = $stmt_user->fetch(PDO::FETCH_ASSOC);

$profile_exists = !empty($user['profile_image']);
$initial = strtoupper(substr($user['name'], 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>View Results - Interview Coach</title>
  <style>
    :root {
      --primary: #7c5fff;
      --primary-hover: #9f8bff;
      --bg: #0d0d0d;
      --card-bg: #1a1a1a;
      --text-light: #aaa;
      --text-muted: #ccc;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: var(--bg);
      color: #fff;
      min-height: 100vh;
    }

    .page-wrap {
      max-width: 1200px;
      margin: 0 auto;
      padding: 2rem 1.5rem 3rem;
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 2rem;
    }

    .logo {
      font-size: 1.5rem;
      font-weight: bold;
      display: flex;
      align-items: center;
      gap: 0.4rem;
    }

    .logo span {
      background: linear-gradient(90deg,#9f8bff,#7c5fff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .header-right {
      display: flex;
      align-items: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    .nav-chip {
      background: #222;
      padding: 0.45rem 0.9rem;
      border-radius: 999px;
      color: #eee;
      font-size: 0.85rem;
      text-decoration: none;
      border: 1px solid #333;
      transition: 0.2s ease;
    }

    .nav-chip:hover { background: #2e2e2e; }

    .logout-btn {
      background: linear-gradient(90deg,#ff6b88,#ff4e6a);
      padding: 0.45rem 1.1rem;
      border-radius: 999px;
      color: #fff;
      font-weight: 600;
      text-decoration: none;
      font-size: 0.85rem;
      border: none;
      display: inline-flex;
      align-items: center;
      gap: 0.25rem;
      transition: 0.2s ease;
    }

    .logout-btn:hover {
      filter: brightness(1.05);
      transform: translateY(-1px);
    }

    .profile-pic {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid var(--primary);
    }

    .avatar-initial {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: var(--primary);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
      font-size: 20px;
      border: 2px solid var(--primary);
    }

    h1 {
      margin: 0 0 0.4rem;
      font-size: 1.7rem;
    }

    .subtitle {
      color: var(--text-light);
      font-size: 0.95rem;
      margin-bottom: 1.6rem;
    }

    .card {
      background: var(--card-bg);
      border-radius: 16px;
      padding: 1.4rem 1.5rem;
      box-shadow: 0 0 15px rgba(0,0,0,0.6);
      border: 1px solid #272727;
    }

    .results-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.9rem;
    }

    .results-table th,
    .results-table td {
      padding: 0.75rem 0.6rem;
      border-bottom: 1px solid #333;
      text-align: left;
    }

    .results-table th {
      background: #181818;
      font-weight: 600;
      color: #ddd;
    }

    .results-table tr:hover {
      background: #181818;
    }

    .score-pill {
      display: inline-block;
      padding: 0.2rem 0.6rem;
      border-radius: 999px;
      font-size: 0.8rem;
      background: #103a4d;
      color: #c0efff;
    }

    .btn-view {
      padding: 6px 14px;
      border-radius: 20px;
      background: #7c5fff;
      text-decoration: none;
      color: white;
      font-size: .8rem;
      border: none;
      display: inline-block;
      transition: 0.2s;
    }

    .btn-view:hover {
      background: #9f8bff;
    }

    .empty {
      text-align: center;
      padding: 14px 0 6px;
      color: #aaa;
      font-size: 0.9rem;
    }

    @media (max-width: 700px) {
      header {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.7rem;
      }
      .header-right {
        justify-content: flex-start;
      }
    }
  </style>
</head>
<body>

<div class="page-wrap">
  <!-- Header -->
  <header>
    <div class="logo">
      ⚙️ <span>Interview Coach</span>
    </div>

    <div class="header-right">
      <a href="dashboard.php" class="nav-chip">Dashboard</a>
      <a href="about.php" class="nav-chip">About Us</a>
      <a href="contact.php" class="nav-chip">Contact Us</a>
      <a href="logout.php" class="logout-btn">🚪 Logout</a>

      <?php if ($profile_exists): ?>
        <img src="uploads/<?= htmlspecialchars($user['profile_image']) ?>" class="profile-pic" alt="Profile">
      <?php else: ?>
        <div class="avatar-initial"><?= htmlspecialchars($initial) ?></div>
      <?php endif; ?>
    </div>
  </header>

  <h1>Your Interview Results</h1>
  <p class="subtitle">See your past attempts, scores, and open full feedback for each interview.</p>

  <div class="card">
    <?php if ($attempts): ?>
      <table class="results-table">
        <tr>
          <th>#</th>
          <th>Interview</th>
          <th>Date</th>
          <th>Score</th>
          <th>Action</th>
        </tr>
        <?php foreach ($attempts as $row): ?>
          <tr>
            <td>#<?= (int)$row['id'] ?></td>
            <td><?= htmlspecialchars($row['interview_title'] ?? 'Untitled Interview') ?></td>
            <td><?= htmlspecialchars($row['finished_at'] ?: $row['started_at']) ?></td>
            <td>
              <?php if ($row['overall_score'] !== null): ?>
                <span class="score-pill"><?= htmlspecialchars($row['overall_score']) ?></span>
              <?php else: ?>
                --
              <?php endif; ?>
            </td>
            <td>
              <a
                class="btn-view"
                href="feedback.php?interview_id=<?= (int)$row['interview_id'] ?>"
              >
                View Feedback
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php else: ?>
      <p class="empty">
        You haven’t completed any interviews yet.<br>
        Go to the <a href="dashboard.php" style="color:#9f8bff;">Dashboard</a> and start your first interview.
      </p>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
