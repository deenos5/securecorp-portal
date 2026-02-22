<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$role = strtolower(trim($_SESSION['role'] ?? ''));

if (empty($_SESSION['csrf'])) {
  $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

$stmt = $pdo->prepare("
  SELECT p.id, p.title, p.body, p.created_at, p.department, p.priority, u.username
  FROM posts p
  JOIN users u ON p.user_id = u.id
  ORDER BY p.created_at DESC
");
$stmt->execute();
$ann = $stmt->fetchAll();
?>
<?php require 'header.php'; ?>

<h2>Company Announcements</h2>
<p class="small">SecureCorp internal announcements for employees (HR, IT, Operations, Events).</p>

<?php if (!$ann): ?>
  <p>No announcements yet. Publish one!</p>
<?php else: ?>
  <?php foreach ($ann as $a): ?>
    <div class="card">
      <h3><?php echo htmlspecialchars($a['title']); ?></h3>

      <p class="small">
        By <b><?php echo htmlspecialchars($a['username']); ?></b>
        • <?php echo htmlspecialchars($a['created_at']); ?>
        • <span class="badge"><?php echo htmlspecialchars($a['department']); ?></span>
        <?php if ($a['priority'] === 'Urgent'): ?>
          <span class="badge" style="background:#ffe6e6;color:#b00020;">URGENT</span>
        <?php elseif ($a['priority'] === 'Important'): ?>
          <span class="badge" style="background:#fff3d6;color:#8a4b00;">IMPORTANT</span>
        <?php else: ?>
          <span class="badge" style="background:#eaf7ea;color:#0b7a2c;">NORMAL</span>
        <?php endif; ?>
      </p>

      <p><?php echo nl2br(htmlspecialchars($a['body'])); ?></p>

      <?php if ($role === 'admin'): ?>
        <form method="POST" action="delete_post.php" onsubmit="return confirm('Delete this announcement?');">
          <input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['csrf']); ?>">
          <input type="hidden" name="post_id" value="<?php echo (int)$a['id']; ?>">
          <button class="btn" type="submit" style="background:#b00020;">🗑 Delete</button>
        </form>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<?php require 'footer.php'; ?>
