<?php require 'config.php'; require_login(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>FAQ – Interview Coach AI</title>
<style>
    body { margin:0; font-family:'Segoe UI'; background:#0d0d0d; color:white; }
    .section { max-width:1100px; margin:auto; padding:2rem; }

    h1 { font-size:2rem; margin-bottom:1rem; color:#7c5fff; }
    .faq-item {
        background:#1a1a1a;
        margin:1rem 0;
        padding:1.5rem;
        border-radius:10px;
        transition:0.3s;
        border-left:4px solid #7c5fff;
    }
    .faq-item:hover { background:#222; }

    .faq-item h3 { margin:0 0 0.5rem; color:#9f8bff; }

</style>
</head>
<body>



<div class="section">
<h1>Frequently Asked Questions</h1>

<div class="faq-item">
    <h3>What is Interview Coach?</h3>
    <p>A real-time AI-powered  Interview Coach  to practice interviews that helps you practice interviews for any job role.
    </p>
</div>

<div class="faq-item">
    <h3>How does the AI generate questions?</h3>
    <p>Our platform uses Groq-powered LLaMA models to generate job-specific questions.</p>
</div>

<div class="faq-item">
    <h3>Can I create unlimited interviews?</h3>
    <p>Yes, you can create and practice as many interviews as you like.</p>
</div>

<div class="faq-item">
    <h3>How accurate is the feedback?</h3>
    <p>Feedback is based on industry interview standards and best practices.</p>
</div>

<div class="faq-item">
    <h3>Can I use it for technical interviews?</h3>
    <p>Absolutely. It supports coding, engineering, backend, frontend, and more technical roles.</p>
</div>

</div>

</body>
</html>
