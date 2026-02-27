<?php $title = "Register"; require __DIR__ . "/partials/header.php"; ?>
<div class="card">
  <h2>Register</h2>
  <?php if (!empty($error)): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

  <form method="POST" action="index.php?action=register_submit">
    <label>Username</label>
    <input name="username" placeholder="Enter username" />

    <label>Email</label>
    <input name="email" placeholder="Enter email" />

    <label>Password</label>
    <input type="password" name="password" placeholder="Enter password" />

    <button type="submit">Create Account</button>
  </form>

  <p class="muted">Already have an account? <a class="link" href="index.php?action=login">Login</a></p>
</div>
<?php require __DIR__ . "/partials/footer.php"; ?>