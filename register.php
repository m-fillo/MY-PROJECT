<?php
// api/register.php (compatible)
require dirname(__FILE__) . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: /fc_fillo/register.html');
  exit;
}

$name  = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password'] ?? '';

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
  header('Location: /fc_fillo/register.html');
  exit;
}

$stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
  $stmt->close();
  header('Location: /fc_fillo/register.html');
  exit;
}
$stmt->close();

$hash = password_hash($pass, PASSWORD_DEFAULT);
$stmt = $mysqli->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
$role = 'viewer';
$stmt->bind_param('ssss', $name, $email, $hash, $role);
if ($stmt->execute()) {
  $stmt->close();
  header('Location: /fc_fillo/login.html');
  exit;
} else {
  $stmt->close();
  header('Location: /fc_fillo/register.html');
  exit;
}