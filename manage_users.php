<?php
require 'config.php';
// If session_start() is not inside config.php, add: session_start();

// 🔐 Only admins allowed
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? 'user') !== 'admin') {
    header('Location: admin_login.php');
    exit;
}

$adminId = $_SESSION['user_id'];
$message = '';

// Handle role update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'change_role') {
    $userId = (int)($_POST['user_id'] ?? 0);
    $newRole = $_POST['role'] ?? 'user';

    if ($userId === $adminId) {
        $message = "You cannot change your own role.";
    } elseif (!in_array($newRole, ['user', 'admin'], true)) {
        $message = "Invalid role selected.";
    } else {
        $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->execute([$newRole, $userId]);
        $message = "User role updated.";
    }
}

// Handle delete user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_user') {
    $userId = (int)($_POST['user_id'] ?? 0);

    if ($userId === $adminId) {
        $message = "You cannot delete your own account.";
    } else {
        // Optional: also delete related attempts, responses, etc. if you want.
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $message = "User deleted.";
    }
}

// Fetch all users
$stmt = $pdo->query("SELECT id, name, email, role, created_at FROM users ORDER BY id DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Manage Users - Admin</title>
    <style>
        body {
          background-color: #050505;
          font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
          margin: 0;
          padding: 0;
          color: white;
        }

        .topbar {
          background-color: #111;
          padding: 1rem 2rem;
          display: flex;
          justify-content: space-between;
          align-items: center;
          border-bottom: 1px solid #333;
        }

        .logo {
          font-size: 1.2rem;
          font-weight: bold;
        }
        .logo span {
          color: #7c5fff;
        }

        .user-info {
          font-size: 0.9rem;
          color: #ccc;
        }
        .user-info a {
          color: #b9a6ff;
          text-decoration: none;
          margin-left: 0.7rem;
        }
        .user-info a:hover {
          text-decoration: underline;
        }

        .container {
          max-width: 1100px;
          margin: 2rem auto;
          padding: 0 1.2rem 2rem;
        }

        h1 {
          margin: 0 0 0.4rem;
        }

        .subtitle {
          margin: 0 0 1.3rem;
          color: #aaa;
          font-size: 0.95rem;
        }

        .message {
          padding: 0.6rem 0.8rem;
          border-radius: 8px;
          background-color: #102713;
          border: 1px solid #1e5a25;
          color: #b9ffbb;
          font-size: 0.85rem;
          margin-bottom: 1rem;
        }

        table {
          width: 100%;
          border-collapse: collapse;
          background-color: #101010;
          border-radius: 10px;
          overflow: hidden;
          font-size: 0.86rem;
        }

        th, td {
          padding: 0.55rem 0.7rem;
          text-align: left;
          border-bottom: 1px solid #222;
        }

        th {
          background-color: #181818;
          font-weight: 600;
        }

        tr:nth-child(even) {
          background-color: #111;
        }

        tr:last-child td {
          border-bottom: none;
        }

        .tag {
          display: inline-block;
          padding: 0.15rem 0.5rem;
          border-radius: 999px;
          font-size: 0.78rem;
          text-transform: uppercase;
          letter-spacing: 0.03em;
        }
        .tag-user {
          background-color: #1f3b4d;
          color: #bde3ff;
        }
        .tag-admin {
          background-color: #3b214d;
          color: #f0c2ff;
        }

        select {
          background-color: #1a1a1a;
          border-radius: 6px;
          border: 1px solid #444;
          color: white;
          padding: 0.25rem 0.4rem;
          font-size: 0.8rem;
        }

        .btn {
          border: none;
          border-radius: 999px;
          padding: 0.28rem 0.7rem;
          font-size: 0.78rem;
          cursor: pointer;
          margin-left: 0.3rem;
        }
        .btn-save {
          background: linear-gradient(90deg, #9f8bff, #7c5fff);
          color: white;
        }
        .btn-save:hover {
          opacity: 0.9;
        }
        .btn-delete {
          background-color: #3a1111;
          color: #ffb3b3;
          border: 1px solid #7a2828;
        }
        .btn-delete:hover {
          background-color: #501717;
        }

        .pill-email {
          display: inline-block;
          padding: 0.1rem 0.5rem;
          border-radius: 10px;
          background-color: #222;
          font-size: 0.76rem;
          color: #aaa;
        }

        .small {
          font-size: 0.78rem;
          color: #888;
        }
    </style>
</head>
<body>
    <div class="topbar">
  <div class="logo">⚙️ <span>Interview Coach</span> — Admin Dashboard</div>
</div>

<?php include 'admin_nav.php'; ?>

    <div class="container">
        <h1>Manage Users</h1>
        <p class="subtitle">
            View all registered users, update roles, and remove test accounts.
        </p>

        <?php if (!empty($message)): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if ($users): ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name & Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td>#<?= (int)$u['id'] ?></td>
                        <td>
                            <strong><?= htmlspecialchars($u['name']) ?></strong><br>
                            <span class="pill-email"><?= htmlspecialchars($u['email']) ?></span>
                        </td>
                        <td>
                            <span class="tag <?= ($u['role'] ?? 'user') === 'admin' ? 'tag-admin' : 'tag-user' ?>">
                                <?= strtoupper(htmlspecialchars($u['role'] ?? 'user')) ?>
                            </span>
                        </td>
                        <td>
                            <span class="small">
                                <?= htmlspecialchars($u['created_at']) ?>
                            </span>
                        </td>
                        <td>
                            <!-- Change role form -->
                            <form method="post" style="display:inline-block;">
                                <input type="hidden" name="action" value="change_role">
                                <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                                <select name="role">
                                    <option value="user" <?= ($u['role'] ?? 'user') === 'user' ? 'selected' : '' ?>>User</option>
                                    <option value="admin" <?= ($u['role'] ?? 'user') === 'admin' ? 'selected' : '' ?>>Admin</option>
                                </select>
                                <button type="submit" class="btn btn-save">Save</button>
                            </form>

                            <!-- Delete user form -->
                            <form method="post" style="display:inline-block;"
                                  onsubmit="return confirm('Delete this user permanently?');">
                                <input type="hidden" name="action" value="delete_user">
                                <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                                <button type="submit" class="btn btn-delete"
                                    <?= ($u['id'] == $adminId) ? 'disabled title="You cannot delete yourself"' : '' ?>>
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?>
            <p>No users found.</p>
        <?php endif; ?>
    </div>
</body>
</html>
