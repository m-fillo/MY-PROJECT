<?php
require __DIR__ . '/../includes/db.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['error'=>'POST only']); exit; }

$name = trim($_POST['name'] ?? '');
$age = (int)($_POST['age'] ?? 0);
$position = trim($_POST['position'] ?? '');
$club = trim($_POST['club'] ?? '');

if ($name === '') { echo json_encode(['error'=>'Name required']); exit; }

$stmt = $mysqli->prepare("INSERT INTO players (name, age, position, club, is_new, approved) VALUES (?, ?, ?, ?, 1, 0)");
$stmt->bind_param('siss', $name, $age, $position, $club);
if ($stmt->execute()) echo json_encode(['success'=>true,'id'=>$stmt->insert_id]);
else echo json_encode(['error'=>$stmt->error]);
$stmt->close();
