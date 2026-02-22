<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$role = strtolower(trim($_SESSION['role'] ?? ''));

if ($role !== 'admin') {
  http_response_code(403);
  require 'header.php';
  echo "<h2 class='error'>Access denied. Admins only.</h2>";
  echo "<div class='card'><p>You can see the Admin button, but only admin accounts can access this page.</p></div>";
  require 'footer.php';
  exit;
}

// CSRF token for delete actions
if (empty($_SESSION['csrf'])) {
  $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

// Stats (prepared statements)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM users");
$stmt->execute();
$totalUsers = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM posts");
$stmt->execute();
$totalPosts = (int)$stmt->fetchColumn();

// Latest posts
$stmt = $pdo->prepare("
  SELECT p.id, p.title, p.created_at, u.username
  FROM posts p
  JOIN users u ON u.id = p.user_id
  ORDER BY p.created_at DESC
  LIMIT 5
");
$stmt->execute();
$latest = $stmt->fetchAll();
?>

<?php require 'header.php'; ?>

<h2>Admin Panel</h2>
<p class="success"><b>Access granted.</b> You are an administrator.</p>

<div class="grid">
  <div class="kpi blue">
    <h3>👥 Total Users</h3>
    <div class="big"><?php echo $totalUsers; ?></div>
    <div class="small">Accounts in the system</div>
  </div>

  <div class="kpi purple">
    <h3>📰 Total Posts</h3>
    <div class="big"><?php echo $totalPosts; ?></div>
    <div class="small">Announcements created</div>
  </div>

  <div class="kpi orange">
    <h3>🛡️ Moderation</h3>
    <div class="big" style="font-size:16px;">Enabled</div>
    <div class="small">Admin can delete posts</div>
  </div>
</div>

<hr class="soft">

<div class="card">
  <h3>Latest 5 Posts</h3>

  <?php if (!$latest): ?>
    <p>No posts yet.</p>
  <?php else: ?>
    <?php foreach ($latest as $p): ?>
      <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; padding:10px 0; border-top:1px solid #edf0f6;">
        <div>
          <b><?php echo htmlspecialchars($p['title']); ?></b>
          <div class="small">By <?php echo htmlspecialchars($p['username']); ?> • <?php echo htmlspecialchars($p['created_at']); ?></div>
        </div>

        <form method="POST" action="delete_post.php" onsubmit="return confirm('Delete this post?');" style="margin:0;">
          <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['csrf']); ?>">
          <input type="hidden" name="post_id" value="<?php echo (int)$p['id']; ?>">
          <button class="btn" type="submit" style="background:#b00020;">🗑 Delete</button>
        </form>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<?php require 'footer.php'; ?>

