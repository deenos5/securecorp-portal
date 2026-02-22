<?php
session_start();
require 'config.php';

// Must be logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

// Must be admin
$role = strtolower(trim($_SESSION['role'] ?? ''));
if ($role !== 'admin') {
  http_response_code(403);
  die("Access denied.");
}

// CSRF check
if (!isset($_POST['csrf'], $_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
  http_response_code(400);
  die("Bad request (CSRF).");
}

// Validate post_id
$postId = filter_input(INPUT_POST, 'post_id', FILTER_VALIDATE_INT);
if (!$postId) {
  http_response_code(400);
  die("Invalid post id.");
}

// Prepared statement delete
$stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
$stmt->execute([$postId]);

header("Location: posts.php");
exit;

