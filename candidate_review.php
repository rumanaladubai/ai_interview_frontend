<?php
// candidate_feedback.php
require __DIR__ . '/config.php';
require_login();

$interviewId = $_SESSION['interview_id'] ?? null;

if (!$interviewId) {
    echo "<!doctype html><html><body><h2>No interview session found.</h2><p><a href='dashboard.php'>Back to dashboard</a></p></body></html>";
    exit;
}

// If submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $rating = $_POST["rating"] ?? 0;
    $review = $_POST["review"] ?? "";

    $stmt = $pdo->prepare("INSERT INTO candidate_feedback (interview_id, rating, review) VALUES (?, ?, ?)");
    $stmt->execute([$interviewId, $rating, $review]);

    header("Location: dashboard.php?feedback_submitted=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Candidate Review</title>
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

        *{
            box-sizing:border-box;
        }

        body {
            margin: 0;
            padding: 0;
            background: radial-gradient(circle at top, #0b1120, #020617 55%);
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            color: #e8eef7;
            min-height: 100vh;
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
            max-width: 900px;
            width:100%;
            box-shadow: 0 26px 60px rgba(15,23,42,0.95);
        }

        h1 {
            text-align:center;
            font-size:2rem;
            margin:0;
            background: linear-gradient(90deg,var(--primary-soft),var(--accent-2));
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            font-weight:700;
        }

        .subtitle{
            text-align:center;
            color:var(--muted);
            margin:8px 0 4px;
            font-size:0.95rem;
        }

        .card {
            background: rgba(15,23,42,0.95);
            border: 1px solid rgba(55,65,81,0.9);
            padding: 20px 18px;
            border-radius: 16px;
            margin-top: 22px;
            box-shadow:0 16px 40px rgba(15,23,42,0.9);
        }

        .card h3{
            margin:0 0 10px;
            font-size:1rem;
        }

        textarea {
            width: 100%;
            height: 140px;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid rgba(75,85,99,0.9);
            background: rgba(15,23,42,0.9);
            color: #e8eef7;
            resize: none;
            font-size: 0.95rem;
        }

        textarea:focus{
            outline:none;
            border-color:var(--primary-soft);
            box-shadow:0 0 0 1px rgba(129,140,248,0.6);
        }

        .stars {
            display: flex;
            gap: 10px;
            font-size: 2rem;
            cursor: pointer;
            justify-content: center;
            margin: 16px 0 4px;
        }

        .star {
            color: #4b5563;
            transition: 0.2s;
        }

        .star.selected {
            color: #facc15;
            transform: scale(1.2);
            text-shadow:0 0 12px rgba(250,204,21,0.6);
        }

        .btn-primary {
            background: linear-gradient(120deg, #8b5cf6, #ff6fa3);
            padding: 12px 26px;
            border-radius: 999px;
            font-weight: 600;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
            transition: 0.15s;
            box-shadow:0 14px 32px rgba(88,28,135,0.7);
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:6px;
        }
        .btn-primary:hover { 
            transform: translateY(-1px);
            filter:brightness(1.05);
        }

        .actions{
            text-align:center; 
            margin-top:28px;
        }
    </style>
</head>

<body>

<div class="glass-panel">
    <h1>Candidate Experience Review</h1>
    <p class="subtitle">Tell us how your interview experience felt.</p>

    <form method="POST">
        
        <!-- Rating Card -->
        <div class="card">
            <h3>Rate Your Experience</h3>

            <div class="stars" id="starContainer">
                <span class="star" data-value="1">★</span>
                <span class="star" data-value="2">★</span>
                <span class="star" data-value="3">★</span>
                <span class="star" data-value="4">★</span>
                <span class="star" data-value="5">★</span>
            </div>

            <input type="hidden" name="rating" id="ratingInput" value="0">
        </div>

        <!-- Review Card -->
        <div class="card">
            <h3>Write About Your Experience</h3>
            <textarea name="review" placeholder="Describe how the interview went for you..."></textarea>
        </div>

        <div class="actions">
            <button type="submit" class="btn-primary">✅ Submit Feedback</button>
        </div>

    </form>
</div>

<script>
    const stars = document.querySelectorAll('.star');
    const ratingInput = document.getElementById('ratingInput');

    stars.forEach(star => {
        star.addEventListener('click', () => {
            const value = parseInt(star.dataset.value);
            ratingInput.value = value;

            stars.forEach(s => s.classList.remove('selected'));
            for (let i = 0; i < value; i++) {
                stars[i].classList.add('selected');
            }
        });
    });
</script>

</body>
</html>
