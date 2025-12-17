<?php
require __DIR__ . '/vendor/autoload.php';
require 'config.php';
require_login();

$interview_id = $_GET['interview_id'] ?? 0;
if (!$interview_id) {
    echo "<h2>No interview selected.</h2>";
    exit;
}

// Fetch Interview
$stmt = $pdo->prepare("SELECT * FROM interviews WHERE id=?");
$stmt->execute([$interview_id]);
$interview = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$interview) {
    echo "<h2>Interview not found</h2>";
    exit;
}

// 🔥 IMPORTANT — FIXES 'No interview session found'
$_SESSION['interview_id'] = $interview_id;

// Check/CREATE session
$stmt = $pdo->prepare("SELECT * FROM interview_sessions WHERE interview_id=? AND user_id=?");
$stmt->execute([$interview_id, $_SESSION['user_id']]);
$session = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$session) {
    $pdo->prepare("
        INSERT INTO interview_sessions (interview_id, user_id, started_at, progress, status)
        VALUES (?, ?, NOW(), 0, 'active')
    ")->execute([$interview_id, $_SESSION['user_id']]);

    // Reload session
    $stmt = $pdo->prepare("SELECT * FROM interview_sessions WHERE interview_id=? AND user_id=? ORDER BY id DESC LIMIT 1");
    $stmt->execute([$interview_id, $_SESSION['user_id']]);
    $session = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Now continue with your original logic...

if (!$interview) die("Interview not found");

// Load current user's profile image for header (optional)
$stmt_user = $pdo->prepare("SELECT name, profile_image FROM users WHERE id=?");
$stmt_user->execute([$_SESSION['user_id']]);
$user = $stmt_user->fetch(PDO::FETCH_ASSOC);
$profile_image = (!empty($user['profile_image'])) ? 'uploads/' . $user['profile_image'] : 'uploads/default.png';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title><?= htmlspecialchars($interview['title']) ?> — AI Interview</title>
<style>
:root{
  --primary:#7c5fff;
  --primary-soft:#9f8bff;
  --accent-2:#ff6fa3;
  --bg:#020617;
  --card:#020617;
  --card-alt:#030712;
  --muted:#9ca3af;
}

/* Global */
*{ box-sizing:border-box; }

body{
  margin:0;
  font-family: "Segoe UI", system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
  background: radial-gradient(circle at top, #0b1120, #020617 55%);
  color:#e5e7eb;
  min-height:100vh;
}

/* Page container */
.container{
  max-width: 980px;
  margin: 24px auto 40px;
  padding: 0 18px;
}

/* Header */
header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:18px;
}

.logo{
  font-weight:700;
  font-size:1.4rem;
  display:flex;
  align-items:center;
  gap:6px;
}

.logo::before{
  content:"⚙️";
  font-size:1.1rem;
}

.logo{
  background: linear-gradient(90deg,var(--primary-soft),var(--accent-2));
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
}

.header-right{
  display:flex;
  align-items:center;
  gap:10px;
}

.profile-pic{
  width:40px;
  height:40px;
  border-radius:50%;
  object-fit:cover;
  border:2px solid var(--primary-soft);
}

/* Hero */
.hero{
  background: radial-gradient(circle at top left,#1d2338,#020617);
  padding:18px 18px 16px;
  border-radius:18px;
  margin-bottom:18px;
  border:1px solid rgba(129,140,248,0.25);
  box-shadow:0 18px 45px rgba(15,23,42,0.9);
}

.hero h2{
  margin:0;
  font-size:1.4rem;
}

.hero .small{
  margin-top:6px;
}

/* Layout (single column) */
.layout{
  display:block;
}

/* Chat card */
.chat-card{
  background: linear-gradient(145deg, #020617, #030712);
  padding:16px 16px 14px;
  border-radius:18px;
  margin-top:10px;
  border:1px solid rgba(31,41,55,.9);
  box-shadow:0 20px 50px rgba(15,23,42,0.95);
}

/* Chat box */
.chat-box{
  background: radial-gradient(circle at top,#020617,#020617 40%,#020617 100%);
  height:260px;
  overflow:auto;
  padding:14px 12px;
  border-radius:14px;
  display:flex;
  flex-direction:column;
  gap:12px;
  border:1px solid rgba(55,65,81,0.8);
}

/* Message bubbles */
.ai-bubble{
  align-self:flex-start;
  background:#020617;
  padding:11px 13px;
  border-radius:14px 14px 14px 4px;
  max-width:78%;
  box-shadow:0 10px 28px rgba(0,0,0,0.75);
  white-space:pre-wrap;
  border:1px solid rgba(148,163,184,0.35);
  font-size:0.9rem;
}

.user-bubble{
  align-self:flex-end;
  background: linear-gradient(120deg,var(--primary),var(--primary-soft));
  padding:11px 13px;
  border-radius:14px 14px 4px 14px;
  max-width:78%;
  color:#fff;
  white-space:pre-wrap;
  box-shadow:0 10px 24px rgba(88,28,135,0.9);
  font-size:0.9rem;
}

/* Typing indicator */
.typing{
  display:flex;
  gap:6px;
  align-items:center;
  background:#020617;
  border-radius:999px;
  padding:8px 10px;
  border:1px solid rgba(148,163,184,0.35);
}
.typing-dot{
  width:7px;
  height:7px;
  background:#6b7280;
  border-radius:50%;
  animation:blink 1s infinite;
}
.typing-dot:nth-child(2){ animation-delay:.12s }
.typing-dot:nth-child(3){ animation-delay:.24s }
@keyframes blink{
  0%{opacity:.25}
  50%{opacity:1}
  100%{opacity:.25}
}

/* Controls row (Start / End / Download) */
.controls{
  margin-top:14px;
  display:flex;
  gap:10px;
  align-items:center;
  flex-wrap:wrap;
}

/* Inputs */
#userInput{
  flex:1;
  width:100%;
  min-height:72px;
  max-height:200px;
  padding:12px 12px;
  background:#020617;
  color:#e5e7eb;
  border:1px solid rgba(55,65,81,0.9);
  border-radius:12px;
  resize:vertical;
  font-size:0.95rem;
  line-height:1.4;
  white-space:pre-wrap;
  overflow-wrap:break-word;
  outline:none;
  transition:border-color .18s, box-shadow .18s, background .18s;
}

#userInput:focus{
  border-color:var(--primary-soft);
  box-shadow:0 0 0 1px rgba(129,140,248,0.5);
}

/* Buttons */
button{
  background: linear-gradient(120deg,var(--primary),var(--primary-soft));
  color:#fff;
  border:none;
  padding:10px 16px;
  border-radius:999px;
  cursor:pointer;
  font-weight:600;
  font-size:0.9rem;
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:6px;
  box-shadow:0 12px 25px rgba(88,28,135,0.6);
  transition:transform .1s ease, box-shadow .1s ease, filter .15s;
}

button:hover{
  transform:translateY(-1px);
  filter:brightness(1.05);
}

button.secondary{
  background:#111827;
  box-shadow:none;
  border:1px solid rgba(55,65,81,0.9);
}

/* Input area wrapper */
#inputArea{
  margin-top:14px;
}

/* Send + mic row */
#inputArea > div{
  display:flex;
  gap:8px;
}

/* Download button container */
#downloadBtn{
  font-size:0.8rem;
  padding:8px 12px;
}

