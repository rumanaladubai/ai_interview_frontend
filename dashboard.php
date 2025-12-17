<?php
require 'config.php';
require_login();

// Fetch interviews for this user
$stmt = $pdo->prepare("SELECT * FROM interviews WHERE created_by = ?");
$stmt->execute([$_SESSION['user_id']]);
$interviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch recent attempts for this user
$stmt_recent = $pdo->prepare("
    SELECT 
        a.id,
        a.overall_score,
        a.started_at,
        a.finished_at,
        a.interview_id,
        i.title
    FROM attempts a
    LEFT JOIN interviews i ON a.interview_id = i.id
    WHERE a.user_id = ?
    ORDER BY a.id DESC
    LIMIT 5
");
$stmt_recent->execute([$_SESSION['user_id']]);
$recent = $stmt_recent->fetchAll(PDO::FETCH_ASSOC);

// Get user profile info
$stmt_user = $pdo->prepare("SELECT name, profile_image FROM users WHERE id = ?");
$stmt_user->execute([$_SESSION['user_id']]);
$user = $stmt_user->fetch(PDO::FETCH_ASSOC);

$profile_exists = !empty($user['profile_image']);
$initial = strtoupper(substr($user['name'], 0, 1));

// Fallback image (not strictly needed but kept in case you want it)
$profile_image = "http://localhost/ai_interview/uploads/" .
                 (!empty($user['profile_image']) ? $user['profile_image'] : "default.png");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard - Interview Coach</title>
  <style>
    :root {
      --primary: #7c5fff;
      --primary-hover: #9f8bff;
      --bg: #0d0d0d;
      --card-bg: #1a1a1a;
      --text-light: #aaa;
      --text-muted: #ccc;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background-color: var(--bg);
      color: #fff;
      min-height: 100vh;
    }

    /* Container */
    .page-wrap {
      max-width: 1200px;
      margin: 0 auto;
      padding: 2rem 1.5rem 3rem;
    }

    /* Header / navbar */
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

    .nav-chip:hover {
      background: #2e2e2e;
    }

    .logout-btn {
  background: linear-gradient(90deg, #7c5fff, #9f8bff);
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
  transition: 0.25s ease;
}

.logout-btn:hover {
  background: linear-gradient(90deg, #9f8bff, #c8baff);
  transform: translateY(-2px);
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

    /* Hero section */
    .hero {
      background: radial-gradient(circle at top left, #272045, #141421);
      border-radius: 20px;
      padding: 1.8rem 1.8rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 2.5rem;
      flex-wrap: wrap;
      gap: 1.5rem;
      border: 1px solid #2f2a4b;
      box-shadow: 0 0 25px rgba(0,0,0,0.7);
    }

    .hero-text {
      flex: 1 1 260px;
      max-width: 65%;
    }

    .hero-text h2 {
      font-size: 1.7rem;
      margin: 0 0 0.7rem;
    }

    .hero-text p {
      color: var(--text-light);
      margin: 0;
      font-size: 0.95rem;
    }

    .hero-icon-wrap {
      display: flex;
      align-items: center;
      justify-content: center;
      flex: 0 0 auto;
      padding: 0.7rem 0.9rem;
      border-radius: 999px;
      background: rgba(10,10,20,0.6);
      border: 1px solid #373060;
    }

    /* Main content */
    h2.welcome {
      margin: 0 0 0.6rem;
      font-size: 1.3rem;
    }

    .success-msg {
      background:#0f172a;
      color:#a5f3fc;
      padding:15px;
      border-radius:8px;
      margin: 0 0 1.3rem;
      border:1px solid #334155;
      font-weight:600;
      font-size: 0.9rem;
    }

    .section-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 1.4rem;
      margin-bottom: 0.7rem;
    }

    .section-header h3 {
      margin: 0;
      font-size: 1.1rem;
      border-left: 4px solid var(--primary);
      padding-left: 10px;
    }

    .create-btn {
      background-color: var(--primary);
      border: none;
      color: #fff;
      border-radius: 999px;
      padding: 0.55rem 1.1rem;
      cursor: pointer;
      font-weight: 600;
      font-size: 0.9rem;
      transition: 0.25s ease;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
    }

    .create-btn:hover {
      background-color: var(--primary-hover);
      transform: translateY(-1px);
    }

    /* Cards section */
    .grid-cards {
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
      gap:24px;
      margin: 24px 0 30px;
    }

    .dash-card {
      text-decoration:none;
      background:#131313;
      padding:22px;
      border-radius:16px;
      border:1px solid #333;
      transition:.3s;
      color:white;
      box-shadow:0 4px 10px rgba(0,0,0,0.3);
      display:flex;
      flex-direction:column;
      gap:8px;
    }

    .dash-card:hover {
      transform:translateY(-5px);
      border-color:#7c5fff;
      box-shadow:0 0 18px rgba(124,95,255,0.3);
    }

    .dash-card .icon {
      font-size:2.4rem;
      margin-bottom:4px;
    }

    .dash-card h3 {
      margin:0;
      font-size:1.05rem;
    }

    .dash-card p {
      margin:4px 0 0;
      font-size:0.9rem;
      color:var(--text-light);
    }

    .section-title {
      font-size:1.4rem;
      margin:30px 0 12px;
      color:#9f8bff;
    }

    /* Interview list */
    .interview-list {
      list-style: none;
      padding: 0;
      margin: 0;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 1rem;
    }

    .interview-item {
      background-color: var(--card-bg);
      border-radius: 12px;
      padding: 1rem 1.1rem;
      box-shadow: 0 0 10px rgba(0,0,0,0.35);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      border: 1px solid #272727;
      transition: 0.2s ease;
    }

    .interview-item:hover {
      transform: translateY(-4px);
      box-shadow: 0 0 14px rgba(124, 95, 255, 0.3);
      border-color: #3e3475;
    }

    .interview-title {
      font-weight: 600;
      margin-bottom: 0.35rem;
      font-size: 1rem;
    }

    .interview-meta {
      font-size: 0.8rem;
      color: var(--text-light);
      margin-bottom: 0.5rem;
    }

    .start-row {
      display: flex;
      justify-content: flex-end;
      align-items: center;
      margin-top: 0.2rem;
      gap: 0.5rem;
    }

    .button {
      background-color: var(--primary);
      color: #fff;
      border: none;
      border-radius: 999px;
      padding: 0.38rem 0.9rem;
      text-align: center;
      font-weight: bold;
      cursor: pointer;
      text-decoration: none;
      font-size: 0.85rem;
      transition: 0.2s ease;
    }

    .button:hover {
      background-color: var(--primary-hover);
    }

    .empty-text {
      font-size: 0.9rem;
      color: var(--text-light);
      margin-top: 0.8rem;
    }

    /* Recent attempts */
    .recent-box {
      background:#111;
      padding:20px;
      border-radius:14px;
      border:1px solid #333;
    }

    .recent-table {
      width:100%;
      border-collapse:collapse;
      font-size:0.9rem;
    }

    .recent-table th, .recent-table td {
      padding:10px 8px;
      border-bottom:1px solid #333;
      text-align:left;
    }

    .recent-table th {
      background:#181818;
      font-weight:600;
    }

    .view-btn {
      padding:6px 14px;
      border-radius:20px;
      background:#7c5fff;
      text-decoration:none;
      color:white;
      font-size:.8rem;
      border:none;
      display:inline-block;
      transition:0.2s;
    }

    .view-btn:hover {
      background:#9f8bff;
    }

    .empty {
      text-align:center;
      padding:12px 0 4px;
      color:#aaa;
      font-size:0.9rem;
    }

    @media (max-width: 700px) {
      .hero {
        flex-direction: column;
        text-align: left;
      }
      .hero-text {
        max-width: 100%;
      }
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

    <!-- Hero Section -->
    <section class="hero">
      <div class="hero-text">
        <h2>Get Interview-Ready with AI-Powered Practice & Feedback</h2>
        <p>Practice real interview questions & get instant feedback to improve faster.</p>
      </div>

      <div class="hero-icon-wrap">
        <!-- AI Assistant Icon -->
        <svg width="42" height="42" viewBox="0 0 24 24" fill="none">
          <rect x="6" y="3" width="12" height="18" rx="2" stroke="#7C5FFF" stroke-width="2"/>
          <path d="M9 8h6M9 12h6M9 16h4" stroke="#7C5FFF" stroke-width="2" stroke-linecap="round"/>
        </svg>
      </div>
    </section>

    <!-- Main content -->
    <main>
      <h2 class="welcome">Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?></h2>

      <?php if (isset($_GET['msg']) && $_GET['msg'] === 'contact_sent'): ?>
        <div id="success-msg" class="success-msg">
          ✅ Your message has been sent successfully!
        </div>

        <script>
          setTimeout(() => {
            const msg = document.getElementById('success-msg');
            if (msg) msg.style.display = 'none';
          }, 2000);
        </script>
      <?php endif; ?>

      <!-- Quick action cards -->
      <div class="grid-cards">
        <a href="create_interview.php" class="dash-card">
          <div class="icon">📝</div>
          <h3>Create Interview</h3>
          <p>Start a new mock interview based on role & description.</p>
        </a>

        <a href="#my-interviews" class="dash-card">
          <div class="icon">🎤</div>
          <h3>Start Interview</h3>
          <p>Pick an interview you created and begin practicing now.</p>
        </a>

        
      </div>

      <!-- Your Interviews -->
      <div class="section-header">
        <h3 id="my-interviews">Your Interviews</h3>
        <a href="create_interview.php" class="create-btn">
          + Create Interview
        </a>
      </div>

            <?php if ($interviews): ?>
        <ul class="interview-list">
          <?php foreach ($interviews as $i): ?>
            <li class="interview-item">
              <div>
                <div class="interview-title">
                  <?= htmlspecialchars($i['title']) ?>
                </div>
                <div class="interview-meta">
                  <?= !empty($i['created_at']) 
                        ? 'Created on ' . htmlspecialchars($i['created_at']) 
                        : 'Interview ready to start' ?>
                </div>
              </div>
              <div class="start-row">
                <a class="button" href="start_interview.php?interview_id=<?= (int)$i['id'] ?>">
                  Start
                </a>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <p class="empty-text">
          You haven’t created any interviews yet. Click <strong>“+ Create Interview”</strong> to get started.
        </p>
      <?php endif; ?>


      <!-- Extra content below interviews -->

      <!-- Tips Section -->
      <div style="margin-top:2.4rem;background:#1a1a1a;border-radius:16px;padding:1.5rem;border:1px solid #262626;">
        <h3 style="margin-top:0;">💡 Interview Tips</h3>
        <ul style="line-height:1.8;color:#ccc;font-size:.9rem;margin:0;padding-left:18px;">
          <li>Use the STAR method (Situation, Task, Action, Result) to structure your answers.</li>
          <li>Speak slowly and clearly – don’t rush your responses.</li>
          <li>Back your skills with real examples from projects, work or college.</li>
          <li>End answers confidently instead of trailing off with “that’s it”.</li>
        </ul>
      </div>

      <!-- Motivation Quote -->
      

      <!-- Platform Benefits -->
      <h2 class="section-title" style="margin-top:2.2rem;color: white;">Why use Interview Coach?</h2>

      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1.3rem;margin-top:1rem;">
        <div style="background:#1a1a1a;padding:1.3rem;border-radius:16px;border:1px solid #252525;">
          <strong>🤖 AI-Powered Questions</strong><br>
          <span style="color:#aaa;font-size:.9rem;">Dynamic questions that adapt to your responses like a real interviewer.</span>
        </div>

        <div style="background:#1a1a1a;padding:1.3rem;border-radius:16px;border:1px solid #252525;">
          <strong>📊 Smart Feedback</strong><br>
          <span style="color:#aaa;font-size:.9rem;">Scores, detailed feedback and transcripts to see exactly where to improve.</span>
        </div>

        <div style="background:#1a1a1a;padding:1.3rem;border-radius:16px;border:1px solid #252525;">
          <strong>🎧 Voice Answer Support</strong><br>
          <span style="color:#aaa;font-size:.9rem;">Practice speaking answers out loud using the mic button in the interview.</span>
        </div>
      </div>

    </main>
    <div style="margin-top:1.4rem;text-align:center;font-size:1rem;color:#c8aaff;font-weight:600;">
        “Every mock interview makes the real one easier. Keep practicing!”
      </div>

  </div>

</body>
</html>
