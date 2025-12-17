<style>
.nav-container {
  text-align:center;
  padding:1rem 0 1.3rem;
  border-bottom:1px solid #222;
}

.user-label {
  color:#b693ff;
  font-size:.95rem;
  margin-bottom:.6rem;
}

.nav-links {
  display:flex;
  justify-content:center;
  flex-wrap:wrap;
  gap:.6rem;
}

.nav-btn {
  background:#1e1e1e;
  border:1px solid #3a3a3a;
  padding:.5rem 1rem;
  border-radius:25px;
  font-size:.87rem;
  color:white;
  text-decoration:none;
  transition:.25s ease;
}
.nav-btn:hover {
  background:linear-gradient(90deg,#9f8bff,#7c5fff);
  border-color:#7c5fff;
  transform:translateY(-2px);
}

.logout {
  background:#6e1c1c;
  border-color:#a33;
}
.logout:hover {
  background:#a33;
  border-color:#ff5555;
}
</style>


<div class="nav-container">
  <div class="user-label">
    Logged in as <strong><?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></strong>
  </div>

  <div class="nav-links">
    <a class="nav-btn" href="admin_dashboard.php">🏠 Dashboard</a>
    <a class="nav-btn" href="manage_users.php">👤 Manage Users</a>
    <a class="nav-btn" href="manage_interviews.php">📝 Manage Interviews</a>
    
    <a class="nav-btn" href="view_messages.php">💬 View Messages</a>
    <a class="nav-btn logout" href="logout.php">🚪 Logout</a>
  </div>
</div>
