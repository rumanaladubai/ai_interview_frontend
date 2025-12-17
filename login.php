<?php
require 'config.php';

// Make sure session_start() is called in config.php.
// If not, add this line here:
// session_start();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        // store user data in session
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['user_name'] = $user['name'];

        // store role
        $_SESSION['role'] = $user['role'] ?? 'user';

        // redirect based on role
        if ($_SESSION['role'] === 'admin') {
            header('Location: admin_dashboard.php');
        } else {
            header('Location: dashboard.php');
        }
        exit;

    } else {
        $error = 'Invalid email or password';
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Login - Interview Coach</title>
<style>
  :root {
    --primary: #7c5fff;
    --primary-hover: #9f8bff;
    --bg: #0d0d0d;
    --card-bg: #1a1a1a;
    --text-light: #aaa;
  }

  * {
    box-sizing: border-box;
  }

  body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: var(--bg);
    color: #fff;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }

  /* Top bar – same vibe as index */
  .topbar {
    background: #111;
    border-bottom: 1px solid #333;
    padding: 0.9rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .topbar-logo {
    font-size: 1.2rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.4rem;
  }

  .topbar-logo span.brand {
    background: linear-gradient(90deg,#9f8bff,#7c5fff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  .topbar-right {
    display: flex;
    gap: 0.7rem;
    flex-wrap: wrap;
  }

  .nav-pill {
    padding: 0.4rem 1.1rem;
    border-radius: 999px;
    font-size: 0.85rem;
    border: 1px solid #333;
    background: rgba(255,255,255,0.02);
    color: #eee;
    text-decoration: none;
    font-weight: 500;
    transition: 0.2s ease;
  }

  .nav-pill.primary {
    border: none;
    background: linear-gradient(90deg,#9f8bff,#7c5fff);
    color: #fff;
  }

  .nav-pill:hover {
    background: #1e1e1e;
    transform: translateY(-1px);
  }

  .nav-pill.primary:hover {
    filter: brightness(1.06);
  }

  /* Center wrapper */
  .page-wrap {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 2rem 1rem;
  }

  .container {
    background: radial-gradient(circle at top left, #272045, #141421);
    border-radius: 20px;
    padding: 2rem 2.2rem 2.1rem;
    width: 100%;
    max-width: 380px;
    box-shadow: 0 0 26px rgba(0,0,0,0.8);
    border: 1px solid #2a2744;
  }

  .logo {
    text-align: center;
    margin-bottom: 0.3rem;
    font-size: 1.4rem;
    font-weight: bold;
  }

  .logo span {
    background: linear-gradient(90deg,#9f8bff,#7c5fff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  .subtitle {
    text-align: center;
    margin-bottom: 1.4rem;
    font-size: 0.9rem;
    color: var(--text-light);
    border-bottom: 1px dotted #555;
    padding-bottom: 0.7rem;
  }

  h2 {
    margin: 0 0 0.9rem;
    font-size: 1.1rem;
  }

  label {
    display: block;
    margin-bottom: 0.3rem;
    font-size: 0.85rem;
  }

  input[type="text"],
  input[type="email"],
  input[type="password"],
  input[type="file"] {
    width: 100%;
    padding: 0.55rem 0.65rem;
    border: 1px solid #3a3a3a;
    border-radius: 10px;
    margin-bottom: 0.9rem;
    background-color: #15151f;
    color: white;
    font-size: 0.9rem;
  }

  input[type="text"]:focus,
  input[type="password"]:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 1px rgba(124,95,255,0.5);
  }

  input::file-selector-button {
    background-color: #444;
    border: none;
    padding: 0.5rem;
    color: white;
    border-radius: 6px;
  }

  .button {
    width: 100%;
    padding: 0.75rem;
    background: linear-gradient(90deg, #9f8bff, #7c5fff);
    border: none;
    border-radius: 999px;
    font-weight: bold;
    color: white;
    cursor: pointer;
    transition: 0.25s ease;
    font-size: 0.95rem;
    margin-top: 0.2rem;
  }

  .button:hover {
    filter: brightness(1.06);
    transform: translateY(-1px);
  }

  .error {
    background: rgba(130, 41, 41, 0.25);
    border: 1px solid #ff9b9b;
    color: #ffd4d4;
    padding: 0.5rem 0.7rem;
    border-radius: 8px;
    font-size: 0.85rem;
    margin-bottom: 0.8rem;
  }

  .muted {
    font-size: 0.85rem;
    color: var(--text-light);
    margin-top: 0.9rem;
    text-align: center;
  }

  .muted a {
    color: var(--primary-hover);
    text-decoration: none;
    font-weight: 500;
  }

  .muted a:hover {
    text-decoration: underline;
  }

  @media (max-width: 600px) {
    .topbar {
      padding: 0.8rem 1.1rem;
    }
    .container {
      padding: 1.7rem 1.6rem 1.8rem;
    }
  }
</style>
</head>
<body>

  <!-- Top navigation (matches index/admin style) -->
  <div class="topbar">
    <div class="topbar-logo">
      ⚙️ <span class="brand">Interview Coach</span>
    </div>
    <div class="topbar-right">
      <a href="index.php" class="nav-pill">Home</a>
      <a href="register.php" class="nav-pill">Sign up</a>
      
    </div>
  </div>

  <div class="page-wrap">
    <div class="container">
      <div class="logo">⚙️ <span>Interview Coach</span></div>
      <div class="subtitle">Practice job interviews with AI</div>

      <form class="cardauth" method="post">
        <h2>Login</h2>
        <?php if (!empty($error)) echo '<p class="error">'.htmlspecialchars($error).'</p>'; ?>

        <input name="email" type="text" placeholder="Email" required>
        <input name="password" type="password" placeholder="Password" required>

        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <button class="button" type="submit">Login</button>

        <p class="muted">
          No account?
          <a href="register.php">Register</a>
        </p>
      </form>
    </div>
  </div>
</body>
</html>
