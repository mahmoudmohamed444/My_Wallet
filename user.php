<?php
require 'header.php';
require 'db.php';
if (empty($_SESSION['user_id'])) {
    header('Location: login.php'); exit;
}
$uid = intval($_SESSION['user_id']);
$stmt = $pdo->prepare('SELECT fullname, username, balance FROM users WHERE id = ? LIMIT 1');
$stmt->execute([$uid]);
$user = $stmt->fetch();
if (!$user) {
    header('Location: logout.php'); exit;
}
?>
<div class="topbar">
  <div class="brand">My Wallet</div>
  <div class="right">
    <a href="logout.php" class="btn btn-warning btn-sm">Logout</a>
  </div>
</div>

<div class="container mt-4">
  <h3>Welcome, <?= htmlspecialchars($user['fullname']) ?></h3>
  <p><strong>Username:</strong> <?= htmlspecialchars($user['username']) ?></p>
  <p><strong>Balance (USD):</strong> $<?= number_format($user['balance'], 2) ?></p>
</div>

<?php require 'footer.php'; ?>