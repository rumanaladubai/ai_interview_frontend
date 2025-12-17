<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Interview Coach</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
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
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: var(--bg);
      color: #fff;
    }

    /* Top Nav – same feel as admin */
    .topbar {
      background: #111;
      border-bottom: 1px solid #333;
      padding: 0.9rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .topbar-logo {
      font-size: 1.25rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 0.4rem;
    }

    .topbar-logo span.brand {
      background: linear-gradient(90deg, #9f8bff, #7c5fff);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .topbar-right {
      display: flex;
      gap: 0.7rem;
      flex-wrap: wrap;
    }

    .nav-pill {
      padding: 0.45rem 1.2rem;
      border-radius: 999px;
      font-size: 0.9rem;
      border: 1px solid #333;
      background: rgba(255,255,255,0.02);
      color: #eee;
      text-decoration: none;
      font-weight: 500;
      transition: 0.2s ease;
    }

    .nav-pill.primary {
      border: none;
      background: linear-gradient(90deg, #9f8bff, #7c5fff);
      color: #fff;
    }

    .nav-pill:hover {
      transform: translateY(-1px);
      background-color: #1e1e1e;
    }

    .nav-pill.primary:hover {
      filter: brightness(1.05);
    }

    /* Page container */
    .page-wrap {
      max-width: 1200px;
      margin: 0 auto;
      padding: 2rem 1.5rem 3rem;
    }

    /* Hero section */
    .hero {
      background: radial-gradient(circle at top left, #272045, #141421);
      border-radius: 22px;
      padding: 2.2rem 2rem;
      display: flex;
      gap: 2rem;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      box-shadow: 0 0 24px rgba(0, 0, 0, 0.75);
      margin-bottom: 2.5rem;
      border: 1px solid #2a2744;
    }

    .hero-left {
      flex: 1 1 280px;
      min-width: 260px;
    }

    .hero-kicker {
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      color: var(--text-light);
      margin-bottom: 0.5rem;
    }

    .hero-title {
      font-size: 1.9rem;
      line-height: 1.3;
      margin: 0 0 0.7rem;
    }

    .hero-sub {
      font-size: 0.98rem;
      color: var(--text-light);
      margin-bottom: 1.4rem;
      max-width: 420px;
    }

    .hero-cta {
      display: flex;
      flex-wrap: wrap;
      gap: 0.8rem;
      align-items: center;
    }

    .btn-main {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.65rem 1.5rem;
      border-radius: 999px;
      border: none;
      background: linear-gradient(90deg, #9f8bff, #7c5fff);
      color: #fff;
      font-weight: 600;
      font-size: 0.95rem;
      cursor: pointer;
      text-decoration: none;
      transition: 0.2s ease;
    }

    .btn-main:hover {
      filter: brightness(1.06);
      transform: translateY(-1px);
    }

    .btn-ghost {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.55rem 1.3rem;
      border-radius: 999px;
      border: 1px solid #3a3a3a;
      background: rgba(0,0,0,0.2);
      color: var(--text-muted);
      font-weight: 500;
      font-size: 0.9rem;
      text-decoration: none;
      cursor: pointer;
      transition: 0.2s ease;
    }

    .btn-ghost:hover {
      background: #222;
      color: #fff;
    }

    .hero-note {
      font-size: 0.8rem;
      color: #777;
    }

    .hero-right {
      flex: 0 1 270px;
      min-width: 250px;
    }

    .hero-widget {
      background: rgba(0,0,0,0.7);
      border-radius: 18px;
      padding: 1rem 1rem 1.1rem;
      border: 1px solid #2f2f43;
      box-shadow: 0 0 18px rgba(0,0,0,0.6);
    }

    .hero-widget-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 0.8rem;
    }

    .hero-widget-title {
      font-size: 0.95rem;
      font-weight: 600;
    }

    .hero-widget-pill {
      font-size: 0.8rem;
      padding: 0.15rem 0.6rem;
      border-radius: 999px;
      background: #1d3625;
      color: #d7ffe4;
    }

    .hero-widget-list {
      list-style: none;
      margin: 0;
      padding: 0;
      font-size: 0.85rem;
      color: var(--text-muted);
    }

    .hero-widget-list li {
      display: flex;
      align-items: flex-start;
      gap: 0.45rem;
      margin-bottom: 0.4rem;
    }

    .hero-dot {
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: #7c5fff;
      margin-top: 0.3rem;
    }

    .hero-mini {
      font-size: 0.78rem;
      color: #777;
      margin-top: 0.4rem;
    }

    /* Features section */
    .section-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 1rem;
      margin-bottom: 1rem;
    }

    .section-title {
      font-size: 1.15rem;
      display: flex;
      align-items: center;
      gap: 0.4rem;
      border-left: 4px solid var(--primary);
      padding-left: 0.6rem;
    }

    .section-subtitle {
      font-size: 0.85rem;
      color: var(--text-light);
    }

    .card-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
      gap: 1.2rem;
      margin-bottom: 2.2rem;
    }

    .card {
      background-color: var(--card-bg);
      border-radius: 14px;
      padding: 1rem 1rem 1.1rem;
      border: 1px solid #262626;
      box-shadow: 0 0 16px rgba(0, 0, 0, 0.7);
      transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
      font-size: 0.9rem;
      color: var(--text-muted);
    }

    .card:hover {
      transform: translateY(-3px);
      box-shadow: 0 0 20px rgba(124, 95, 255, 0.35);
      border-color: #3f356c;
    }

    .card-title {
      font-size: 1rem;
      font-weight: 600;
      margin-bottom: 0.4rem;
      color: #fff;
      display: flex;
      align-items: center;
      gap: 0.4rem;
    }

    .card-tag {
      font-size: 0.75rem;
      padding: 0.16rem 0.6rem;
      border-radius: 999px;
      background: #222;
      color: #aaa;
      margin-top: 0.35rem;
      display: inline-block;
    }

    /* How it works steps */
    .steps {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1rem;
      font-size: 0.86rem;
      color: var(--text-light);
    }

    .step-num {
      width: 22px;
      height: 22px;
      border-radius: 50%;
      border: 1px solid #555;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.8rem;
      margin-bottom: 0.35rem;
      color: var(--primary-hover);
    }

    .step-title {
      font-weight: 600;
      margin-bottom: 0.3rem;
      color: #fff;
      font-size: 0.92rem;
    }

    /* Responsive tweaks */
    @media (max-width: 720px) {
      .topbar {
        padding: 0.8rem 1.1rem;
      }
      .page-wrap {
        padding: 1.6rem 1.1rem 2.6rem;
      }
      .hero {
        padding: 1.6rem 1.4rem 1.7rem;
      }
      .hero-title {
        font-size: 1.6rem;
      }
      .hero-cta {
        flex-direction: column;
        align-items: flex-start;
      }
    }
  </style>
</head>
<body>

  <!-- Top navigation -->
  <div class="topbar">
    <div class="topbar-logo">
      ⚙️ <span class="brand">Interview Coach</span>
    </div>
    <div class="topbar-right">
      <a href="login.php" class="nav-pill">Login</a>
      <a href="register.php" class="nav-pill primary">Sign up</a>
      
    </div>
  </div>

  <div class="page-wrap">
    <!-- Hero section -->
    <section class="hero">
      <div class="hero-left">
        <div class="hero-kicker">AI Interview Practice</div>
        <h1 class="hero-title">
          Get Interview-Ready with AI-Powered Practice & Feedback
        </h1>
        <p class="hero-sub">
          Practice real interview questions, get instant feedback, and build confidence before your next job interview.
        </p>

        <div class="hero-cta">
          <!-- Main CTA – keep working the same (login first) -->
          <a href="login.php" class="btn-main">
            Start Practicing
          </a>
          <!-- Secondary CTA – adjust link if your dashboard is different -->
          
          <span class="hero-note">No charges, just practice & feedback.</span>
        </div>
      </div>

      <div class="hero-right">
        <div class="hero-widget">
          <div class="hero-widget-head">
            <div>
              <div class="hero-widget-title">Practice snapshot</div>
              <div class="hero-mini">Architect · Finance Manager · Web Developer</div>
            </div>
            <span class="hero-widget-pill">AI-powered</span>
          </div>
          <ul class="hero-widget-list">
            <li>
              <div class="hero-dot"></div>
              <span>Answer questions as if it’s a real interview.</span>
            </li>
            <li>
              <div class="hero-dot"></div>
              <span>Get detailed feedback for each response.</span>
            </li>
            <li>
              <div class="hero-dot"></div>
              <span>Track your score & see where to improve.</span>
            </li>
          </ul>
          <div class="hero-mini">
            Tip: Create your own interview from the dashboard any time.
          </div>
        </div>
      </div>
    </section>

    <!-- Features -->
    <section>
      <div class="section-header">
        <div class="section-title">
          ⭐ Features
        </div>
        <div class="section-subtitle">
          Everything you need to practice like a real interview.
        </div>
      </div>

      <div class="card-grid">
        <div class="card">
          <div class="card-title">Realistic AI interviewer</div>
          <p>
            Answer questions just like a real interview. The AI keeps the conversation going and adapts to your responses.
          </p>
          <span class="card-tag">Voice / Text answers</span>
        </div>

        <div class="card">
          <div class="card-title">Instant feedback & scores</div>
          <p>
            Get AI-generated feedback, mistake highlights, and scores so you know exactly what to fix next time.
          </p>
          <span class="card-tag">Per-question analysis</span>
        </div>

        <div class="card">
          <div class="card-title">Custom interview templates</div>
          <p>
            Choose from ready-made roles like Web Developer, Architect, Teacher – or create your own custom interview.
          </p>
          <span class="card-tag">Role-based practice</span>
        </div>
      </div>
    </section>

    <!-- How it works -->
    <section>
      <div class="section-header">
        <div class="section-title">
          📌 How it works
        </div>
      </div>

      <div class="steps">
        <div>
          <div class="step-num">1</div>
          <div class="step-title">Create / choose an interview</div>
          <p>Sign up, then pick a role or create your own interview from the dashboard.</p>
        </div>
        <div>
          <div class="step-num">2</div>
          <div class="step-title">Answer questions with AI</div>
          <p>Speak or type your answers while the AI plays the interviewer.</p>
        </div>
        <div>
          <div class="step-num">3</div>
          <div class="step-title">Review scores & feedback</div>
          <p>See detailed feedback, scores, and suggestions to improve your next attempt.</p>
        </div>
      </div>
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

    </section>
  </div>
</body>
</html>