/* Small text */
.small{
  color:var(--muted);
  font-size:0.85rem;
}

/* Mobile tweaks */
@media (max-width: 640px){
  .chat-box{
    height:220px;
  }
  .chat-card{
    padding:14px 12px;
  }
}
</style>
</head>
<body>
<div class="container">
  <header>
    <div class="logo">Interview Coach</div>
    <div class="header-right">
      <!-- keep empty or later add profile / nav if you want -->
    </div>
  </header>

  <section class="hero">
    <h2><?= htmlspecialchars($interview['title']) ?></h2>
    <p class="small"><?= htmlspecialchars($interview['description']) ?></p>
  </section>

  <div class="layout">
    <div class="chat-col chat-card">
      <div id="chatBox" class="chat-box" role="log" aria-live="polite">
        <!-- messages appear here -->
      </div>

      <div class="controls">
        <button id="startBtn">▶ Start Interview</button>
        <button id="endBtn" class="secondary" style="display:none;">⏹ End Session</button>
        <button id="downloadBtn" class="secondary" style="margin-left:auto;">⬇️ Transcript</button>
      </div>

      <div id="inputArea" style="display:none;">
        <textarea id="userInput" placeholder="Type your answer..."></textarea>

        <div>
          <button id="sendBtn">Send</button>
          <button id="micBtn" class="secondary">🎤</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
