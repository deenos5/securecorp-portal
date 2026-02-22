<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$errors = [];
$success = "";

$allowedDepartments = ['HR','IT','Operations','Events'];
$allowedPriorities  = ['Normal','Important','Urgent'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['title'] ?? '');
    $body  = trim($_POST['body'] ?? '');
    $department = $_POST['department'] ?? 'IT';
    $priority   = $_POST['priority'] ?? 'Normal';

    // Server-side validation
    if ($title === '' || $body === '') $errors[] = "Title and Announcement text are required.";
    if (strlen($title) > 150) $errors[] = "Title must be 150 characters or less.";
    if (strlen($body) > 2000) $errors[] = "Announcement text must be 2000 characters or less.";

    if (!in_array($department, $allowedDepartments, true)) $errors[] = "Invalid department.";
    if (!in_array($priority, $allowedPriorities, true)) $errors[] = "Invalid priority.";

    if (!$errors) {
        // Prepared statement
        $stmt = $pdo->prepare("INSERT INTO posts (user_id, title, body, department, priority) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $title, $body, $department, $priority]);
        $success = "Announcement published successfully!";
    }
}
?>
<?php require 'header.php'; ?>

<h2>Create Announcement</h2>

<?php if ($success): ?>
  <p class="success"><?php echo htmlspecialchars($success); ?></p>
<?php endif; ?>

<?php if ($errors): ?>
  <ul class="error">
    <?php foreach ($errors as $e): ?>
      <li><?php echo htmlspecialchars($e); ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="POST" onsubmit="return validateForm();">
  <label>Title (max 150)</label>
  <input class="input" type="text" id="title" name="title" maxlength="150" required>

  <br><br>

  <label>Department</label>
  <select class="input" id="department" name="department" required>
    <option value="HR">HR</option>
    <option value="IT" selected>IT</option>
    <option value="Operations">Operations</option>
    <option value="Events">Events</option>
  </select>

  <br><br>

  <label>Priority</label>
  <select class="input" id="priority" name="priority" required>
    <option value="Normal" selected>Normal</option>
    <option value="Important">Important</option>
    <option value="Urgent">Urgent</option>
  </select>

  <br><br>

  <label>Announcement Text (max 2000)</label>
  <textarea class="input" id="body" name="body" maxlength="2000" rows="6" required></textarea>

  <br><br>

  <button class="btn" type="submit">Publish</button>
</form>

<script>
// Client-side validation
function validateForm() {
  const title = document.getElementById("title").value.trim();
  const body  = document.getElementById("body").value.trim();
  const dep   = document.getElementById("department").value;
  const pr    = document.getElementById("priority").value;

  const allowedDep = ["HR","IT","Operations","Events"];
  const allowedPr  = ["Normal","Important","Urgent"];

  if (!title || !body) { alert("Title and Announcement text are required."); return false; }
  if (title.length > 150) { alert("Title too long."); return false; }
  if (body.length > 2000) { alert("Announcement text too long."); return false; }
  if (!allowedDep.includes(dep)) { alert("Invalid department."); return false; }
  if (!allowedPr.includes(pr)) { alert("Invalid priority."); return false; }
  return true;
}
</script>

<?php require 'footer.php'; ?>
