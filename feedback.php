<?php
// feedback.php
require __DIR__ . '/config.php';
require_login();

// ✅ first try GET, then fall back to session
$interviewId = $_GET['interview_id'] ?? ($_SESSION['interview_id'] ?? null);


if (!$interviewId) {
    echo "<!doctype html><html><body><h2>No interview session found.</h2><p><a href='dashboard.php'>Back to dashboard</a></p></body></html>";
    exit;
}


// Fetch transcript row
$stmt = $pdo->prepare("SELECT * FROM interview_transcripts WHERE interview_id = ?");
$stmt->execute([$interviewId]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    echo "<!doctype html><html><body><h2>Transcript not found.</h2><p>If you just started the interview, please begin a session first.</p><p><a href='dashboard.php'>Back to dashboard</a></p></body></html>";
    exit;
}

// history_json stored in DB is expected to be valid JSON
$historyJson = $row['history_json'] ?? '[]';
$historyArr = json_decode($historyJson, true);
if (!is_array($historyArr)) {
    // fallback to empty
    $historyArr = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Interview Feedback</title>
    <link rel="stylesheet" href="./index_style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root{
            --primary:#7c5fff;
            --primary-soft:#9f8bff;
            --accent-2:#ff6fa3;
            --bg:#020617;
            --card:#020617;
            --muted:#9ca3af;
        }

        *{ box-sizing:border-box; }

        body {
            margin:0;
            background: radial-gradient(circle at top, #0b1120, #020617 55%);
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            color: #e8eef7;
            min-height:100vh;
            display:flex;
            align-items:flex-start;
            justify-content:center;
            padding:32px 16px;
        }

        .glass-panel {
            background: radial-gradient(circle at top left,#111827,#020617);
            border-radius: 20px;
            border: 1px solid rgba(148,163,184,0.28);
            padding: 32px 26px 36px;
            backdrop-filter: blur(18px);
            max-width: 1100px;
            width:100%;
            box-shadow: 0 26px 60px rgba(15,23,42,0.95);
        }

        .page-header{
            text-align:center;
            margin-bottom:10px;
        }

        .page-header h1{
            font-size:2rem;
            margin:0;
            background: linear-gradient(90deg,var(--primary-soft),var(--accent-2));
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            font-weight:700;
        }

        .page-header p{
            margin:6px 0 0;
            color:var(--muted);
            font-size:0.95rem;
        }

        .grid-layout{
            display:grid;
            grid-template-columns: minmax(0,0.9fr) minmax(0,1.7fr);
            gap:28px;
            margin-top:32px;
        }

        @media(max-width:800px){
            .grid-layout{
                grid-template-columns:1fr;
            }
        }

        /* Score card */
        .score-card{
            background: radial-gradient(circle at top,#020617,#020617 60%);
            border-radius:18px;
            padding:22px 18px 24px;
            border:1px solid rgba(75,85,99,0.85);
            text-align:center;
            box-shadow:0 16px 45px rgba(15,23,42,0.9);
        }

        .score-card h3{
            margin:0;
            color:var(--muted);
            font-size:0.95rem;
            letter-spacing:0.04em;
            text-transform:uppercase;
        }

        #score-display{
            font-size:3.6rem;
            font-weight:800;
            margin:18px 0 6px;
            background: radial-gradient(circle at top,var(--primary-soft),var(--accent-2));
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
        }

        #score-msg{
            margin:0;
            font-size:0.95rem;
            color:#e5e7eb;
        }

        .score-actions{
            margin-top:22px;
            display:flex;
            flex-direction:column;
            gap:12px;
        }

        .btn-primary {
            background: linear-gradient(120deg, #8b5cf6, #ff6fa3);
            padding: 12px 24px;
            border-radius: 999px;
            font-weight: 600;
            color: white;
            transition: 0.15s;
            display: inline-flex;
            align-items:center;
            justify-content:center;
            gap:6px;
            text-decoration:none;
            font-size:0.95rem;
            box-shadow:0 14px 32px rgba(88,28,135,0.7);
            border:none;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            filter:brightness(1.05);
        }

        /* Detailed feedback */
        h3.section-title{
            margin:0 0 14px;
            font-size:1.05rem;
        }

        #qa-list{
            display:flex;
            flex-direction:column;
            gap:18px;
        }

        .qa-card{
            background: rgba(15,23,42,0.85);
            padding:18px 16px;
            border-radius:14px;
            border:1px solid rgba(55,65,81,0.9);
        }

        .qa-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:8px;
            margin-bottom:10px;
        }

        .qa-header h4{
            margin:0;
            font-size:0.95rem;
        }

        .qa-score{
            font-weight:700;
            font-size:0.9rem;
        }

        .qa-answer{
            color:var(--muted);
            font-style:italic;
            font-size:0.9rem;
            margin:0 0 10px;
        }

        .qa-feedback-box{
            background:rgba(15,23,42,0.9);
            padding:12px 12px;
            border-radius:10px;
            border:1px solid rgba(75,85,99,0.8);
        }

        .qa-feedback-box h5{
            margin:0 0 8px;
            font-size:0.9rem;
        }

        .qa-feedback-box ul{
            padding-left:20px;
            margin:0;
            color:#e5e7eb;
            font-size:0.88rem;
        }

        /* Bottom back button */
        .bottom-actions{
            margin-top:32px;
            text-align:center;
        }

        .bottom-actions .btn-primary{
            min-width:210px;
        }
    </style>
