<?php
require 'config.php';
require_login();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? ''); // (not used but kept)
    $csrf = $_POST['csrf'] ?? '';

    if (!verify_csrf($csrf)) {
        $error = 'Invalid CSRF';
    }
    elseif ($title && $description) {

        $emptyQuestions = json_encode([]);

        $stmt = $pdo->prepare("
            INSERT INTO interviews (title, description, created_by, questions)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([
            $title,
            $description,
            $_SESSION['user_id'],      // maps to created_by
            $emptyQuestions
        ]);

        $newInterviewId = $pdo->lastInsertId();
        $_SESSION['interview_id'] = $newInterviewId;

        header("Location: start_interview.php?interview_id=$newInterviewId");
exit;

        exit;
    } 
    else {
        $error = 'Provide title and description';
    }
}
?>



<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Create Interview</title>

<link rel="stylesheet" href="./index_style.css">

<style>
:root{
    --primary: #7c5fff;
    --primary2: #ff6fa3;
    --gradient: linear-gradient(90deg,#9f8bff,#7c5fff);
    --bg-dark: #0b0e16;
    --card-bg: rgba(13, 21, 36, 0.88);
    --border: rgba(255,255,255,0.06);
    --text-soft: #b7c2d9;
}

/* Main background */
body{
    margin:0;
    min-height:100vh;
    padding:30px 15px;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Segoe UI',sans-serif;
    background: radial-gradient(circle at top, #111a27, #05070c);
    color:white;
}

/* Card */
.card{
    width: 820px;
    padding:45px;
    background: var(--card-bg);
    border-radius:22px;
    border:1px solid var(--border);
    box-shadow:0 0 35px rgba(124,95,255,0.15);
    position:relative;
    overflow:hidden;
}

/* Glow decor */
.card::before{
    content:"";
    position:absolute;
    top:-40%;
    right:-25%;
    width:500px;
    height:500px;
    background:radial-gradient(circle,#7c5fff55,#7c5fff00);
    filter:blur(55px);
    opacity:0.5;
}
.card::after{
    content:"";
    position:absolute;
    bottom:-35%;
    left:-25%;
    width:480px;
    height:480px;
    background:radial-gradient(circle,#ff6fa355,#ff6fa300);
    filter:blur(55px);
    opacity:0.4;
}

/* Title */
h2{
    margin:0 0 22px;
    font-size:32px;
    font-weight:700;
    background:var(--gradient);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

/* Inputs */
label{
    font-size:15px;
    margin-bottom:6px;
    font-weight:600;
    color:var(--text-soft);
}

input, textarea, select{
    width:100%;
    padding:14px;
    background: rgba(20,20,35,0.6);
    border:1px solid rgba(124,95,255,0.3);
    border-radius:12px;
    color:#ffffff;
    font-size:15px;
    outline:none;
    transition:.2s;
}

/* Style dropdown options */
select option {
    background:#0f1420;
    color:#ffffff;
    padding:10px;
    border:0;
}

/* Hover / Focus glow */
select:focus {
    border-color:#7c5fff;
    box-shadow:0 0 12px rgba(124,95,255,0.5);
}


input:focus, textarea:focus, select:focus{
    border-color:#7c5fff;
    box-shadow:0 0 12px rgba(120,88,255,0.4);
}

textarea{ resize: vertical; min-height:120px; }

/* Button */
.btn{
    width:100%;
    padding:18px;
    margin-top:15px;
    border:none;
    border-radius:14px;
    font-size:18px;
    font-weight:700;
    cursor:pointer;
    color:white;
    background:var(--gradient);
    box-shadow:0 6px 25px rgba(140,96,255,0.3);
    transition:.25s;
}
.btn:hover{
    transform:translateY(-3px);
    filter:brightness(1.15);
}

/* Error */
.error{
    background:rgba(255,0,0,0.15);
    border:1px solid rgba(255,0,0,0.35);
    padding:12px;
    border-radius:12px;
    margin-bottom:16px;
}
</style>

</head>

<body>

<div class="card">

    <h2>Create Interview</h2>

    <?php if($error): ?>
        <div class="error"><?=htmlspecialchars($error)?></div>
    <?php endif; ?>

    <form method="post" class="form-grid">

        <div class="field">
            <label>Interview Name / Role</label>
            <input type="text" name="title" placeholder="e.g. Senior Frontend Developer" required>
        </div>

        <div class="field">
            <label>Job Description (Optional)</label>
            <textarea name="description" placeholder="Paste job description here..."></textarea>
        </div>

        <div class="field">
            <label>Interview Type</label>
            <select name="category" required>
                <option value="">--Select--</option>
                <option value="Technical">Technical</option>
                <option value="Non-Technical">Non-Technical</option>
                <option value="Behavioral">Behavioral</option>
                <option value="Mixed">Mixed (Technical + Behavioral)</option>
            </select>
        </div>

        <!-- CSRF -->
        <input type="hidden" name="csrf" value="<?=csrf_token()?>">

        <button class="btn" type="submit">Start Interview</button>

    </form>

</div>

</body>
</html>
