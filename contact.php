<?php 
require 'config.php'; 
require_login();

$success = "";

// If form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $userId  = $_SESSION['user_id'];

    if ($name && $email && $message) {
        $stmt = $pdo->prepare("
            INSERT INTO contact_messages (user_id, name, email, message) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$userId, $name, $email, $message]);

        // Redirect to dashboard with message
        header("Location: dashboard.php?msg=contact_sent");
        exit;
    }
}

// fetch current user for avatar in header
$stmt_user = $pdo->prepare("SELECT name, profile_image FROM users WHERE id=?");
$stmt_user->execute([$_SESSION['user_id']]);
$user = $stmt_user->fetch(PDO::FETCH_ASSOC);

$profile_exists = !empty($user['profile_image']);
$initial = strtoupper(substr($user['name'], 0, 1));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Contact Us – Interview Coach</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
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
    background: var(--bg);
    color: #fff;
    min-height: 100vh;
  }

  .page-wrap {
    max-width: 1100px;
    margin: 0 auto;
    padding: 2rem 1.5rem 3rem;
  }

  /* Header same style as dashboard */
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

  /* Page title / subtitle */
  .title-block {
    margin-bottom: 1.4rem;
  }

  .title-block h1 {
    font-size: 1.7rem;
    margin: 0 0 0.3rem;
  }

  .title-block p {
    margin: 0;
    font-size: 0.95rem;
    color: var(--text-light);
  }

  /* Contact card */
  .contact-box {
    background: radial-gradient(circle at top left, #272045, #17171f);
    border-radius: 16px;
    padding: 1.8rem 1.6rem;
    box-shadow: 0 0 20px rgba(0,0,0,0.7);
    border: 1px solid #343356;
    max-width: 700px;
    margin: 0 auto; /* CENTER IT */
}


  label {
    color: #ccc;
    display: block;
    font-size: 0.9rem;
    margin-top: 0.75rem;
    margin-bottom: 0.25rem;
  }

  input, textarea {
    width: 100%;
    padding: 0.65rem 0.8rem;
    background:#111;
    border:1px solid #333;
    color:white;
    border-radius:8px;
    margin-bottom:0.35rem;
    font-size: 0.9rem;
  }

  textarea {
    resize: vertical;
    min-height: 120px;
  }

  button {
    padding:0.65rem 1.6rem; 
    background: linear-gradient(90deg, #8b5cf6, #ff6fa3);
    border:0; 
    color:white;
    border-radius:999px; 
    cursor:pointer; 
    font-size:0.95rem; 
    margin-top:1rem;
    font-weight:600;
    transition:0.2s;
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
  }

  button:hover {
    transform:translateY(-2px);
    filter: brightness(1.05);
  }

  .back-link {
    display:inline-block;
    margin-top:1.2rem;
    font-size:0.85rem;
    color:#a5b4fc;
    text-decoration:none;
  }

  .back-link:hover { text-decoration:underline; }

  @media (max-width: 700px) {
    header {
      flex-direction: column;
      align-items: flex-start;
      gap: 0.7rem;
    }
    .header-right {
      justify-content: flex-start;
    }
    .contact-box {
      padding: 1.4rem 1.1rem;
    }
  }
</style>
</head>
<body>

<div class="page-wrap">
  <!-- Header (same style as dashboard) -->
  <header>
    <div class="logo">
      ⚙️ <span>Interview Coach</span>
    </div>

    <div class="header-right">
      <a href="about.php" class="nav-chip">About Us</a>
      <a href="contact.php" class="nav-chip" style="border-color:#7c5fff;">Contact Us</a>
      <a href="logout.php" class="logout-btn" >🚪 Logout</a>

      <?php if ($profile_exists): ?>
        <img src="uploads/<?= htmlspecialchars($user['profile_image']) ?>" class="profile-pic" alt="Profile">
      <?php else: ?>
        <div class="avatar-initial"><?= htmlspecialchars($initial) ?></div>
      <?php endif; ?>
    </div>
  </header>

  <div class="title-block">
    <h1>Contact Us</h1>
    <p>Have feedback, questions, or ideas? Send us a message and we’ll get back to you.</p>
  </div>

  <div class="contact-box">
    <form method="POST">
      <label>Your Name</label>
      <input type="text" name="name" placeholder="Enter your name" required>

      <label>Your Email</label>
      <input type="email" name="email" placeholder="Enter your email" required>

      <label>Message</label>
      <textarea name="message" rows="5" placeholder="Write your message..." required></textarea>

      <button type="submit">
        ✉️ Send Message
      </button>
    </form>

    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
  </div>
</div>

</body>
</html>
