<?php $title = "Login"; require __DIR__ . "/partials/header.php"; ?>
<div class="card">
  <h2>Login</h2>
  <?php if (!empty($error)): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

  <form method="POST" action="index.php?action=login_submit">
    <label>Email</label>
    <input name="email" placeholder="Enter email" />

    <label>Password</label>
    <input type="password" name="password" placeholder="Enter password" />

    <button type="submit">Login</button>
  </form>

  <p class="muted">No account? <a class="link" href="index.php?action=register">Register</a></p>
</div>
<?php require __DIR__ . "/partials/footer.php"; ?>