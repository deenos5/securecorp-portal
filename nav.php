<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<hr>
<p>
  <a href="dashboard.php">Dashboard</a> |
  <a href="posts.php">View Posts</a> |
  <a href="create_post.php">Create Post</a>
  <?php if (isset($_SESSION['role']) && $_SESSION['role']==='admin'): ?>
    | <a href="admin.php">Admin</a>
  <?php endif; ?>
  | <a href="logout.php">Logout</a>
</p>
<hr>
