<?php
session_start();
require 'header.php';
?>

<h2>Welcome to Secure Site</h2>

<p class="small">
  A secure team bulletin board system where members share announcements
  and administrators moderate content.
</p>

<!-- Special Login Card -->
<div class="card login-card" style="text-align:center;">
  <h3>🔑 Login to Your Account</h3>
  <p class="small">
    Access your dashboard, create posts, and participate in the bulletin board.
  </p>
  <br>
  <a class="btn" style="text-decoration:none; font-size:16px; padding:12px 18px;" href="login.php">
  Login Now
</a>

</div>

<hr class="soft">

<!-- About + Contact Section -->
<div class="grid">

  <div class="card">
    <h3>ℹ️ About This Project</h3>
    <p class="small">
      Learn about the website purpose, design, and implemented security measures.
    </p>
    <a class="btn" style="text-decoration:none;" href="view.php?page=about">
      Learn More
    </a>
  </div>

  <div class="card">
    <h3>📫 Contact</h3>
    <p class="small">
      Contact the system administrator for support or questions.
    </p>
    <a class="btn" style="text-decoration:none;" href="view.php?page=contact">
      Contact Us
    </a>
  </div>

</div>

<?php require 'footer.php'; ?>