const chatBox = document.getElementById('chatBox');
const startBtn = document.getElementById('startBtn');
const endBtn = document.getElementById('endBtn');
const sendBtn = document.getElementById('sendBtn');
const userInput = document.getElementById('userInput');
const inputArea = document.getElementById('inputArea');
const downloadBtn = document.getElementById('downloadBtn');
const micBtn = document.getElementById('micBtn');

const jobTitle = <?= json_encode($interview['title']) ?>;
const jobDescription = <?= json_encode($interview['description']) ?>;

const feedbackUrl = 'feedback.php?interview_id=<?= (int)$interview_id ?>';

let history = []; // {role: 'assistant'|'user'|'system', content: '...'}
let sessionActive = false;

function appendBubble(role, text) {
  const el = document.createElement('div');
  el.className = role === 'assistant' ? 'ai-bubble' : 'user-bubble';
  el.innerHTML = text.replace(/\n/g,'<br>');
  chatBox.appendChild(el);
  chatBox.scrollTop = chatBox.scrollHeight;
}

function showTypingIndicator() {
  const t = document.createElement('div');
  t.id = 'typingIndicator';
  t.className = 'ai-bubble typing';
  t.innerHTML = '<div class="typing-dot"></div><div class="typing-dot"></div><div class="typing-dot"></div>';
  chatBox.appendChild(t);
  chatBox.scrollTop = chatBox.scrollHeight;
}
function hideTypingIndicator() {
  const t = document.getElementById('typingIndicator');
  if (t) t.remove();
}

async function callBackend(message = '') {
  try {
    showTypingIndicator();
    const res = await fetch('backend_api_chat.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        history: history,
        message: message,
        jobTitle: jobTitle,
        jobDescription: jobDescription
      })
    });

    const text = await res.text();
    console.log('Raw backend response:', text);

    let j;
    try {
      j = JSON.parse(text);
    } catch (e) {
      hideTypingIndicator();
      appendBubble('assistant', 'Error: backend did not return valid JSON.');
      console.error('JSON parse error:', e);
      return null;
    }

    console.log('Parsed backend JSON:', j);
    hideTypingIndicator();

    if (j.error) {
      appendBubble('assistant', 'Error: ' + j.error);
      return null;
    }

    const reply =
      j.reply ||
      j.response ||
      j.message ||
      j.content ||
      j.assistant ||
      j.assistant_reply ||
      null;

    if (!reply) {
      appendBubble('assistant', 'Error: No reply field found in backend response.');
      return null;
    }

    return reply;
  } catch (err) {
    hideTypingIndicator();
    appendBubble('assistant', 'Network error: ' + err.message);
    console.error('Network/JS error:', err);
    return null;
  }
}

// Start session
startBtn.addEventListener('click', async () => {
  sessionActive = true;
  startBtn.style.display = 'none';
  endBtn.style.display = 'inline-flex';
  inputArea.style.display = 'block';

  const reply = await callBackend('');
  if (reply) {
    history.push({role: 'assistant', content: reply});
    appendBubble('assistant', reply);
  }
});

