<?php
session_start();
require __DIR__ . '/includes/db.php';

// quick protect: only admin role can access
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: login.html'); exit;
}

$rows = $mysqli->query("SELECT * FROM players ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html><head>
  <meta charset="utf-8"><title>Admin — Players</title>
  <link rel="stylesheet" href="css/style.css">
</head><body>
  <div class="container">
    <h1>Admin — Players</h1>
    <p>Logged in as: <?= htmlspecialchars($_SESSION['name'] ?? '') ?> — <a href="logout.php">Logout</a></p>
    <h2>New submissions (is_new = 1)</h2>
    <table border="1" cellpadding="6">
      <tr><th>ID</th><th>Name</th><th>Age</th><th>Position</th><th>Club</th><th>New</th><th>Approved</th><th>Action</th></tr>
    <?php foreach($rows as $r): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><?= htmlspecialchars($r['name']) ?></td>
        <td><?= $r['age'] ?></td>
        <td><?= htmlspecialchars($r['position']) ?></td>
        <td><?= htmlspecialchars($r['club']) ?></td>
        <td><?= $r['is_new'] ? 'Yes' : 'No' ?></td>
        <td><?= $r['approved'] ? 'Yes' : 'No' ?></td>
        <td>
          <?php if ($r['is_new']): ?>
            <form style="display:inline" method="post" action="api/player_approve.php">
              <input type="hidden" name="id" value="<?= $r['id'] ?>">
              <button type="submit">Approve</button>
            </form>
          <?php else: ?>
            —
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </table>
  </div>
</body></html>