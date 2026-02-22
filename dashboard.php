<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$userId = $_SESSION['user_id'];
$role = strtolower(trim($_SESSION['role'] ?? ''));

// KPIs (prepared statements)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM posts");
$stmt->execute();
$totalPosts = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE priority = 'Urgent'");
$stmt->execute();
$urgentCount = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE user_id = ?");
$stmt->execute([$userId]);
$myPosts = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT MAX(created_at) FROM posts");
$stmt->execute();
$lastPost = $stmt->fetchColumn();
$lastPost = $lastPost ? $lastPost : "No posts yet";
?>
<?php require 'header.php'; ?>

<h2>Dashboard</h2>
<p class="small">
  Purpose: A secure bulletin board where team members share updates and the admin moderates content.
</p>

<div class="grid">
  <div class="kpi blue">
    <h3>📰 Total Posts</h3>
    <div class="big"><span class="counter" data-target="<?php echo (int)$totalPosts; ?>">0</span></div>
    <div class="small">All announcements in the system</div>
  </div>

  <div class="kpi green">
    <h3>👤 Your Posts</h3>
    <div class="big"><span class="counter" data-target="<?php echo (int)$myPosts; ?>">0</span></div>
    <div class="small">Posts created by you</div>
  </div>

  <div class="kpi purple">
    <h3>⏱️ Latest Activity</h3>
    <div class="big" style="font-size:16px;"><?php echo htmlspecialchars($lastPost); ?></div>
    <div class="small">Most recent post time</div>
  </div>

  <div class="kpi orange">
  <h3>🚨 Urgent Announcements</h3>
  <div class="big"><span class="counter" data-target="<?php echo (int)$urgentCount; ?>">0</span></div>
  <div class="small">Requires immediate attention</div>
</div>
</div>

<hr class="soft">

<div class="card">
  <h3>Quick Actions</h3>
  <p>
    <a class="btn" href="posts.php" style="text-decoration:none;">View Posts</a>
    <a class="btn" href="create_post.php" style="text-decoration:none; margin-left:8px;">Create Post</a>
    <?php if ($role === 'admin'): ?>
      <a class="btn" href="admin.php" style="text-decoration:none; margin-left:8px;">Admin Panel</a>
    <?php endif; ?>
  </p>
</div>
<script>
(function(){
  const counters = document.querySelectorAll('.counter');
  counters.forEach(counter => {
    const target = parseInt(counter.getAttribute('data-target'), 10) || 0;
    const duration = 700; // ms
    const start = performance.now();

    function tick(now){
      const progress = Math.min((now - start) / duration, 1);
      const value = Math.floor(progress * target);
      counter.textContent = value.toString();
      if (progress < 1) requestAnimationFrame(tick);
      else counter.textContent = target.toString();
    }
    requestAnimationFrame(tick);
  });
})();
</script>

<?php require 'footer.php'; ?>

