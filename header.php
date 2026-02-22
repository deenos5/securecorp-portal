<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$userLabel = isset($_SESSION['username']) ? $_SESSION['username'] : 'Guest';
$roleLabel = isset($_SESSION['role']) ? $_SESSION['role'] : 'visitor';
$current = basename($_SERVER['PHP_SELF']);
function navActive($file, $current) {
  return ($file === $current) ? 'active' : '';
}

?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Secure Site</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="header">
  <h1>SecureCorp <span class="badge">Internal Announcements</span></h1>

    <div class="nav">
    <a class="<?php echo navActive('pages.php', $current); ?>" href="pages.php">🏠 Home</a>
    <a class="<?php echo navActive('posts.php', $current); ?>" href="posts.php">📢 Announcements</a>
    <a class="<?php echo navActive('create_post.php', $current); ?>" href="create_post.php">📝 Publish</a>

    <?php if (isset($_SESSION['user_id'])): ?>
      <a class="<?php echo navActive('dashboard.php', $current); ?>" href="dashboard.php">📊 Dashboard</a>
    <?php endif; ?>

    <a class="<?php echo navActive('admin.php', $current); ?>" href="admin.php">🛡️ Admin</a>

    <?php if (isset($_SESSION['user_id'])): ?>
      <a href="logout.php">🚪 Logout</a>
    <?php else: ?>
      <a class="<?php echo navActive('login.php', $current); ?>" href="login.php">🔑 Login</a>
    <?php endif; ?>
  </div>

    <div style="margin-top:8px; color:#cfe0ff;">
    Signed in as <b><?php echo htmlspecialchars($userLabel); ?></b>
    <?php if (strtolower(trim($roleLabel)) === 'admin'): ?>
      <span class="badge admin-glow">ADMIN</span>
    <?php else: ?>
      <span class="badge"><?php echo htmlspecialchars($roleLabel); ?></span>
    <?php endif; ?>
  </div>

</div>

<div class="container">

