<?php
require 'header.php';
if (!empty($_SESSION['user_id'])) {
    // already logged in: redirect based on role
    if ($_SESSION['role'] === 'admin') header('Location: admin.php');
    else header('Location: user.php');
    exit;
}
?>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <h3>Login</h3>
      <form action="login_process.php" method="post">
        <div class="mb-3">
          <label for="username" class="form-label">Username (numbers only)</label>
          <input type="text" name="username" id="username" class="form-control" required pattern="\d+">
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" name="password" id="password" class="form-control" required>
        </div>
        <?php if (!empty($_GET['err'])): ?>
          <div class="alert alert-danger">Please check username or password.</div>
        <?php endif; ?>
        <button class="btn btn-primary">Login</button>
      </form>
    </div>
  </div>
</div>
<?php require 'footer.php'; ?>