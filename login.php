<?php
require '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /fc_fillo/login.html');
    exit;
}

$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = $mysqli->prepare("SELECT password FROM users WHERE email=?");
$stmt->bind_param('s', $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    header('Location: /fc_fillo/login.html');
    exit;
}

$stmt->bind_result($hash);
$stmt->fetch();

if (password_verify($password, $hash)) {
    header('Location: /fc_fillo/index.html'); // SUCCESS → go to main page
    exit;
}

header('Location: /fc_fillo/login.html'); // WRONG PASSWORD
exit;