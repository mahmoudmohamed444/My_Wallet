<?php
require 'header.php';
require 'db.php';
if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php'); exit;
}

$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<div class="topbar">
  <div class="brand">My Wallet</div>
  <div class="right">
    <a href="admin.php?page=home" class="btn btn-light btn-sm me-2">Home</a>
    <a href="admin.php?page=add" class="btn btn-light btn-sm me-2">Add User</a>
    <a href="logout.php" class="btn btn-warning btn-sm">Logout</a>
  </div>
</div>

<div class="container mt-4">
  <?php if ($page === 'home'): ?>
    <h4>All Users</h4>
    <?php
    $stmt = $pdo->query('SELECT id, fullname, username, password, balance FROM users WHERE role = "user" ORDER BY id DESC');
    $users = $stmt->fetchAll();
    ?>
    <table class="table table-bordered">
      <thead><tr><th>Full name</th><th>Username</th><th>Password</th><th>Balance (USD)</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?=htmlspecialchars($u['fullname'])?></td>
          <td><?=htmlspecialchars($u['username'])?></td>
          <td><?=htmlspecialchars($u['password'])?></td>
          <td>
            <form action="update_balance.php" method="post" class="d-flex">
              <input type="hidden" name="id" value="<?= $u['id'] ?>">
              <input type="number" step="0.01" name="balance" value="<?= $u['balance'] ?>" class="form-control form-control-sm me-2" style="max-width:160px;">
              <button class="btn btn-sm btn-success me-2">Save</button>
            </form>
          </td>
          <td>
            <form action="delete_user.php" method="post" onsubmit="return confirm('Delete this user permanently?');">
              <input type="hidden" name="id" value="<?= $u['id'] ?>">
              <button class="btn btn-sm btn-danger">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>

  <?php elseif ($page === 'add'): ?>
    <h4>Add User</h4>
    <form action="add_user_process.php" method="post">
      <div class="mb-3">
        <label>Full name</label>
        <input name="fullname" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Username (numbers only)</label>
        <input name="username" pattern="\d+" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Password</label>
        <input name="password" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Initial Balance (USD)</label>
        <input name="balance" type="number" step="0.01" value="0.00" class="form-control" required>
      </div>
      <button class="btn btn-primary">Register</button>
    </form>

  <?php else: ?>
    <div class="alert alert-info">Page not found.</div>
  <?php endif; ?>
</div>

<?php require 'footer.php'; ?>