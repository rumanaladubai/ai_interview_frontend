<?php
require 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // trim to avoid extra spaces
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // 1️⃣ Get user ONLY by email (no role condition here)
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        // No such email
        $error = "No user found with this email.";
    } elseif (!password_verify($password, $user['password'])) {
        // Password wrong
        $error = "Incorrect password.";
    } elseif (($user['role'] ?? 'user') !== 'admin') {
        // User exists, password ok, but not admin
        $error = "This user is not an admin.";
    } else {
        // ✅ All good – login as admin
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role']      = $user['role'];

        header('Location: admin_dashboard.php');
        exit;
    }

    // 👉 If you want to debug, you can temporarily uncomment this:
    /*
    echo "<pre>";
    var_dump($user);
    echo "</pre>";
    */
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Login</title>
    <style>
        body {
          background-color: #0d0d0d;
          height: 100vh;
          display: flex;
          justify-content: center;
          align-items: center;
          color: white;
          font-family: Arial, sans-serif;
          margin: 0;
        }
        .container {
          background-color: #1a1a1a;
          padding: 2rem;
          border-radius: 10px;
          width: 350px;
          box-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
        }
        h2 {
          margin-top: 0;
        }
        input {
          width: 100%;
          padding: 0.6rem;
          border: none;
          border-radius: 8px;
          margin-bottom: 1rem;
          background-color: #2a2a2a;
          color: white;
        }
        .button {
          width: 100%;
          padding: 0.8rem;
          background: linear-gradient(90deg, #9f8bff, #7c5fff);
          border: none;
          border-radius: 25px;
          font-weight: bold;
          color: white;
          cursor: pointer;
        }
        .button:hover {
          background: linear-gradient(90deg, #b2a3ff, #9171ff);
        }
        .error {
          color: #ff8080;
          font-size: 0.9rem;
          margin-bottom: 0.8rem;
        }
        a.back {
          display: inline-block;
          margin-top: 0.8rem;
          font-size: 0.85rem;
          color: #bbb;
          text-decoration: none;
        }
        a.back:hover {
          text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Admin Login</h2>
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <input type="text" name="email" placeholder="Admin Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button class="button" type="submit">Login</button>
    </form>
    <a href="login.php" class="back">← Back to user login</a>
</div>
</body>
</html>