// Send user's answer
sendBtn.addEventListener('click', async () => {
  const text = userInput.value.trim();
  if (!text) return;

  history.push({role: 'user', content: text});
  appendBubble('user', text);
  userInput.value = '';

  const reply = await callBackend(text);
  if (reply) {
    history.push({role: 'assistant', content: reply});
    appendBubble('assistant', reply);
  }
});

// End session
endBtn.addEventListener('click', () => {
  sessionActive = false;
  inputArea.style.display = 'none';
  endBtn.style.display = 'none';

  appendBubble('assistant', 'This session has ended. Good luck! Redirecting to feedback...');

  setTimeout(() => {
    window.location.href = 'feedback.php?interview_id=<?= (int)$interview_id ?>';
  }, 1000);
});

// Download transcript
downloadBtn.addEventListener('click', () => {
  const lines = history.map(m => (m.role === 'assistant' ? 'AI: ' : 'You: ') + m.content);
  const blob = new Blob([lines.join("\n\n")], {type:'text/plain'});
  const a = document.createElement('a');
  a.href = URL.createObjectURL(blob);
  a.download = 'interview_transcript.txt';
  a.click();
  URL.revokeObjectURL(a.href);
});

// Send on Enter (shift+enter for newline)
userInput.addEventListener('keydown', (e) => {
  if (e.key === 'Enter' && !e.shiftKey) {
    e.preventDefault();
    sendBtn.click();
  }
});

/* --------- SPEECH TO TEXT (MIC) --------- */
let recognition = null;
let isListening = false;
let micPermissionGranted = false;

// Ask mic permission
async function requestMicPermission() {
  try {
    await navigator.mediaDevices.getUserMedia({ audio: true });
    micPermissionGranted = true;
    console.log("Mic permission granted.");
  } catch (err) {
    micPermissionGranted = false;
    console.error("Mic permission denied:", err);
    alert("Please click the lock icon in the URL bar and ALLOW microphone access.");
  }
}

// Setup recognition
function setupSpeechRecognition() {
  const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
  if (!SR) {
    micBtn.textContent = "❌ Unsupported";
    micBtn.disabled = true;
    alert("Your browser does NOT support Speech Recognition. Use Chrome.");
    return;
  }

  recognition = new SR();
  recognition.lang = "en-IN";
  recognition.interimResults = true;
  recognition.continuous = false;

  recognition.onstart = () => {
    isListening = true;
    micBtn.textContent = "🎙️ Listening...";
  };

  recognition.onresult = (event) => {
    let finalText = "";

    for (let i = event.resultIndex; i < event.results.length; i++) {
      if (event.results[i].isFinal) {
        finalText += event.results[i][0].transcript;
      }
    }

    if (finalText.trim() !== "") {
      userInput.value += (userInput.value ? " " : "") + finalText.trim();
    }
  };

  recognition.onerror = (event) => {
    console.error("Speech recognition error:", event.error);
    micBtn.textContent = "🎤";

    if (event.error === "not-allowed") {
      alert("Microphone access blocked. Please allow it in browser settings.");
    }
  };

  recognition.onend = () => {
    isListening = false;
    micBtn.textContent = "🎤";
  };
}

async function toggleVoice() {
  if (!recognition) {
    setupSpeechRecognition();
  }

  if (!micPermissionGranted) {
    await requestMicPermission();
    if (!micPermissionGranted) return;
  }

  try {
    if (isListening) {
      recognition.stop();
    } else {
      recognition.start();
    }
  } catch (err) {
    console.error("Start error:", err);
  }
}

micBtn.addEventListener("click", () => {
  toggleVoice();
});

// Initialize
setupSpeechRecognition();
window.addEventListener('load', () => {
    startBtn.click();
});

</script>
</body>
</html>
