<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require 'config.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "All fields are required.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid username or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

    <?php require 'header.php'; ?>

<h2>Login</h2>

<?php if ($error): ?>
  <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>

<form method="POST">
  <label>Username</label>
  <input class="input" type="text" name="username" required>

  <br><br>

  <label>Password</label>
  <input class="input" type="password" name="password" required>

  <br><br>

  <button class="btn" type="submit">Login</button>
</form>

<?php require 'footer.php'; ?>

</body>
</html>

