<?php
session_start();
require _DIR_ . '/../includes/db.php';
header('Content-Type: application/json');

// only admin
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
  echo json_encode(['error'=>'Forbidden']); exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo json_encode(['error'=>'POST only']); exit;
}

$id = (int)($_POST['id'] ?? 0);
if (!$id) { echo json_encode(['error'=>'Invalid id']); exit; }

$stmt = $mysqli->prepare("UPDATE players SET is_new = 0, approved = 1 WHERE id = ?");
$stmt->bind_param('i', $id);
if ($stmt->execute()) {
  // redirect back to admin page (not JSON) so button works in browser
  header('Location: /fc_fillo/admin_players.php');
  exit;
} else {
  echo json_encode(['error'=>$stmt->error]); exit;
}