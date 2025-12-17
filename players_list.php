<?php
require _DIR_ . '/../includes/db.php';
header('Content-Type: application/json');

$res = $mysqli->query("SELECT id, name, age, position, club, created_at FROM players ORDER BY created_at DESC");
$players = [];
while ($row = $res->fetch_assoc()) $players[] = $row;
echo json_encode($players);