</head>
<body>
    <div class="glass-panel">
        <div class="page-header">
            <h1>Interview Feedback</h1>
            <p>Here is how you performed in your AI practice session.</p>
        </div>

        <div class="grid-layout">
            <!-- Score Card -->
            <div class="score-card">
                <h3>Overall Score</h3>
                <div id="score-display">--</div>
                <p id="score-msg">Calculating...</p>

                <div class="score-actions">
                    <a href="download_transcript.php?interview_id=<?= $interviewId ?>" 
                       class="btn-primary" 
                       download>
                       ⬇️ Download Transcript
                    </a>

                    <a href="candidate_review.php?interview_id=<?= $interviewId ?>" 
                       class="btn-primary">
                        ✍️ Give Your Review
                    </a>
                </div>
            </div>

            <!-- Detailed Feedback -->
            <div>
                <h3 class="section-title">Detailed Analysis</h3>
                <div id="qa-list">
                    <!-- JS will insert cards here -->
                </div>
            </div>
        </div>

        <div class="bottom-actions">
            <a href="dashboard.php" class="btn-primary">← Back to Dashboard</a>
        </div>
    </div>

    <script>
    // Server-side decoded transcript array is safely serialized as JSON here:
    const transcript = <?php echo json_encode($historyArr, JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT); ?>;

    // Send transcript to backend feedback API
    fetch("./backend_api_feedback.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ transcript: transcript })
    })
    .then(res => res.json())
    .then(data => {
        if (!data || !data.feedback || !Array.isArray(data.feedback)) {
            document.getElementById('score-msg').innerText = "Error generating feedback.";
            console.error('Feedback API returned:', data);
            return;
        }

        const list = document.getElementById('qa-list');
        let totalScore = 0;

        data.feedback.forEach((item, index) => {
            totalScore += (item.score || 0);

            const card = document.createElement("div");
            card.className = "qa-card";

            const isGood = (item.score || 0) > 70;
            const borderColor = isGood ? "rgba(34,197,94,0.6)" : "#ef4444";
            card.style.borderColor = borderColor;

            const safeQuestion = item.question || `Question ${index+1}`;
            const safeAnswer = item.answer || "";

            card.innerHTML = `
                <div class="qa-header">
                    <h4>Q${index + 1}: ${escapeHtml(safeQuestion)}</h4>
                    <span class="qa-score" style="color:${isGood ? "#22c55e" : "#ef4444"}">
                        ${item.score || 0}/100
                    </span>
                </div>

                <p class="qa-answer">"${escapeHtml(safeAnswer)}"</p>

                <div class="qa-feedback-box">
                    <h5>AI Feedback</h5>
                    <ul>
                        ${(item.feedback && item.feedback.length) 
                            ? item.feedback.map(f => `<li>${escapeHtml(f)}</li>`).join("") 
                            : '<li>No feedback available.</li>'}
                    </ul>
                </div>
            `;
            list.appendChild(card);
        });

        const avg = data.feedback.length ? Math.round(totalScore / data.feedback.length) : 0;
        document.getElementById("score-display").innerText = avg;

        let msg = "Keep practicing and improving!";
        if (avg > 85) msg = "Outstanding performance! 🔥";
        else if (avg > 70) msg = "Great job! You're on the right track.";
        else if (avg > 50) msg = "Decent start. Focus on the feedback notes.";
        document.getElementById("score-msg").innerText = msg;

    })
    .catch(err => {
        document.getElementById("score-msg").innerText = "Error: " + err;
        console.error(err);
    });

    // small helper to avoid injecting raw HTML
    function escapeHtml(s) {
        if (!s) return '';
        return String(s)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }
    </script>
</body>
</html>
