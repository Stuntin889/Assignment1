<?php $title = "Create Student"; require __DIR__ . "/partials/header.php"; ?>
<div class="card">
  <h2>Add Student</h2>
  <?php if (!empty($error)): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>

  <form method="POST" action="index.php?action=student_create_submit">
    <label>Name</label>
    <input name="name" placeholder="Student name" />

    <label>Student ID</label>
    <input name="student_id" placeholder="e.g. 20250001" />

    <label>Email</label>
    <input name="email" placeholder="student@email.com" />

    <button type="submit">Save</button>
    <a class="btn" href="index.php?action=dashboard" style="background:#666;">Back</a>
  </form>
</div>
<?php require __DIR__ . "/partials/footer.php"; ?>