<?php require 'config.php'; require_login(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>About Us – Interview Coach AI</title>

<style>
  :root {
    --primary: #7c5fff;
    --primary-soft: #9f8bff;
    --bg: #0d0d0d;
    --card-bg: #1a1a1a;
    --text-main: #ffffff;
    --text-muted: #cccccc;
  }

  body { 
    margin:0; 
    font-family: 'Segoe UI', system-ui, -apple-system, BlinkMacSystemFont, sans-serif; 
    background: radial-gradient(circle at top, #1f1b3a 0, #0d0d0d 40%, #050509 100%);
    color:var(--text-main); 
  }

  /* Top mini-header to match dashboard feel (no avatar here) */
  .topbar {
    padding: 1rem 2.5rem;
    display:flex;
    justify-content:space-between;
    align-items:center;
  }

  .logo {
    font-size:1.4rem;
    font-weight:700;
    display:flex;
    align-items:center;
    gap:.4rem;
  }
  .logo span {
    background: linear-gradient(90deg, #9f8bff, #ff6fa3);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
  }

  .top-links a {
    font-size:.9rem;
    color:var(--text-muted);
    text-decoration:none;
    margin-left:1rem;
    padding:.35rem .8rem;
    border-radius:999px;
    border:1px solid transparent;
    transition:.2s;
  }
  .top-links a:hover {
    border-color:#333;
    color:#fff;
    background:rgba(255,255,255,0.03);
  }

  /* Main section */
  .section { 
    max-width:1000px; 
    margin:1rem auto 3rem; 
    padding:0 1.5rem; 
  }

  h1 { 
    font-size:2.1rem; 
    margin-bottom:.5rem; 
    font-weight:700;
  }

  .page-subtitle {
    font-size:.95rem;
    color:var(--text-muted);
    margin-bottom:1.3rem;
  }

  p { 
    line-height:1.7; 
    color:var(--text-muted); 
    font-size:.95rem;
  }

  .about-box {
    background:rgba(10,10,25,0.9); 
    padding:2rem; 
    border-radius:18px; 
    margin-top:1rem;
    box-shadow:0 0 24px rgba(0,0,0,0.7);
    border:1px solid rgba(124,95,255,0.35);
    position:relative;
    overflow:hidden;
  }

  .about-box::before {
    content:"";
    position:absolute;
    inset:-40%;
    background:radial-gradient(circle at top left, rgba(124,95,255,0.15), transparent 55%);
    opacity:.7;
    pointer-events:none;
  }

  .about-inner {
    position:relative;
    z-index:2;
  }

  .tagline-pill {
    display:inline-flex;
    align-items:center;
    gap:.4rem;
    font-size:.78rem;
    text-transform:uppercase;
    letter-spacing:.09em;
    color:#c4b5ff;
    background:rgba(15,23,42,0.9);
    padding:.25rem .8rem;
    border-radius:999px;
    border:1px solid rgba(148,163,184,0.35);
    margin-bottom:1rem;
  }

  .tagline-pill span.icon {
    font-size:.9rem;
  }

  h2 {
    color:var(--primary-soft);
    margin-top:2rem;
    margin-bottom:.4rem;
    font-size:1.25rem;
  }

  ul {
    color:var(--text-muted);
    line-height:1.8;
    padding-left:1.1rem;
    margin-top:.4rem;
  }

  ul li {
    margin-bottom:.25rem;
  }

  /* Back Button */
  .btn-back {
    display:inline-flex;
    align-items:center;
    gap:.35rem;
    margin-top:2rem;
    background: linear-gradient(90deg, #8b5cf6, #ff6fa3);
    padding:11px 26px;
    border-radius:999px;
    font-weight:600;
    color:white;
    text-decoration:none;
    transition:0.25s;
    font-size:.95rem;
    box-shadow:0 0 18px rgba(248,113,170,0.35);
  }
  .btn-back:hover {
    transform:translateY(-2px);
    box-shadow:0 0 26px rgba(248,113,170,0.5);
  }

  .btn-back span.icon {
    font-size:1.1rem;
  }

  @media (max-width: 600px) {
    .topbar { 
      flex-direction:column; 
      align-items:flex-start;
      gap:.5rem;
      padding:1rem 1.25rem;
    }
    .section {
      padding:0 1.1rem;
    }
    .about-box {
      padding:1.4rem;
    }
  }
</style>
</head>
<body>

<div class="topbar">
  <div class="logo">⚙️ <span>Interview Coach</span></div>
  <div class="top-links">
    <a href="dashboard.php">Dashboard</a>
    <a href="contact.php" class="nav-chip" style="border-color:#7c5fff;">Contact Us</a>
      <a href="logout.php" class="logout-btn">🚪 Logout</a>
  </div>
</div>

<div class="section">
  <h1>About Interview Coach</h1>
  <div class="page-subtitle">
    AI-powered mock interviews to sharpen your confidence and communication.
  </div>

  <div class="about-box">
    <div class="about-inner">
      <div class="tagline-pill">
        <span class="icon">✨</span>
        <span>Practice. Improve. Get Hired.</span>
      </div>

      <p>
        Interview Coach AI is an advanced interview preparation platform that helps candidates practice 
        real interview scenarios using AI-powered questions, feedback, and coaching. Our mission is to 
        make professional interview preparation accessible to everyone.
      </p>

      <p>
        Built on cutting-edge AI models, our system analyzes your responses, identifies improvement areas, 
        and guides you toward more confident and effective communication. Whether you’re preparing for a 
        technical, HR, behavioral, or leadership interview, we’ve got you covered.
      </p>

      <h2>Our Vision</h2>
      <p>
        To empower every individual with AI-driven tools that improve communication, confidence, and interview success.
      </p>

      <h2>Why Choose Us?</h2>
      <ul>
        <li>Real-time AI interview simulation</li>
        <li>Smart, personalized follow-up questions</li>
        <li>Instant feedback to help you grow faster</li>
        <li>Clean, modern, distraction-free interface</li>
        <li>Works for any job role or skill level</li>
      </ul>

      <a href="dashboard.php" class="btn-back">
        <span class="icon">←</span>
        <span>Back to Dashboard</span>
      </a>
    </div>
  </div>
</div>

</body>
</html>
